<?php

namespace App\Core\Plugins;

use App\Core\Options\OptionRepository;
use RuntimeException;
use ZipArchive;

class PluginManager
{
    /** @var array<string, list<callable>> */
    protected array $activationHooks = [];

    /** @var array<string, list<callable>> */
    protected array $deactivationHooks = [];

    /** @var array<string, bool> */
    protected array $loadedFiles = [];

    protected bool $booted = false;

    public function __construct(
        protected OptionRepository $options,
    ) {}

    public function pluginsPath(): string
    {
        return (string) config('wp.plugins_path', base_path('content/plugins'));
    }

    /**
     * @return array<string, PluginManifest>
     */
    public function discover(): array
    {
        $baseDir = $this->pluginsPath();
        if (! is_dir($baseDir)) {
            return [];
        }

        $active = $this->getActivePlugins();
        $plugins = [];

        $entries = scandir($baseDir) ?: [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $fullPath = $baseDir.DIRECTORY_SEPARATOR.$entry;

            if (is_file($fullPath) && str_ends_with($entry, '.php')) {
                $header = $this->parseHeader($fullPath);
                if ($header !== null) {
                    $plugins[$entry] = $this->makeManifest($entry, $fullPath, $header, in_array($entry, $active, true));
                }

                continue;
            }

            if (is_dir($fullPath)) {
                $files = scandir($fullPath) ?: [];
                foreach ($files as $file) {
                    if (! str_ends_with($file, '.php')) {
                        continue;
                    }

                    $candidate = $fullPath.DIRECTORY_SEPARATOR.$file;
                    if (! is_file($candidate)) {
                        continue;
                    }

                    $header = $this->parseHeader($candidate);
                    if ($header !== null) {
                        $relative = $entry.'/'.$file;
                        $plugins[$relative] = $this->makeManifest($relative, $candidate, $header, in_array($relative, $active, true));
                        break;
                    }
                }
            }
        }

        uasort($plugins, fn (PluginManifest $a, PluginManifest $b): int => strcasecmp($a->name, $b->name));

        return $plugins;
    }

    /**
     * @return array<string, string>|null
     */
    public function parseHeader(string $filePath): ?array
    {
        $handle = @fopen($filePath, 'rb');
        if (! $handle) {
            return null;
        }

        $chunk = (string) fread($handle, 8192);
        fclose($handle);

        $fields = [
            'name' => 'Plugin Name',
            'plugin_uri' => 'Plugin URI',
            'description' => 'Description',
            'version' => 'Version',
            'author' => 'Author',
            'author_uri' => 'Author URI',
        ];

        $data = [];
        foreach ($fields as $key => $label) {
            if (preg_match('/^[ \t\/*#@]*'.preg_quote($label, '/').':(.*)$/mi', $chunk, $matches)) {
                $data[$key] = trim(preg_replace('/\s*(?:\*\/|\?>).*/', '', $matches[1]) ?? '');
            } else {
                $data[$key] = '';
            }
        }

        if ($data['name'] === '') {
            return null;
        }

        return $data;
    }

    /**
     * @return list<string>
     */
    public function getActivePlugins(): array
    {
        $raw = $this->options->get('active_plugins', []);

        if (is_array($raw)) {
            return array_values(array_filter(array_map('strval', $raw)));
        }

        return [];
    }

    public function isActive(string $pluginFile): bool
    {
        return in_array($pluginFile, $this->getActivePlugins(), true);
    }

    public function bootActivePlugins(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;
        $baseDir = realpath($this->pluginsPath());
        if ($baseDir === false) {
            do_action('plugins_loaded');

            return;
        }

        foreach ($this->getActivePlugins() as $pluginFile) {
            $path = $this->resolvePluginPath($pluginFile);
            if ($path !== null && is_file($path) && ! isset($this->loadedFiles[$path])) {
                $this->loadedFiles[$path] = true;
                include $path;
            }
        }

        do_action('plugins_loaded');
    }

    public function activate(string $pluginFile): bool
    {
        $path = $this->resolvePluginPath($pluginFile);
        if ($path === null || ! is_file($path)) {
            return false;
        }

        $active = $this->getActivePlugins();
        if (! in_array($pluginFile, $active, true)) {
            include_once $path;

            $active[] = $pluginFile;
            $this->options->update('active_plugins', array_values(array_unique($active)));

            foreach ($this->activationHooks[$pluginFile] ?? [] as $callback) {
                call_user_func($callback);
            }

            do_action('activated_plugin', $pluginFile);
        }

        return true;
    }

    public function deactivate(string $pluginFile): bool
    {
        $active = $this->getActivePlugins();
        if (! in_array($pluginFile, $active, true)) {
            return false;
        }

        $path = $this->resolvePluginPath($pluginFile);
        if ($path !== null && is_file($path)) {
            include_once $path;
        }

        $remaining = array_values(array_filter($active, fn (string $item): bool => $item !== $pluginFile));
        $this->options->update('active_plugins', $remaining);

        foreach ($this->deactivationHooks[$pluginFile] ?? [] as $callback) {
            call_user_func($callback);
        }

        do_action('deactivated_plugin', $pluginFile);

        return true;
    }

    public function registerActivationHook(string $file, callable $callback): void
    {
        $relative = $this->relativePluginFile($file);
        $this->activationHooks[$relative][] = $callback;
    }

    public function registerDeactivationHook(string $file, callable $callback): void
    {
        $relative = $this->relativePluginFile($file);
        $this->deactivationHooks[$relative][] = $callback;
    }

    public function installFromZip(string $zipPath): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required to upload plugins.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('Unable to open uploaded plugin ZIP archive.');
        }

        $targetDir = $this->pluginsPath();
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $topLevelDir = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            if (str_contains($name, '../') || str_starts_with($name, '/')) {
                $zip->close();
                throw new RuntimeException('Unsafe path detected inside plugin ZIP archive.');
            }

            $parts = explode('/', trim($name, '/'));
            if ($parts[0] !== '' && $topLevelDir === null) {
                $topLevelDir = $parts[0];
            }
        }

        $zip->extractTo($targetDir);
        $zip->close();

        return $topLevelDir ?? 'uploaded-plugin';
    }

    public function reset(): void
    {
        $this->booted = false;
        $this->loadedFiles = [];
        $this->activationHooks = [];
        $this->deactivationHooks = [];
    }

    protected function resolvePluginPath(string $pluginFile): ?string
    {
        $baseDir = realpath($this->pluginsPath());
        if ($baseDir === false) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $pluginFile), '/');
        if (str_contains($normalized, '..')) {
            return null;
        }

        $full = realpath($baseDir.DIRECTORY_SEPARATOR.$normalized);
        if ($full === false || ! str_starts_with($full, $baseDir.DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $full;
    }

    protected function relativePluginFile(string $file): string
    {
        $base = rtrim(str_replace('\\', '/', (string) realpath($this->pluginsPath())), '/').'/';
        $normalized = str_replace('\\', '/', (string) (realpath($file) ?: $file));

        if (str_starts_with($normalized, $base)) {
            return substr($normalized, strlen($base));
        }

        return basename($normalized);
    }

    /**
     * @param  array<string, string>  $header
     */
    protected function makeManifest(string $relative, string $fullPath, array $header, bool $active): PluginManifest
    {
        return new PluginManifest(
            file: $relative,
            path: $fullPath,
            name: $header['name'],
            description: $header['description'],
            author: $header['author'],
            authorUri: $header['author_uri'],
            version: $header['version'] ?: '1.0.0',
            pluginUri: $header['plugin_uri'],
            active: $active,
        );
    }
}

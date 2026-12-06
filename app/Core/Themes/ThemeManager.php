<?php

namespace App\Core\Themes;

use App\Core\Options\OptionRepository;

class ThemeManager
{
    protected bool $booted = false;

    public function __construct(
        protected OptionRepository $options,
        protected ViewFinder $viewFinder,
    ) {}

    public function themesPath(): string
    {
        return (string) config('wp.themes_path', base_path('content/themes'));
    }

    /**
     * @return array<string, array{slug: string, name: string, description: string, author: string, version: string, tags: string, path: string, active: bool}>
     */
    public function discover(): array
    {
        $baseDir = $this->themesPath();
        if (! is_dir($baseDir)) {
            return [];
        }

        $activeSlug = $this->getActiveTheme();
        $themes = [];

        foreach (scandir($baseDir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $themeDir = $baseDir.DIRECTORY_SEPARATOR.$entry;
            if (! is_dir($themeDir)) {
                continue;
            }

            $stylePath = $themeDir.DIRECTORY_SEPARATOR.'style.css';
            $header = is_file($stylePath) ? $this->parseStyleHeader($stylePath) : [];

            $themes[$entry] = [
                'slug' => $entry,
                'name' => $header['name'] ?? ucwords(str_replace(['-', '_'], ' ', $entry)),
                'description' => $header['description'] ?? 'Custom WP-Laravel theme.',
                'author' => $header['author'] ?? 'Unknown',
                'version' => $header['version'] ?? '1.0.0',
                'tags' => $header['tags'] ?? '',
                'path' => $themeDir,
                'active' => $entry === $activeSlug,
            ];
        }

        uasort($themes, fn (array $a, array $b): int => ($b['active'] <=> $a['active']) ?: strcasecmp($a['name'], $b['name']));

        return $themes;
    }

    public function getActiveTheme(): string
    {
        $theme = (string) ($this->options->get('stylesheet', false)
            ?: $this->options->get('template', false)
            ?: config('wp.default_theme', 'twentytwentyfive'));

        if ($this->themeExists($theme)) {
            return $theme;
        }

        $fallback = (string) config('wp.default_theme', 'twentytwentyfive');

        return $this->themeExists($fallback) ? $fallback : $theme;
    }

    public function getActiveThemePath(): string
    {
        return $this->themesPath().DIRECTORY_SEPARATOR.$this->getActiveTheme();
    }

    public function themeExists(string $slug): bool
    {
        if ($slug === '' || str_contains($slug, '..') || str_contains($slug, '/')) {
            return false;
        }

        return is_dir($this->themesPath().DIRECTORY_SEPARATOR.$slug);
    }

    public function switchTheme(string $slug): bool
    {
        if (! $this->themeExists($slug)) {
            return false;
        }

        $previous = $this->getActiveTheme();

        $this->options->update('stylesheet', $slug);
        $this->options->update('template', $slug);

        $this->booted = false;
        $this->viewFinder->registerThemeNamespace($this->themesPath().DIRECTORY_SEPARATOR.$slug);

        do_action('switch_theme', $slug, $previous);

        return true;
    }

    public function bootActiveTheme(): void
    {
        $themePath = $this->getActiveThemePath();
        $this->viewFinder->registerThemeNamespace($themePath);

        if ($this->booted) {
            return;
        }

        $this->booted = true;

        $functionsFile = $themePath.DIRECTORY_SEPARATOR.'functions.php';
        if (is_file($functionsFile)) {
            include $functionsFile;
        }

        do_action('after_setup_theme');
    }

    public function assetUrl(string $relativePath, ?string $theme = null): string
    {
        $slug = $theme ?? $this->getActiveTheme();

        return url('/content/themes/'.rawurlencode($slug).'/'.ltrim($relativePath, '/'));
    }

    public function reset(): void
    {
        $this->booted = false;
    }

    /**
     * @return array<string, string>
     */
    protected function parseStyleHeader(string $stylePath): array
    {
        $chunk = (string) file_get_contents($stylePath, false, null, 0, 4096);

        $fields = [
            'name' => 'Theme Name',
            'description' => 'Description',
            'author' => 'Author',
            'version' => 'Version',
            'tags' => 'Tags',
        ];

        $data = [];
        foreach ($fields as $key => $label) {
            if (preg_match('/^[ \t\/*#@]*'.preg_quote($label, '/').':(.*)$/mi', $chunk, $matches)) {
                $value = trim(preg_replace('/\s*(?:\*\/|\?>).*/', '', $matches[1]) ?? '');
                if ($value !== '') {
                    $data[$key] = $value;
                }
            }
        }

        return $data;
    }
}

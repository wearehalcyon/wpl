<?php

namespace App\Core\Plugins;

final readonly class PluginManifest
{
    public function __construct(
        public string $file,
        public string $path,
        public string $name,
        public string $description = '',
        public string $author = '',
        public string $authorUri = '',
        public string $version = '1.0.0',
        public string $pluginUri = '',
        public bool $active = false,
    ) {}
}

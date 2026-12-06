<?php

namespace App\Core\Themes;

use App\Models\WpPost;
use Illuminate\Support\Facades\View;

class ViewFinder
{
    public function registerThemeNamespace(string $themePath): void
    {
        if (is_dir($themePath)) {
            View::replaceNamespace('theme', [$themePath]);
            View::getFinder()->flush();
        }
    }

    public function resolveSingle(WpPost $post): string
    {
        $candidates = array_filter([
            $post->post_name ? "theme::single-{$post->post_type}-{$post->post_name}" : null,
            "theme::single-{$post->post_type}",
            'theme::single',
            'theme::index',
        ]);

        return $this->firstExisting($candidates);
    }

    public function resolvePage(WpPost $page): string
    {
        $candidates = array_filter([
            $page->post_name ? "theme::page-{$page->post_name}" : null,
            'theme::page',
            'theme::index',
        ]);

        return $this->firstExisting($candidates);
    }

    public function resolveArchive(?string $taxonomy = null, ?string $slug = null): string
    {
        $candidates = array_filter([
            ($taxonomy && $slug) ? "theme::taxonomy-{$taxonomy}-{$slug}" : null,
            $taxonomy ? "theme::taxonomy-{$taxonomy}" : null,
            'theme::archive',
            'theme::index',
        ]);

        return $this->firstExisting($candidates);
    }

    public function resolveHome(): string
    {
        return $this->firstExisting(['theme::home', 'theme::index']);
    }

    public function resolve404(): string
    {
        return $this->firstExisting(['theme::404', 'theme::index']);
    }

    /**
     * @param  array<int, string>  $candidates
     */
    protected function firstExisting(array $candidates): string
    {
        foreach ($candidates as $view) {
            if (View::exists($view)) {
                return $view;
            }
        }

        return 'theme::index';
    }
}

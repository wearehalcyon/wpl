<?php

use App\Core\Themes\ThemeManager;

add_action('after_setup_theme', function (): void {
    $themeManager = app(ThemeManager::class);
    wp_enqueue_style(
        'classic-journal-style',
        $themeManager->assetUrl('style.css', 'classic-journal'),
        [],
        '1.0.0'
    );
});

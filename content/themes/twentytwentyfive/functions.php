<?php

use App\Core\Themes\ThemeManager;

add_action('after_setup_theme', function (): void {
    $themeManager = app(ThemeManager::class);
    wp_enqueue_style(
        'twentytwentyfive-style',
        $themeManager->assetUrl('style.css', 'twentytwentyfive'),
        [],
        '1.0.0'
    );
});

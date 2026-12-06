<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WordPress Table Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix applied to all WordPress-compatible engine tables (options, posts,
    | postmeta, terms, term_taxonomy, term_relationships, users, usermeta).
    |
    */
    'table_prefix' => env('WP_TABLE_PREFIX', 'wp_'),

    /*
    |--------------------------------------------------------------------------
    | Content Directory Paths
    |--------------------------------------------------------------------------
    */
    'content_path' => base_path('content'),
    'plugins_path' => base_path('content/plugins'),
    'themes_path' => base_path('content/themes'),
    'uploads_path' => base_path('content/uploads'),

    /*
    |--------------------------------------------------------------------------
    | Default Theme
    |--------------------------------------------------------------------------
    */
    'default_theme' => 'twentytwentyfive',
];

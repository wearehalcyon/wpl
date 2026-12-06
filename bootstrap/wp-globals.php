<?php

use App\Core\Hooks\HookManager;
use App\Core\Options\OptionRepository;
use App\Core\Plugins\PluginManager;
use App\Models\WpPost;
use App\Models\WpUser;

if (! function_exists('wp_hooks')) {
    function wp_hooks(): HookManager
    {
        return app(HookManager::class);
    }
}

if (! function_exists('add_action')) {
    function add_action(string $tag, callable|array|string $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        wp_hooks()->addAction($tag, $callback, $priority, $acceptedArgs);
    }
}

if (! function_exists('do_action')) {
    function do_action(string $tag, mixed ...$args): void
    {
        wp_hooks()->doAction($tag, ...$args);
    }
}

if (! function_exists('has_action')) {
    function has_action(string $tag, callable|array|string|null $callback = null): bool|int
    {
        return wp_hooks()->hasAction($tag, $callback);
    }
}

if (! function_exists('remove_action')) {
    function remove_action(string $tag, callable|array|string $callback, int $priority = 10): bool
    {
        return wp_hooks()->removeAction($tag, $callback, $priority);
    }
}

if (! function_exists('did_action')) {
    function did_action(string $tag): int
    {
        return wp_hooks()->didAction($tag);
    }
}

if (! function_exists('add_filter')) {
    function add_filter(string $tag, callable|array|string $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        wp_hooks()->addFilter($tag, $callback, $priority, $acceptedArgs);
    }
}

if (! function_exists('apply_filters')) {
    function apply_filters(string $tag, mixed $value, mixed ...$args): mixed
    {
        return wp_hooks()->applyFilters($tag, $value, ...$args);
    }
}

if (! function_exists('has_filter')) {
    function has_filter(string $tag, callable|array|string|null $callback = null): bool|int
    {
        return wp_hooks()->hasFilter($tag, $callback);
    }
}

if (! function_exists('remove_filter')) {
    function remove_filter(string $tag, callable|array|string $callback, int $priority = 10): bool
    {
        return wp_hooks()->removeFilter($tag, $callback, $priority);
    }
}

if (! function_exists('get_option')) {
    function get_option(string $name, mixed $default = false): mixed
    {
        return app(OptionRepository::class)->get($name, $default);
    }
}

if (! function_exists('update_option')) {
    function update_option(string $name, mixed $value, string $autoload = 'yes'): bool
    {
        return app(OptionRepository::class)->update($name, $value, $autoload);
    }
}

if (! function_exists('add_option')) {
    function add_option(string $name, mixed $value, string $autoload = 'yes'): bool
    {
        return app(OptionRepository::class)->add($name, $value, $autoload);
    }
}

if (! function_exists('delete_option')) {
    function delete_option(string $name): bool
    {
        return app(OptionRepository::class)->delete($name);
    }
}

if (! function_exists('get_post_meta')) {
    function get_post_meta(int $postId, string $key = '', bool $single = false): mixed
    {
        $post = WpPost::query()->find($postId);
        if (! $post) {
            return $single ? '' : [];
        }

        $value = $post->getMeta($key, $single);

        if ($single && $value === null) {
            return '';
        }

        return $value;
    }
}

if (! function_exists('update_post_meta')) {
    function update_post_meta(int $postId, string $key, mixed $value): bool
    {
        $post = WpPost::query()->find($postId);

        return $post ? $post->updateMeta($key, $value) : false;
    }
}

if (! function_exists('add_post_meta')) {
    function add_post_meta(int $postId, string $key, mixed $value): mixed
    {
        $post = WpPost::query()->find($postId);

        return $post ? $post->addMeta($key, $value) : false;
    }
}

if (! function_exists('delete_post_meta')) {
    function delete_post_meta(int $postId, string $key, mixed $value = null): bool
    {
        $post = WpPost::query()->find($postId);

        return $post ? $post->deleteMeta($key, $value) : false;
    }
}

if (! function_exists('get_user_meta')) {
    function get_user_meta(int $userId, string $key = '', bool $single = false): mixed
    {
        $user = WpUser::query()->find($userId);
        if (! $user) {
            return $single ? '' : [];
        }

        $value = $user->getMeta($key, $single);

        return ($single && $value === null) ? '' : $value;
    }
}

if (! function_exists('update_user_meta')) {
    function update_user_meta(int $userId, string $key, mixed $value): bool
    {
        $user = WpUser::query()->find($userId);

        return $user ? $user->updateMeta($key, $value) : false;
    }
}

if (! function_exists('register_activation_hook')) {
    function register_activation_hook(string $file, callable $callback): void
    {
        app(PluginManager::class)->registerActivationHook($file, $callback);
    }
}

if (! function_exists('register_deactivation_hook')) {
    function register_deactivation_hook(string $file, callable $callback): void
    {
        app(PluginManager::class)->registerDeactivationHook($file, $callback);
    }
}

if (! function_exists('wp_enqueue_style')) {
    /**
     * @param  array<int, string>  $deps
     */
    function wp_enqueue_style(string $handle, string $src, array $deps = [], ?string $ver = null, string $media = 'all'): void
    {
        wp_hooks()->enqueueStyle($handle, $src, $deps, $ver, $media);
    }
}

if (! function_exists('wp_enqueue_script')) {
    /**
     * @param  array<int, string>  $deps
     */
    function wp_enqueue_script(string $handle, string $src, array $deps = [], ?string $ver = null, bool $inFooter = false): void
    {
        wp_hooks()->enqueueScript($handle, $src, $deps, $ver, $inFooter);
    }
}

if (! function_exists('wp_head')) {
    function wp_head(): string
    {
        ob_start();
        echo wp_hooks()->renderHeadAssets();
        do_action('wp_head');

        return (string) ob_get_clean();
    }
}

if (! function_exists('wp_footer')) {
    function wp_footer(): string
    {
        ob_start();
        echo wp_hooks()->renderFooterAssets();
        do_action('wp_footer');

        return (string) ob_get_clean();
    }
}

if (! function_exists('get_bloginfo')) {
    function get_bloginfo(string $show = 'name'): string
    {
        return match ($show) {
            'name' => (string) get_option('blogname', config('app.name', 'WP-Laravel')),
            'description' => (string) get_option('blogdescription', 'Just another WP-Laravel site'),
            'url', 'wpurl' => (string) get_option('siteurl', url('/')),
            'admin_email' => (string) get_option('admin_email', ''),
            'charset' => 'UTF-8',
            'version' => '6.8-laravel13',
            default => '',
        };
    }
}

if (! function_exists('esc_html')) {
    function esc_html(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('esc_attr')) {
    function esc_attr(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('esc_url')) {
    function esc_url(string $url): string
    {
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}

<?php

namespace App\Providers;

use App\Core\Hooks\HookManager;
use App\Core\Options\OptionRepository;
use App\Core\Plugins\PluginManager;
use App\Core\Themes\ThemeManager;
use App\Core\Themes\ViewFinder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HookManager::class);
        $this->app->singleton(OptionRepository::class);
        $this->app->singleton(ViewFinder::class);

        $this->app->singleton(PluginManager::class, function ($app) {
            return new PluginManager($app->make(OptionRepository::class));
        });

        $this->app->singleton(ThemeManager::class, function ($app) {
            return new ThemeManager(
                $app->make(OptionRepository::class),
                $app->make(ViewFinder::class),
            );
        });
    }

    public function boot(): void
    {
        $this->ensurePreInstallDriversAreSafe();

        // Register Blade directives for WP theme lifecycle hooks
        Blade::directive('wp_head', fn () => '<?php echo wp_head(); ?>');
        Blade::directive('wp_footer', fn () => '<?php echo wp_footer(); ?>');

        // Ensure default theme:: namespace is registered for early view resolution
        $themeManager = $this->app->make(ThemeManager::class);
        $this->app->make(ViewFinder::class)->registerThemeNamespace($themeManager->getActiveThemePath());
    }

    protected function ensurePreInstallDriversAreSafe(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $needSessionFallback = config('session.driver') === 'database';
        $needCacheFallback = config('cache.default') === 'database';

        if (! $needSessionFallback && ! $needCacheFallback) {
            return;
        }

        try {
            if ($needSessionFallback && ! Schema::hasTable((string) config('session.table', 'sessions'))) {
                config(['session.driver' => 'file']);
            }
            if ($needCacheFallback && ! Schema::hasTable((string) config('cache.stores.database.table', 'cache'))) {
                config(['cache.default' => 'file']);
            }
        } catch (Throwable) {
            if ($needSessionFallback) {
                config(['session.driver' => 'file']);
            }
            if ($needCacheFallback) {
                config(['cache.default' => 'file']);
            }
        }
    }
}

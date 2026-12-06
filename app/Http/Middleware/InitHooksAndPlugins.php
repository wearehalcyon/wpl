<?php

namespace App\Http\Middleware;

use App\Core\Options\OptionRepository;
use App\Core\Plugins\PluginManager;
use App\Core\Themes\ThemeManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InitHooksAndPlugins
{
    public function __construct(
        protected OptionRepository $options,
        protected PluginManager $plugins,
        protected ThemeManager $themes,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('wp-admin/install.php') || $request->is('wp-admin/install.php/*')) {
            return $next($request);
        }

        if ($this->options->isTableReady() && in_array($this->options->get('installed', false), [1, '1', true, 'true', 'yes'], true)) {
            $this->plugins->bootActivePlugins();
            $this->themes->bootActiveTheme();

            do_action('init');

            if ($request->is('wp-admin') || $request->is('wp-admin/*')) {
                do_action('admin_init');
            }
        }

        return $next($request);
    }
}

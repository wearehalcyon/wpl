<?php

namespace App\Http\Middleware;

use App\Core\Options\OptionRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    public function __construct(
        protected OptionRepository $options,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $isInstallerRoute = $request->is('wp-admin/install.php') || $request->is('wp-admin/install.php/*');
        $isAssetRoute = $request->is('up') || $request->is('build/*') || $request->is('content/*');

        if ($isAssetRoute) {
            return $next($request);
        }

        $installed = $this->isInstalled();

        if (! $installed && ! $isInstallerRoute) {
            return redirect('/wp-admin/install.php');
        }

        if ($installed && $isInstallerRoute) {
            return redirect('/wp-admin/index.php');
        }

        return $next($request);
    }

    public function isInstalled(): bool
    {
        if (! $this->options->isTableReady()) {
            return false;
        }

        $flag = $this->options->get('installed', false);

        return in_array($flag, [1, '1', true, 'true', 'yes'], true);
    }
}

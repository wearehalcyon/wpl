<?php

namespace App\Http\Controllers\Admin;

use App\Core\Plugins\PluginManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PluginController extends Controller
{
    public function index(Request $request, PluginManager $plugins): View
    {
        $all = $plugins->discover();
        $filter = (string) $request->query('plugin_status', 'all');

        $counts = [
            'all' => count($all),
            'active' => count(array_filter($all, fn ($p) => $p->active)),
            'inactive' => count(array_filter($all, fn ($p) => ! $p->active)),
        ];

        $filtered = match ($filter) {
            'active' => array_filter($all, fn ($p) => $p->active),
            'inactive' => array_filter($all, fn ($p) => ! $p->active),
            default => $all,
        };

        return view('admin.plugins.index', [
            'plugins' => $filtered,
            'filter' => $filter,
            'counts' => $counts,
        ]);
    }

    public function activate(Request $request, PluginManager $plugins): RedirectResponse
    {
        $pluginFile = (string) $request->input('plugin', '');

        if ($plugins->activate($pluginFile)) {
            return redirect('/wp-admin/plugins.php')->with('status', 'Plugin activated.');
        }

        return redirect('/wp-admin/plugins.php')->with('error', 'Could not activate plugin.');
    }

    public function deactivate(Request $request, PluginManager $plugins): RedirectResponse
    {
        $pluginFile = (string) $request->input('plugin', '');

        if ($plugins->deactivate($pluginFile)) {
            return redirect('/wp-admin/plugins.php')->with('status', 'Plugin deactivated.');
        }

        return redirect('/wp-admin/plugins.php')->with('error', 'Could not deactivate plugin.');
    }

    public function upload(Request $request, PluginManager $plugins): RedirectResponse
    {
        $request->validate([
            'pluginzip' => ['required', 'file', 'mimes:zip', 'max:20480'],
        ]);

        try {
            $slug = $plugins->installFromZip($request->file('pluginzip')->getRealPath());

            return redirect('/wp-admin/plugins.php')
                ->with('status', "Plugin archive installed into content/plugins/{$slug}.");
        } catch (Throwable $e) {
            return redirect('/wp-admin/plugins.php')
                ->with('error', $e->getMessage());
        }
    }
}

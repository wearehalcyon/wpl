<?php

namespace App\Http\Controllers\Admin;

use App\Core\Themes\ThemeManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function index(ThemeManager $themes): View
    {
        return view('admin.themes.index', [
            'themes' => $themes->discover(),
            'activeTheme' => $themes->getActiveTheme(),
        ]);
    }

    public function activate(Request $request, ThemeManager $themes): RedirectResponse
    {
        $slug = (string) $request->input('theme', '');

        if ($themes->switchTheme($slug)) {
            return redirect('/wp-admin/themes.php')->with('status', "New theme '{$slug}' activated.");
        }

        return redirect('/wp-admin/themes.php')->with('error', 'Theme not found.');
    }
}

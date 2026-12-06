<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WpUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/wp-admin/index.php');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'log' => ['required', 'string'],
            'pwd' => ['required', 'string'],
        ]);

        $login = trim($credentials['log']);
        $user = WpUser::query()
            ->where('user_login', $login)
            ->orWhere('user_email', $login)
            ->first();

        if (! $user || ! Hash::check($credentials['pwd'], $user->user_pass)) {
            return back()
                ->withInput($request->only('log', 'rememberme'))
                ->withErrors(['log' => 'ERROR: The username or password you entered is incorrect.']);
        }

        Auth::login($user, $request->boolean('rememberme'));
        $request->session()->regenerate();

        do_action('wp_login', $user->user_login, $user);

        $intended = $request->session()->pull('url.intended');
        if (is_string($intended) && $intended !== '' && ! preg_match('#/wp-admin/?$#', $intended)) {
            return redirect()->to($intended);
        }

        return redirect('/wp-admin/index.php');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/wp-admin/login')->with('status', 'You are now logged out.');
    }
}

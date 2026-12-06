<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OptionController extends Controller
{
    public function index(): View
    {
        return view('admin.options.general', [
            'blogname' => get_option('blogname', 'WP-Laravel'),
            'blogdescription' => get_option('blogdescription', 'Just another WP-Laravel site'),
            'siteurl' => get_option('siteurl', url('/')),
            'admin_email' => get_option('admin_email', ''),
            'posts_per_page' => get_option('posts_per_page', 10),
            'blog_public' => get_option('blog_public', '1'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'blogname' => ['required', 'string', 'max:255'],
            'blogdescription' => ['nullable', 'string', 'max:500'],
            'siteurl' => ['required', 'url', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'posts_per_page' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        update_option('blogname', $data['blogname']);
        update_option('blogdescription', (string) ($data['blogdescription'] ?? ''));
        update_option('siteurl', rtrim($data['siteurl'], '/'));
        update_option('admin_email', $data['admin_email']);
        update_option('posts_per_page', (string) $data['posts_per_page']);
        update_option('blog_public', $request->boolean('blog_public') ? '0' : '1');

        do_action('updated_general_options', $data);

        return redirect('/wp-admin/options-general.php')->with('status', 'Settings saved.');
    }
}

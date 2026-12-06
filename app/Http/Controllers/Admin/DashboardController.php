<?php

namespace App\Http\Controllers\Admin;

use App\Core\Plugins\PluginManager;
use App\Core\Themes\ThemeManager;
use App\Http\Controllers\Controller;
use App\Models\WpPost;
use App\Models\WpTermTaxonomy;
use App\Models\WpUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(PluginManager $plugins, ThemeManager $themes): View
    {
        $stats = [
            'posts' => WpPost::type('post')->where('post_status', '!=', 'trash')->count(),
            'published_posts' => WpPost::type('post')->published()->count(),
            'pages' => WpPost::type('page')->where('post_status', '!=', 'trash')->count(),
            'media' => WpPost::type('attachment')->count(),
            'categories' => WpTermTaxonomy::query()->where('taxonomy', 'category')->count(),
            'users' => WpUser::query()->count(),
            'active_plugins' => count($plugins->getActivePlugins()),
            'total_plugins' => count($plugins->discover()),
            'active_theme' => $themes->getActiveTheme(),
        ];

        $recentPosts = WpPost::query()
            ->whereIn('post_type', ['post', 'page'])
            ->where('post_status', '!=', 'trash')
            ->with('author')
            ->orderByDesc('post_date')
            ->limit(6)
            ->get();

        $drafts = WpPost::type('post')
            ->status('draft')
            ->orderByDesc('post_modified')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentPosts' => $recentPosts,
            'drafts' => $drafts,
        ]);
    }

    public function quickDraft(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'post_title' => ['required', 'string', 'max:255'],
            'post_content' => ['nullable', 'string'],
        ]);

        $now = now();
        $nowGmt = now('UTC');

        $post = WpPost::query()->create([
            'post_author' => Auth::id() ?? 1,
            'post_date' => $now,
            'post_date_gmt' => $nowGmt,
            'post_content' => (string) ($data['post_content'] ?? ''),
            'post_title' => $data['post_title'],
            'post_excerpt' => '',
            'post_status' => 'draft',
            'comment_status' => 'open',
            'ping_status' => 'open',
            'post_name' => WpPost::generateUniqueSlug($data['post_title']),
            'post_modified' => $now,
            'post_modified_gmt' => $nowGmt,
            'post_parent' => 0,
            'guid' => '',
            'menu_order' => 0,
            'post_type' => 'post',
            'comment_count' => 0,
        ]);

        $post->guid = url('/?p='.$post->ID);
        $post->save();

        do_action('save_post', $post->ID, $post);

        return redirect('/wp-admin/index.php')->with('status', 'Draft saved.');
    }
}

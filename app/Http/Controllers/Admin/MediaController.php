<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WpPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        $attachments = WpPost::type('attachment')
            ->with('author')
            ->orderByDesc('post_date')
            ->paginate(24);

        return view('admin.media.index', [
            'attachments' => $attachments,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $file = $request->file('file');
        $subdir = now()->format('Y/m');
        $uploadsRoot = (string) config('wp.uploads_path', base_path('content/uploads'));
        $targetDir = $uploadsRoot.DIRECTORY_SEPARATOR.$subdir;

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = Str::slug($originalName ?: 'file').'-'.Str::lower(Str::random(6)).'.'.$ext;

        $file->move($targetDir, $filename);

        $relativePath = $subdir.'/'.$filename;
        $publicUrl = url('/content/uploads/'.$relativePath);

        $now = now();
        $nowGmt = now('UTC');

        $attachment = WpPost::query()->create([
            'post_author' => Auth::id() ?? 1,
            'post_date' => $now,
            'post_date_gmt' => $nowGmt,
            'post_content' => '',
            'post_title' => $originalName ?: $filename,
            'post_excerpt' => '',
            'post_status' => 'inherit',
            'comment_status' => 'open',
            'ping_status' => 'closed',
            'post_name' => WpPost::generateUniqueSlug($originalName ?: $filename),
            'post_modified' => $now,
            'post_modified_gmt' => $nowGmt,
            'post_parent' => 0,
            'guid' => $publicUrl,
            'menu_order' => 0,
            'post_type' => 'attachment',
            'post_mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'comment_count' => 0,
        ]);

        $attachment->updateMeta('_wp_attached_file', $relativePath);

        return redirect('/wp-admin/upload.php')->with('status', 'Media file uploaded.');
    }

    public function destroy(WpPost $post): RedirectResponse
    {
        if ($post->post_type === 'attachment') {
            $relative = (string) $post->getMeta('_wp_attached_file', true);
            if ($relative !== '') {
                $full = (string) config('wp.uploads_path', base_path('content/uploads')).DIRECTORY_SEPARATOR.$relative;
                if (is_file($full)) {
                    @unlink($full);
                }
            }
            $post->delete();
        }

        return redirect('/wp-admin/upload.php')->with('status', 'Media item permanently deleted.');
    }
}

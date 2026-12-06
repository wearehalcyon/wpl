<?php

namespace App\Http\Controllers;

use App\Core\Themes\ThemeManager;
use App\Core\Themes\ViewFinder;
use App\Models\WpPost;
use App\Models\WpTermTaxonomy;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FrontendController extends Controller
{
    public function __construct(
        protected ViewFinder $viewFinder,
        protected ThemeManager $themes,
    ) {}

    public function index(Request $request): View|Response
    {
        // Support WordPress ?p={ID} and ?page_id={ID} permalinks
        if ($request->filled('p') || $request->filled('page_id')) {
            $id = (int) ($request->query('p') ?: $request->query('page_id'));
            $post = WpPost::query()->published()->with(['author', 'categories', 'tags'])->find($id);

            if ($post) {
                return $this->renderPostOrPage($post);
            }

            return response()->view($this->viewFinder->resolve404(), [
                'navPages' => $this->navPages(),
            ], 404);
        }

        $perPage = max(1, (int) get_option('posts_per_page', 10));

        $posts = WpPost::type('post')
            ->published()
            ->with(['author', 'categories', 'tags'])
            ->orderByDesc('post_date')
            ->paginate($perPage);

        return view($this->viewFinder->resolveHome(), [
            'posts' => $posts,
            'navPages' => $this->navPages(),
        ]);
    }

    public function taxonomy(string $taxonomy, string $slug): View|Response
    {
        $wpTaxonomy = $taxonomy === 'tag' ? 'post_tag' : 'category';

        $termTax = WpTermTaxonomy::query()
            ->where('taxonomy', $wpTaxonomy)
            ->whereHas('term', fn ($q) => $q->where('slug', $slug))
            ->with('term')
            ->first();

        if (! $termTax || ! $termTax->term) {
            return response()->view($this->viewFinder->resolve404(), [
                'navPages' => $this->navPages(),
            ], 404);
        }

        $perPage = max(1, (int) get_option('posts_per_page', 10));
        $posts = $termTax->posts()
            ->where('post_status', 'publish')
            ->with(['author', 'categories', 'tags'])
            ->orderByDesc('post_date')
            ->paginate($perPage);

        return view($this->viewFinder->resolveArchive($wpTaxonomy, $slug), [
            'posts' => $posts,
            'archiveTitle' => ($wpTaxonomy === 'category' ? 'Category: ' : 'Tag: ').$termTax->term->name,
            'navPages' => $this->navPages(),
        ]);
    }

    public function show(string $slug): View|Response
    {
        $post = WpPost::query()
            ->where('post_name', $slug)
            ->whereIn('post_type', ['post', 'page'])
            ->published()
            ->with(['author', 'categories', 'tags'])
            ->first();

        if (! $post) {
            return response()->view($this->viewFinder->resolve404(), [
                'navPages' => $this->navPages(),
            ], 404);
        }

        return $this->renderPostOrPage($post);
    }

    public function themeAsset(string $theme, string $path): BinaryFileResponse
    {
        $baseDir = realpath($this->themes->themesPath().DIRECTORY_SEPARATOR.$theme);
        if ($baseDir === false) {
            abort(404);
        }

        $fullPath = realpath($baseDir.DIRECTORY_SEPARATOR.ltrim($path, '/'));
        if (
            $fullPath === false
            || ! str_starts_with($fullPath, $baseDir.DIRECTORY_SEPARATOR)
            || ! is_file($fullPath)
            || str_ends_with(strtolower($fullPath), '.php')
        ) {
            abort(404);
        }

        $mime = $this->guessStaticMime($fullPath);

        return response()->file($fullPath, ['Content-Type' => $mime]);
    }

    public function uploadAsset(string $path): BinaryFileResponse
    {
        $baseDir = realpath((string) config('wp.uploads_path', base_path('content/uploads')));
        if ($baseDir === false) {
            abort(404);
        }

        $fullPath = realpath($baseDir.DIRECTORY_SEPARATOR.ltrim($path, '/'));
        if (
            $fullPath === false
            || ! str_starts_with($fullPath, $baseDir.DIRECTORY_SEPARATOR)
            || ! is_file($fullPath)
            || str_ends_with(strtolower($fullPath), '.php')
        ) {
            abort(404);
        }

        return response()->file($fullPath);
    }

    protected function renderPostOrPage(WpPost $post): View
    {
        $template = $post->post_type === 'page'
            ? $this->viewFinder->resolvePage($post)
            : $this->viewFinder->resolveSingle($post);

        return view($template, [
            'post' => $post,
            'navPages' => $this->navPages(),
        ]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, WpPost>
     */
    protected function navPages()
    {
        return WpPost::type('page')
            ->published()
            ->orderBy('menu_order')
            ->orderBy('post_title')
            ->get();
    }

    protected function guessStaticMime(string $filePath): string
    {
        return match (strtolower(pathinfo($filePath, PATHINFO_EXTENSION))) {
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'woff2' => 'font/woff2',
            'woff' => 'font/woff',
            default => mime_content_type($filePath) ?: 'application/octet-stream',
        };
    }
}

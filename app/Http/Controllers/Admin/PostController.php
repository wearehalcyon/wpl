<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WpPost;
use App\Models\WpTerm;
use App\Models\WpTermTaxonomy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $postType = in_array($request->query('post_type'), ['post', 'page'], true)
            ? (string) $request->query('post_type')
            : 'post';

        $status = (string) $request->query('post_status', 'all');
        $search = trim((string) $request->query('s', ''));

        $counts = [
            'all' => WpPost::type($postType)->where('post_status', '!=', 'trash')->count(),
            'publish' => WpPost::type($postType)->status('publish')->count(),
            'draft' => WpPost::type($postType)->status('draft')->count(),
            'trash' => WpPost::type($postType)->status('trash')->count(),
        ];

        $query = WpPost::type($postType)
            ->with(['author', 'categories', 'tags'])
            ->orderByDesc('post_date');

        if ($status === 'all') {
            $query->where('post_status', '!=', 'trash');
        } elseif (in_array($status, ['publish', 'draft', 'trash'], true)) {
            $query->where('post_status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('post_title', 'like', '%'.$search.'%')
                    ->orWhere('post_content', 'like', '%'.$search.'%')
                    ->orWhere('post_name', 'like', '%'.$search.'%');
            });
        }

        $posts = $query->paginate(20)->withQueryString();

        return view('admin.posts.index', [
            'postType' => $postType,
            'status' => $status,
            'search' => $search,
            'counts' => $counts,
            'posts' => $posts,
        ]);
    }

    public function create(Request $request): View
    {
        $postType = $request->query('post_type') === 'page' ? 'page' : 'post';

        return view('admin.posts.editor', [
            'post' => null,
            'postType' => $postType,
            'categories' => $this->allCategories(),
            'selectedCategories' => $this->defaultCategoryIds(),
            'tagsText' => '',
            'metaEntries' => [],
        ]);
    }

    public function edit(Request $request): View
    {
        $postId = (int) $request->query('post');
        $post = WpPost::query()->with(['categories', 'tags', 'meta'])->findOrFail($postId);

        $tagsText = $post->tags
            ->map(fn ($tax) => $tax->term?->name)
            ->filter()
            ->implode(', ');

        return view('admin.posts.editor', [
            'post' => $post,
            'postType' => $post->post_type,
            'categories' => $this->allCategories(),
            'selectedCategories' => $post->categories->pluck('term_taxonomy_id')->all(),
            'tagsText' => $tagsText,
            'metaEntries' => $post->meta,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'post_type' => ['required', 'in:post,page'],
            'post_title' => ['required', 'string', 'max:500'],
            'post_name' => ['nullable', 'string', 'max:200'],
            'post_content' => ['nullable', 'string'],
            'post_excerpt' => ['nullable', 'string'],
            'post_status' => ['required', 'in:publish,draft,trash'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer'],
            'tags' => ['nullable', 'string'],
            'meta_keys' => ['nullable', 'array'],
            'meta_values' => ['nullable', 'array'],
        ]);

        $now = now();
        $nowGmt = now('UTC');
        $slugSource = trim((string) ($data['post_name'] ?? '')) !== ''
            ? (string) $data['post_name']
            : $data['post_title'];

        $post = WpPost::query()->create([
            'post_author' => Auth::id() ?? 1,
            'post_date' => $now,
            'post_date_gmt' => $nowGmt,
            'post_content' => (string) ($data['post_content'] ?? ''),
            'post_title' => $data['post_title'],
            'post_excerpt' => (string) ($data['post_excerpt'] ?? ''),
            'post_status' => $data['post_status'],
            'comment_status' => 'open',
            'ping_status' => 'open',
            'post_name' => WpPost::generateUniqueSlug($slugSource),
            'post_modified' => $now,
            'post_modified_gmt' => $nowGmt,
            'post_parent' => 0,
            'guid' => '',
            'menu_order' => 0,
            'post_type' => $data['post_type'],
            'comment_count' => 0,
        ]);

        $post->guid = url('/?p='.$post->ID);
        $post->save();

        if ($post->post_type === 'post') {
            $this->syncTaxonomies($post, $data['categories'] ?? [], (string) ($data['tags'] ?? ''));
        }

        $this->syncCustomMeta($post, $data['meta_keys'] ?? [], $data['meta_values'] ?? []);

        do_action('save_post', $post->ID, $post);

        return redirect('/wp-admin/post.php?post='.$post->ID.'&action=edit')
            ->with('status', ucfirst($post->post_type).' saved.');
    }

    public function update(Request $request, WpPost $post): RedirectResponse
    {
        $data = $request->validate([
            'post_title' => ['required', 'string', 'max:500'],
            'post_name' => ['nullable', 'string', 'max:200'],
            'post_content' => ['nullable', 'string'],
            'post_excerpt' => ['nullable', 'string'],
            'post_status' => ['required', 'in:publish,draft,trash'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer'],
            'tags' => ['nullable', 'string'],
            'meta_keys' => ['nullable', 'array'],
            'meta_values' => ['nullable', 'array'],
        ]);

        $slugSource = trim((string) ($data['post_name'] ?? '')) !== ''
            ? (string) $data['post_name']
            : $data['post_title'];

        $post->post_title = $data['post_title'];
        $post->post_name = WpPost::generateUniqueSlug($slugSource, $post->ID);
        $post->post_content = (string) ($data['post_content'] ?? '');
        $post->post_excerpt = (string) ($data['post_excerpt'] ?? '');
        $post->post_status = $data['post_status'];
        $post->post_modified = now();
        $post->post_modified_gmt = now('UTC');
        $post->save();

        if ($post->post_type === 'post') {
            $this->syncTaxonomies($post, $data['categories'] ?? [], (string) ($data['tags'] ?? ''));
        }

        $this->syncCustomMeta($post, $data['meta_keys'] ?? [], $data['meta_values'] ?? []);

        do_action('save_post', $post->ID, $post);

        return redirect('/wp-admin/post.php?post='.$post->ID.'&action=edit')
            ->with('status', ucfirst($post->post_type).' updated.');
    }

    public function quickEdit(Request $request, WpPost $post): RedirectResponse
    {
        $data = $request->validate([
            'post_title' => ['required', 'string', 'max:500'],
            'post_name' => ['nullable', 'string', 'max:200'],
            'post_status' => ['required', 'in:publish,draft,trash'],
        ]);

        $post->post_title = $data['post_title'];
        $post->post_name = WpPost::generateUniqueSlug(
            trim((string) ($data['post_name'] ?? '')) ?: $data['post_title'],
            $post->ID
        );
        $post->post_status = $data['post_status'];
        $post->post_modified = now();
        $post->post_modified_gmt = now('UTC');
        $post->save();

        do_action('save_post', $post->ID, $post);

        return back()->with('status', 'Quick edit saved.');
    }

    public function trash(WpPost $post): RedirectResponse
    {
        $post->updateMeta('_wp_trash_meta_status', $post->post_status);
        $post->post_status = 'trash';
        $post->save();

        return back()->with('status', '1 item moved to the Trash.');
    }

    public function restore(WpPost $post): RedirectResponse
    {
        $previous = $post->getMeta('_wp_trash_meta_status', true);
        $post->post_status = in_array($previous, ['publish', 'draft'], true) ? $previous : 'draft';
        $post->save();
        $post->deleteMeta('_wp_trash_meta_status');

        return back()->with('status', '1 item restored from the Trash.');
    }

    public function destroy(WpPost $post): RedirectResponse
    {
        $post->taxonomies()->detach();
        $post->delete();

        return back()->with('status', '1 item permanently deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:trash,restore,delete,publish,draft'],
            'post_ids' => ['required', 'array'],
            'post_ids.*' => ['integer'],
        ]);

        $posts = WpPost::query()->whereIn('ID', $data['post_ids'])->get();
        $count = 0;

        foreach ($posts as $post) {
            match ($data['action']) {
                'trash' => $post->update(['post_status' => 'trash']),
                'restore' => $post->update(['post_status' => 'draft']),
                'publish' => $post->update(['post_status' => 'publish']),
                'draft' => $post->update(['post_status' => 'draft']),
                'delete' => $post->delete(),
            };
            $count++;
        }

        return back()->with('status', "{$count} item(s) updated.");
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, WpTermTaxonomy>
     */
    protected function allCategories()
    {
        return WpTermTaxonomy::query()
            ->where('taxonomy', 'category')
            ->with('term')
            ->get();
    }

    /**
     * @return array<int, int>
     */
    protected function defaultCategoryIds(): array
    {
        $uncat = WpTermTaxonomy::query()
            ->where('taxonomy', 'category')
            ->whereHas('term', fn ($q) => $q->where('slug', 'uncategorized'))
            ->first();

        return $uncat ? [$uncat->term_taxonomy_id] : [];
    }

    /**
     * @param  array<int, int|string>  $categoryIds
     */
    protected function syncTaxonomies(WpPost $post, array $categoryIds, string $tagsInput): void
    {
        $ids = array_map('intval', $categoryIds);
        if ($ids === []) {
            $ids = $this->defaultCategoryIds();
        }

        $tagNames = array_values(array_filter(array_map('trim', explode(',', $tagsInput))));
        foreach ($tagNames as $tagName) {
            $slug = Str::slug($tagName) ?: 'tag-'.Str::random(4);
            $term = WpTerm::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $tagName, 'term_group' => 0]
            );
            $taxonomy = WpTermTaxonomy::query()->firstOrCreate(
                ['term_id' => $term->term_id, 'taxonomy' => 'post_tag'],
                ['description' => '', 'parent' => 0, 'count' => 0]
            );
            $ids[] = $taxonomy->term_taxonomy_id;
        }

        $post->taxonomies()->sync(array_values(array_unique($ids)));

        WpTermTaxonomy::query()->whereIn('term_taxonomy_id', $ids)->each(fn (WpTermTaxonomy $tax) => $tax->recount());
    }

    /**
     * @param  array<int, string|null>  $keys
     * @param  array<int, string|null>  $values
     */
    protected function syncCustomMeta(WpPost $post, array $keys, array $values): void
    {
        if ($keys === []) {
            return;
        }

        foreach ($keys as $index => $rawKey) {
            $key = trim((string) $rawKey);
            if ($key === '' || str_starts_with($key, '_wp_')) {
                continue;
            }
            $value = (string) ($values[$index] ?? '');
            $post->updateMeta($key, $value);
        }
    }
}

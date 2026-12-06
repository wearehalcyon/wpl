<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WpTerm;
use App\Models\WpTermTaxonomy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaxonomyController extends Controller
{
    public function index(Request $request): View
    {
        $taxonomy = $request->query('taxonomy') === 'post_tag' ? 'post_tag' : 'category';

        $terms = WpTermTaxonomy::query()
            ->where('taxonomy', $taxonomy)
            ->with('term')
            ->orderByDesc('term_taxonomy_id')
            ->get();

        return view('admin.taxonomies.index', [
            'taxonomy' => $taxonomy,
            'terms' => $terms,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'taxonomy' => ['required', 'in:category,post_tag'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'parent' => ['nullable', 'integer'],
        ]);

        $slug = Str::slug($data['slug'] ?: $data['name']) ?: Str::random(6);

        $term = WpTerm::query()->firstOrCreate(
            ['slug' => $slug],
            ['name' => $data['name'], 'term_group' => 0]
        );

        WpTermTaxonomy::query()->firstOrCreate(
            ['term_id' => $term->term_id, 'taxonomy' => $data['taxonomy']],
            [
                'description' => (string) ($data['description'] ?? ''),
                'parent' => (int) ($data['parent'] ?? 0),
                'count' => 0,
            ]
        );

        return redirect('/wp-admin/edit-tags.php?taxonomy='.$data['taxonomy'])
            ->with('status', ($data['taxonomy'] === 'category' ? 'Category' : 'Tag').' added.');
    }

    public function destroy(WpTermTaxonomy $termTaxonomy): RedirectResponse
    {
        $taxonomy = $termTaxonomy->taxonomy;
        $termTaxonomy->posts()->detach();
        $term = $termTaxonomy->term;
        $termTaxonomy->delete();

        if ($term && $term->taxonomies()->count() === 0) {
            $term->delete();
        }

        return redirect('/wp-admin/edit-tags.php?taxonomy='.$taxonomy)
            ->with('status', 'Term deleted.');
    }
}

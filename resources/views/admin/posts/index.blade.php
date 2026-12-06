@extends('admin.layouts.admin')

@php
    $labelPlural = $postType === 'page' ? 'Pages' : 'Posts';
    $labelSingular = $postType === 'page' ? 'Page' : 'Post';
@endphp

@section('title', $labelPlural)

@section('content')
    <div class="flex items-center gap-3 mb-3">
        <h1 class="text-[23px] font-normal text-wp-text m-0">{{ $labelPlural }}</h1>
        <a href="{{ url('/wp-admin/post-new.php' . ($postType === 'page' ? '?post_type=page' : '')) }}" class="wp-button-secondary">
            Add New {{ $labelSingular }}
        </a>
    </div>

    {{-- Status Filter Tabs + Search --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[13px]">
        <div class="flex items-center gap-1.5">
            @php
                $baseUrl = url('/wp-admin/edit.php') . ($postType === 'page' ? '?post_type=page&' : '?');
            @endphp
            <a href="{{ $baseUrl }}post_status=all" class="{{ $status === 'all' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                All <span class="text-wp-text-muted">({{ $counts['all'] }})</span>
            </a>
            <span class="text-wp-border">|</span>
            <a href="{{ $baseUrl }}post_status=publish" class="{{ $status === 'publish' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                Published <span class="text-wp-text-muted">({{ $counts['publish'] }})</span>
            </a>
            <span class="text-wp-border">|</span>
            <a href="{{ $baseUrl }}post_status=draft" class="{{ $status === 'draft' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                Draft <span class="text-wp-text-muted">({{ $counts['draft'] }})</span>
            </a>
            <span class="text-wp-border">|</span>
            <a href="{{ $baseUrl }}post_status=trash" class="{{ $status === 'trash' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                Trash <span class="text-wp-text-muted">({{ $counts['trash'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ url('/wp-admin/edit.php') }}" class="flex items-center gap-1.5">
            @if ($postType === 'page')
                <input type="hidden" name="post_type" value="page">
            @endif
            <input type="hidden" name="post_status" value="{{ $status }}">
            <input type="search" name="s" value="{{ $search }}" placeholder="Search {{ strtolower($labelPlural) }}..."
                   class="border border-[#8c8f94] rounded-[3px] bg-white px-2.5 py-1 text-[13px] w-56 focus:outline-none focus:border-wp-primary">
            <button type="submit" class="wp-button-secondary">Search {{ $labelPlural }}</button>
        </form>
    </div>

    <div x-data="{
        selected: [],
        quickEditId: null,
        toggleAll(checked) {
            this.selected = checked ? {{ json_encode($posts->pluck('ID')->values()->all()) }} : [];
        }
    }">
        {{-- Bulk Actions Toolbar --}}
        <form id="bulk-action-form" method="POST" action="{{ url('/wp-admin/edit.php/bulk') }}" class="flex items-center justify-between gap-2 mb-2">
            @csrf
            <div class="flex items-center gap-2">
                <select name="action" class="border border-[#8c8f94] rounded-[3px] bg-white px-2 py-1 text-[13px]">
                    <option value="">Bulk actions</option>
                    @if ($status !== 'trash')
                        <option value="publish">Set to Published</option>
                        <option value="draft">Set to Draft</option>
                        <option value="trash">Move to Trash</option>
                    @else
                        <option value="restore">Restore</option>
                        <option value="delete">Delete Permanently</option>
                    @endif
                </select>
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="post_ids[]" :value="id">
                </template>
                <button type="submit" class="wp-button-secondary" :disabled="selected.length === 0">Apply</button>
            </div>
            <div class="text-[12px] text-wp-text-muted">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('item', $posts->total()) }}</div>
        </form>

        {{-- WP List Table --}}
        <table class="wp-list-table">
            <thead>
                <tr>
                    <th class="w-8">
                        <input type="checkbox" @change="toggleAll($event.target.checked)">
                    </th>
                    <th>Title</th>
                    <th class="w-36">Author</th>
                    @if ($postType === 'post')
                        <th class="w-44">Categories</th>
                        <th class="w-40">Tags</th>
                    @endif
                    <th class="w-44">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>
                            <input type="checkbox" value="{{ $post->ID }}" x-model.number="selected">
                        </td>
                        <td>
                            <div class="font-semibold text-[14px]">
                                <a href="{{ url('/wp-admin/post.php?post=' . $post->ID . '&action=edit') }}" class="text-wp-primary hover:text-wp-primary-hover">
                                    {{ $post->post_title ?: '(no title)' }}
                                </a>
                                @if ($post->post_status === 'draft')
                                    <span class="text-wp-text-muted font-normal"> — Draft</span>
                                @elseif ($post->post_status === 'trash')
                                    <span class="text-wp-danger font-normal"> — Trash</span>
                                @endif
                            </div>

                            <div class="row-actions flex items-center gap-1.5 flex-wrap">
                                @if ($post->post_status !== 'trash')
                                    <a href="{{ url('/wp-admin/post.php?post=' . $post->ID . '&action=edit') }}" class="text-wp-primary hover:underline">Edit</a>
                                    <span>|</span>
                                    <button type="button" @click="quickEditId = (quickEditId === {{ $post->ID }} ? null : {{ $post->ID }})" class="text-wp-primary hover:underline cursor-pointer">
                                        Quick Edit
                                    </button>
                                    <span>|</span>
                                    <form method="POST" action="{{ url('/wp-admin/post.php/' . $post->ID . '/trash') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-wp-danger hover:underline cursor-pointer">Trash</button>
                                    </form>
                                    <span>|</span>
                                    <a href="{{ $post->permalink }}" target="_blank" class="text-wp-primary hover:underline">View</a>
                                @else
                                    <form method="POST" action="{{ url('/wp-admin/post.php/' . $post->ID . '/restore') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-wp-primary hover:underline cursor-pointer">Restore</button>
                                    </form>
                                    <span>|</span>
                                    <form method="POST" action="{{ url('/wp-admin/post.php/' . $post->ID) }}" class="inline" onsubmit="return confirm('Permanently delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-wp-danger hover:underline cursor-pointer">Delete Permanently</button>
                                    </form>
                                @endif
                            </div>

                            {{-- Inline Alpine Quick Edit Panel --}}
                            <div x-show="quickEditId === {{ $post->ID }}" x-cloak class="mt-3 p-3 bg-wp-bg border border-wp-border rounded-[2px]">
                                <form method="POST" action="{{ url('/wp-admin/edit.php/quick-edit/' . $post->ID) }}" class="space-y-2.5">
                                    @csrf
                                    <div class="text-[12px] font-semibold uppercase tracking-wide text-wp-text">Quick Edit</div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                                        <div>
                                            <label class="block text-[12px] mb-0.5">Title</label>
                                            <input type="text" name="post_title" value="{{ $post->post_title }}" required
                                                   class="w-full border border-[#8c8f94] bg-white rounded-[3px] px-2 py-1 text-[13px]">
                                        </div>
                                        <div>
                                            <label class="block text-[12px] mb-0.5">Slug</label>
                                            <input type="text" name="post_name" value="{{ $post->post_name }}"
                                                   class="w-full border border-[#8c8f94] bg-white rounded-[3px] px-2 py-1 text-[13px]">
                                        </div>
                                        <div>
                                            <label class="block text-[12px] mb-0.5">Status</label>
                                            <select name="post_status" class="w-full border border-[#8c8f94] bg-white rounded-[3px] px-2 py-1 text-[13px]">
                                                <option value="publish" @selected($post->post_status === 'publish')>Published</option>
                                                <option value="draft" @selected($post->post_status === 'draft')>Draft</option>
                                                <option value="trash" @selected($post->post_status === 'trash')>Trash</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 pt-1">
                                        <button type="submit" class="wp-button-primary">Update</button>
                                        <button type="button" @click="quickEditId = null" class="wp-button-secondary">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </td>
                        <td>{{ $post->author?->display_name ?: $post->author?->user_login ?: 'Admin' }}</td>
                        @if ($postType === 'post')
                            <td>
                                {{ $post->categories->map(fn ($c) => $c->term?->name)->filter()->implode(', ') ?: '—' }}
                            </td>
                            <td>
                                {{ $post->tags->map(fn ($t) => $t->term?->name)->filter()->implode(', ') ?: '—' }}
                            </td>
                        @endif
                        <td>
                            <div class="text-wp-text">{{ ucfirst($post->post_status) }}</div>
                            <div class="text-[12px]">{{ optional($post->post_date)->format('Y/m/d \a\t g:i a') }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $postType === 'post' ? 6 : 4 }}" class="py-6 text-center text-wp-text-muted">
                            No {{ strtolower($labelPlural) }} found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <th>Title</th>
                    <th>Author</th>
                    @if ($postType === 'post')
                        <th>Categories</th>
                        <th>Tags</th>
                    @endif
                    <th>Date</th>
                </tr>
            </tfoot>
        </table>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
@endsection

@extends('admin.layouts.admin')

@php
    $isEditing = $post !== null;
    $labelSingular = $postType === 'page' ? 'Page' : 'Post';
@endphp

@section('title', ($isEditing ? 'Edit ' : 'Add New ') . $labelSingular)

@push('head')
    @vite('resources/js/editor.js')
@endpush

@section('content')
    <div class="flex items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-3">
            <h1 class="text-[23px] font-normal text-wp-text m-0">
                {{ $isEditing ? 'Edit ' . $labelSingular : 'Add New ' . $labelSingular }}
            </h1>
            @if ($isEditing)
                <a href="{{ url('/wp-admin/post-new.php' . ($postType === 'page' ? '?post_type=page' : '')) }}" class="wp-button-secondary">
                    Add New
                </a>
                <a href="{{ $post->permalink }}" target="_blank" class="text-[13px] text-wp-primary hover:underline">
                    View {{ $labelSingular }} &nearr;
                </a>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ $isEditing ? url('/wp-admin/post.php/' . $post->ID) : url('/wp-admin/post.php') }}">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif
        <input type="hidden" name="post_type" value="{{ $postType }}">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Main Classic Editor Column --}}
            <div class="lg:col-span-9 space-y-4">
                {{-- Title --}}
                <div>
                    <input type="text" name="post_title" value="{{ old('post_title', $post?->post_title) }}"
                           placeholder="Add title" required
                           class="w-full bg-white border border-wp-border rounded-[2px] px-3 py-2 text-[22px] font-normal text-wp-text focus:outline-none focus:border-wp-primary">
                </div>

                {{-- Permalink / Slug --}}
                <div class="flex items-center gap-2 text-[13px] text-wp-text-muted">
                    <span class="font-medium text-wp-text">Permalink:</span>
                    <span>{{ url('/') }}/</span>
                    <input type="text" name="post_name" value="{{ old('post_name', $post?->post_name) }}"
                           placeholder="auto-generated-from-title"
                           class="border border-wp-border bg-white rounded-[3px] px-2 py-0.5 text-[13px] text-wp-text w-64 focus:outline-none focus:border-wp-primary">
                </div>

                {{-- Classic TinyMCE WYSIWYG Editor --}}
                <div class="bg-white border border-wp-border">
                    <textarea id="wp-post-content" name="post_content" rows="16" class="w-full p-3">{{ old('post_content', $post?->post_content) }}</textarea>
                </div>

                {{-- Excerpt Metabox --}}
                <div class="postbox">
                    <div class="postbox-header"><span>Excerpt</span></div>
                    <div class="postbox-inside">
                        <textarea name="post_excerpt" rows="3" placeholder="Optional hand-crafted summary of your content..."
                                  class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5 text-[13px] focus:outline-none focus:border-wp-primary">{{ old('post_excerpt', $post?->post_excerpt) }}</textarea>
                    </div>
                </div>

                {{-- Custom Fields (wp_postmeta) --}}
                <div class="postbox" x-data="{
                    rows: {{ json_encode(collect($metaEntries)->filter(fn ($m) => ! str_starts_with((string) $m->meta_key, '_wp_'))->map(fn ($m) => ['key' => $m->meta_key, 'value' => $m->meta_value])->values()->all()) }}
                }">
                    <div class="postbox-header">
                        <span>Custom Fields (wp_postmeta)</span>
                        <button type="button" @click="rows.push({ key: '', value: '' })" class="wp-button-secondary text-[12px]">
                            + Add Custom Field
                        </button>
                    </div>
                    <div class="postbox-inside space-y-2">
                        <template x-if="rows.length === 0">
                            <p class="text-wp-text-muted m-0 text-[12px]">No custom fields defined. Click "+ Add Custom Field" to attach metadata to this {{ strtolower($labelSingular) }}.</p>
                        </template>
                        <template x-for="(row, idx) in rows" :key="idx">
                            <div class="grid grid-cols-12 gap-2 items-center">
                                <input type="text" name="meta_keys[]" x-model="row.key" placeholder="meta_key"
                                       class="col-span-4 border border-[#8c8f94] rounded-[3px] px-2 py-1 text-[13px]">
                                <input type="text" name="meta_values[]" x-model="row.value" placeholder="meta_value"
                                       class="col-span-7 border border-[#8c8f94] rounded-[3px] px-2 py-1 text-[13px]">
                                <button type="button" @click="rows.splice(idx, 1)" class="col-span-1 text-wp-danger text-[12px] hover:underline cursor-pointer">Remove</button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Right Metabox Sidebar --}}
            <div class="lg:col-span-3 space-y-4">
                {{-- Publish Metabox --}}
                <div class="postbox">
                    <div class="postbox-header"><span>Publish</span></div>
                    <div class="postbox-inside space-y-3 text-[13px]">
                        <div>
                            <label for="post_status" class="block text-wp-text-muted mb-1">Status:</label>
                            <select id="post_status" name="post_status" class="w-full border border-[#8c8f94] rounded-[3px] px-2 py-1 bg-white">
                                <option value="publish" @selected(old('post_status', $post?->post_status ?? 'publish') === 'publish')>Published</option>
                                <option value="draft" @selected(old('post_status', $post?->post_status) === 'draft')>Draft</option>
                                @if ($isEditing)
                                    <option value="trash" @selected(old('post_status', $post?->post_status) === 'trash')>Trash</option>
                                @endif
                            </select>
                        </div>

                        @if ($isEditing)
                            <div class="text-[12px] text-wp-text-muted space-y-1">
                                <div>Created: <strong class="text-wp-text">{{ optional($post->post_date)->format('M j, Y @ H:i') }}</strong></div>
                                <div>Modified: <strong class="text-wp-text">{{ optional($post->post_modified)->format('M j, Y @ H:i') }}</strong></div>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-wp-border-light flex items-center justify-between">
                            <a href="{{ url('/wp-admin/edit.php' . ($postType === 'page' ? '?post_type=page' : '')) }}" class="text-wp-text-muted hover:underline text-[12px]">
                                &larr; Back to list
                            </a>
                            <button type="submit" class="wp-button-primary px-4">
                                {{ $isEditing ? 'Update' : 'Publish' }}
                            </button>
                        </div>
                    </div>
                </div>

                @if ($postType === 'post')
                    {{-- Categories Metabox --}}
                    <div class="postbox">
                        <div class="postbox-header"><span>Categories</span></div>
                        <div class="postbox-inside">
                            <div class="max-h-48 overflow-y-auto space-y-1.5 text-[13px]">
                                @forelse ($categories as $category)
                                    @if ($category->term)
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="categories[]" value="{{ $category->term_taxonomy_id }}"
                                                   @checked(in_array($category->term_taxonomy_id, old('categories', $selectedCategories)))>
                                            <span>{{ $category->term->name }}</span>
                                        </label>
                                    @endif
                                @empty
                                    <p class="text-wp-text-muted m-0">No categories yet.</p>
                                @endforelse
                            </div>
                            <div class="mt-3 pt-2 border-t border-wp-border-light">
                                <a href="{{ url('/wp-admin/edit-tags.php?taxonomy=category') }}" class="text-wp-primary text-[12px] hover:underline">
                                    + Manage Categories
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Tags Metabox --}}
                    <div class="postbox">
                        <div class="postbox-header"><span>Tags</span></div>
                        <div class="postbox-inside">
                            <input type="text" name="tags" value="{{ old('tags', $tagsText) }}"
                                   placeholder="laravel, wordpress, php"
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5 text-[13px] focus:outline-none focus:border-wp-primary">
                            <p class="mt-1.5 mb-0 text-[12px] text-wp-text-muted">Separate tags with commas.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>
@endsection

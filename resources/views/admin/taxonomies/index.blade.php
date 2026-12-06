@extends('admin.layouts.admin')

@php
    $isCategory = $taxonomy === 'category';
    $title = $isCategory ? 'Categories' : 'Tags';
    $singular = $isCategory ? 'Category' : 'Tag';
@endphp

@section('title', $title)

@section('content')
    <div class="mb-4">
        <h1 class="text-[23px] font-normal text-wp-text m-0">{{ $title }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Add New Term Form --}}
        <div class="lg:col-span-4">
            <div class="postbox">
                <div class="postbox-header"><span>Add New {{ $singular }}</span></div>
                <div class="postbox-inside">
                    <form method="POST" action="{{ url('/wp-admin/edit-tags.php') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="taxonomy" value="{{ $taxonomy }}">
                        <div>
                            <label class="block text-[13px] font-medium mb-1">Name</label>
                            <input type="text" name="name" required class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5 bg-white">
                            <p class="text-[12px] text-wp-text-muted mt-1 mb-0">The name is how it appears on your site.</p>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium mb-1">Slug</label>
                            <input type="text" name="slug" class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5 bg-white">
                            <p class="text-[12px] text-wp-text-muted mt-1 mb-0">The "slug" is the URL-friendly version of the name.</p>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium mb-1">Description</label>
                            <textarea name="description" rows="3" class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5 bg-white"></textarea>
                        </div>
                        <button type="submit" class="wp-button-primary">Add New {{ $singular }}</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Terms Table --}}
        <div class="lg:col-span-8">
            <table class="wp-list-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Slug</th>
                        <th class="w-20">Count</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($terms as $tax)
                        @if ($tax->term)
                            <tr>
                                <td>
                                    <div class="font-semibold text-wp-primary">{{ $tax->term->name }}</div>
                                    <div class="row-actions flex items-center gap-1.5">
                                        <a href="{{ url(($isCategory ? '/category/' : '/tag/') . $tax->term->slug) }}" target="_blank" class="text-wp-primary hover:underline">View</a>
                                        @if ($tax->term->slug !== 'uncategorized')
                                            <span>|</span>
                                            <form method="POST" action="{{ url('/wp-admin/edit-tags.php/' . $tax->term_taxonomy_id) }}" class="inline" onsubmit="return confirm('Delete this term?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-wp-danger hover:underline cursor-pointer">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $tax->description ?: '—' }}</td>
                                <td><code>{{ $tax->term->slug }}</code></td>
                                <td>{{ $tax->count }}</td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-wp-text-muted">No {{ strtolower($title) }} found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('admin.layouts.admin')

@section('title', 'Media Library')

@section('content')
    <div x-data="{ showUpload: false }">
        <div class="flex items-center gap-3 mb-4">
            <h1 class="text-[23px] font-normal text-wp-text m-0">Media Library</h1>
            <button type="button" @click="showUpload = !showUpload" class="wp-button-secondary">Add New Media File</button>
        </div>

        <div x-show="showUpload" x-cloak class="postbox mb-5">
            <div class="postbox-header"><span>Upload New Media</span></div>
            <div class="postbox-inside">
                <form method="POST" action="{{ url('/wp-admin/upload.php') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
                    @csrf
                    <input type="file" name="file" required class="border border-wp-border bg-white px-3 py-1.5 rounded-[3px]">
                    <button type="submit" class="wp-button-primary">Upload</button>
                    <span class="text-[12px] text-wp-text-muted">Maximum upload file size: 10 MB. Stored in <code>content/uploads/</code>.</span>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse ($attachments as $item)
                <div class="bg-white border border-wp-border rounded-[2px] overflow-hidden flex flex-col">
                    <div class="aspect-square bg-wp-bg flex items-center justify-center overflow-hidden">
                        @if (str_starts_with((string) $item->post_mime_type, 'image/'))
                            <img src="{{ $item->guid }}" alt="{{ $item->post_title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[12px] uppercase font-semibold text-wp-text-muted px-2 text-center">{{ $item->post_mime_type ?: 'FILE' }}</span>
                        @endif
                    </div>
                    <div class="p-2 text-[12px] flex-1 flex flex-col justify-between gap-2">
                        <div class="font-medium text-wp-text truncate" title="{{ $item->post_title }}">{{ $item->post_title }}</div>
                        <div class="flex items-center justify-between gap-1">
                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $item->guid }}')" class="text-wp-primary hover:underline cursor-pointer">Copy URL</button>
                            <form method="POST" action="{{ url('/wp-admin/upload.php/' . $item->ID) }}" onsubmit="return confirm('Permanently delete this media file?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-wp-danger hover:underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white border border-wp-border p-8 text-center text-wp-text-muted">
                    No media files uploaded yet. Click <strong>Add New Media File</strong> above to upload.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $attachments->links() }}
        </div>
    </div>
@endsection

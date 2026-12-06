@extends('admin.layouts.admin')

@section('title', 'Plugins')

@section('content')
    <div x-data="{ showUpload: false }">
        <div class="flex items-center gap-3 mb-3">
            <h1 class="text-[23px] font-normal text-wp-text m-0">Plugins</h1>
            <button type="button" @click="showUpload = !showUpload" class="wp-button-secondary">Upload Plugin (.zip)</button>
        </div>

        <div x-show="showUpload" x-cloak class="postbox mb-4">
            <div class="postbox-header"><span>Install Plugin from ZIP Archive</span></div>
            <div class="postbox-inside">
                <p class="text-[13px] text-wp-text-muted mt-0 mb-3">
                    If you have a plugin in a <code>.zip</code> format, you may install it by uploading it into <code>content/plugins/</code>.
                </p>
                <form method="POST" action="{{ url('/wp-admin/plugins.php/upload') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
                    @csrf
                    <input type="file" name="pluginzip" accept=".zip" required class="border border-wp-border bg-white px-3 py-1.5 rounded-[3px]">
                    <button type="submit" class="wp-button-primary">Install Now</button>
                </form>
            </div>
        </div>

        {{-- Filter Links --}}
        <div class="flex items-center gap-1.5 mb-3 text-[13px]">
            <a href="{{ url('/wp-admin/plugins.php') }}" class="{{ $filter === 'all' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                All <span class="text-wp-text-muted">({{ $counts['all'] }})</span>
            </a>
            <span class="text-wp-border">|</span>
            <a href="{{ url('/wp-admin/plugins.php?plugin_status=active') }}" class="{{ $filter === 'active' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                Active <span class="text-wp-text-muted">({{ $counts['active'] }})</span>
            </a>
            <span class="text-wp-border">|</span>
            <a href="{{ url('/wp-admin/plugins.php?plugin_status=inactive') }}" class="{{ $filter === 'inactive' ? 'font-semibold text-wp-text' : 'text-wp-primary hover:underline' }}">
                Inactive <span class="text-wp-text-muted">({{ $counts['inactive'] }})</span>
            </a>
        </div>

        <table class="wp-list-table">
            <thead>
                <tr>
                    <th class="w-72">Plugin</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($plugins as $plugin)
                    <tr class="{{ $plugin->active ? '!bg-[#f0f6fc] border-l-4 border-l-wp-primary' : '' }}">
                        <td>
                            <div class="font-semibold text-[14px] text-wp-text">{{ $plugin->name }}</div>
                            <div class="mt-1.5 text-[12px] flex items-center gap-2">
                                @if ($plugin->active)
                                    <form method="POST" action="{{ url('/wp-admin/plugins.php/deactivate') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="plugin" value="{{ $plugin->file }}">
                                        <button type="submit" class="text-wp-primary hover:underline cursor-pointer">Deactivate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ url('/wp-admin/plugins.php/activate') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="plugin" value="{{ $plugin->file }}">
                                        <button type="submit" class="text-wp-primary hover:underline font-medium cursor-pointer">Activate</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                        <td>
                            <p class="m-0 text-wp-text text-[13px]">{{ $plugin->description ?: 'No description provided.' }}</p>
                            <div class="mt-1.5 text-[12px] text-wp-text-muted">
                                Version {{ $plugin->version }}
                                @if ($plugin->author)
                                    | By <span class="text-wp-text">{{ $plugin->author }}</span>
                                @endif
                                | <code>{{ $plugin->file }}</code>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-6 text-center text-wp-text-muted">No plugins found in <code>content/plugins/</code>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

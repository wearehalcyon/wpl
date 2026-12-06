@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h1 class="text-[23px] font-normal text-wp-text m-0">Dashboard</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Left Column --}}
        <div>
            {{-- At a Glance --}}
            <div class="postbox">
                <div class="postbox-header">
                    <span>At a Glance</span>
                </div>
                <div class="postbox-inside">
                    <ul class="grid grid-cols-2 gap-3 m-0 p-0 list-none text-[13px]">
                        <li>
                            <a href="{{ url('/wp-admin/edit.php') }}" class="text-wp-primary hover:text-wp-primary-hover">
                                <strong>{{ $stats['published_posts'] }}</strong> Published {{ \Illuminate\Support\Str::plural('Post', $stats['published_posts']) }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/wp-admin/edit.php?post_type=page') }}" class="text-wp-primary hover:text-wp-primary-hover">
                                <strong>{{ $stats['pages'] }}</strong> {{ \Illuminate\Support\Str::plural('Page', $stats['pages']) }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/wp-admin/upload.php') }}" class="text-wp-primary hover:text-wp-primary-hover">
                                <strong>{{ $stats['media'] }}</strong> Media {{ \Illuminate\Support\Str::plural('Item', $stats['media']) }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/wp-admin/plugins.php') }}" class="text-wp-primary hover:text-wp-primary-hover">
                                <strong>{{ $stats['active_plugins'] }}/{{ $stats['total_plugins'] }}</strong> Active Plugins
                            </a>
                        </li>
                    </ul>
                    <p class="mt-4 mb-0 pt-3 border-t border-wp-border-light text-wp-text-muted">
                        WP-Laravel running <a href="{{ url('/wp-admin/themes.php') }}" class="text-wp-primary underline">{{ $stats['active_theme'] }}</a> theme
                        with table prefix <code class="bg-wp-bg px-1 py-0.5 rounded">{{ config('wp.table_prefix', 'wp_') }}</code>.
                    </p>
                </div>
            </div>

            {{-- Activity --}}
            <div class="postbox">
                <div class="postbox-header">
                    <span>Activity</span>
                </div>
                <div class="postbox-inside">
                    <h3 class="text-[13px] font-semibold text-wp-text mb-2">Recently Updated</h3>
                    @if ($recentPosts->isEmpty())
                        <p class="text-wp-text-muted m-0">No posts yet.</p>
                    @else
                        <ul class="divide-y divide-wp-border-light m-0 p-0 list-none">
                            @foreach ($recentPosts as $item)
                                <li class="py-2 flex items-center justify-between gap-2">
                                    <div>
                                        <a href="{{ url('/wp-admin/post.php?post=' . $item->ID . '&action=edit') }}" class="text-wp-primary hover:underline font-medium">
                                            {{ $item->post_title ?: '(no title)' }}
                                        </a>
                                        <span class="text-[11px] uppercase px-1.5 py-0.5 rounded bg-wp-bg text-wp-text-muted ml-1">
                                            {{ $item->post_type }} &middot; {{ $item->post_status }}
                                        </span>
                                    </div>
                                    <span class="text-[12px] text-wp-text-muted whitespace-nowrap">
                                        {{ optional($item->post_date)->format('M j, Y') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Quick Draft --}}
            <div class="postbox">
                <div class="postbox-header">
                    <span>Quick Draft</span>
                </div>
                <div class="postbox-inside">
                    <form method="POST" action="{{ url('/wp-admin/quick-draft') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="quick-title" class="block text-[13px] mb-1 text-wp-text">Title</label>
                            <input id="quick-title" type="text" name="post_title" required
                                   class="w-full border border-[#8c8f94] rounded-[4px] px-2.5 py-1.5 text-[14px] focus:outline-none focus:border-wp-primary">
                        </div>
                        <div>
                            <label for="quick-content" class="block text-[13px] mb-1 text-wp-text">Content</label>
                            <textarea id="quick-content" name="post_content" rows="4" placeholder="What's on your mind?"
                                      class="w-full border border-[#8c8f94] rounded-[4px] px-2.5 py-1.5 text-[14px] focus:outline-none focus:border-wp-primary"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="wp-button-primary">Save Draft</button>
                        </div>
                    </form>

                    @if ($drafts->isNotEmpty())
                        <div class="mt-4 pt-3 border-t border-wp-border-light">
                            <h3 class="text-[13px] font-semibold mb-2">Your Recent Drafts</h3>
                            <ul class="space-y-1.5 m-0 p-0 list-none">
                                @foreach ($drafts as $draft)
                                    <li class="text-[13px]">
                                        <a href="{{ url('/wp-admin/post.php?post=' . $draft->ID . '&action=edit') }}" class="text-wp-primary hover:underline font-medium">
                                            {{ $draft->post_title ?: '(no title)' }}
                                        </a>
                                        <span class="text-wp-text-muted text-[12px] ml-1">{{ optional($draft->post_modified)->format('M j') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Engine Info --}}
            <div class="postbox">
                <div class="postbox-header">
                    <span>WP-Laravel Engine</span>
                </div>
                <div class="postbox-inside text-[13px] space-y-1.5 text-wp-text-muted">
                    <div class="flex justify-between"><span>Laravel Framework</span><strong class="text-wp-text">{{ app()->version() }}</strong></div>
                    <div class="flex justify-between"><span>PHP Runtime</span><strong class="text-wp-text">{{ PHP_VERSION }}</strong></div>
                    <div class="flex justify-between"><span>Database Driver</span><strong class="text-wp-text">{{ config('database.default') }}</strong></div>
                    <div class="flex justify-between"><span>Classic Editor</span><strong class="text-wp-text">TinyMCE 8 (Self-hosted)</strong></div>
                    <div class="flex justify-between"><span>Registered Users</span><strong class="text-wp-text">{{ $stats['users'] }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection

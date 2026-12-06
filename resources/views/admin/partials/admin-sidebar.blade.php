@php
    $isDashboard = request()->is('wp-admin') || request()->is('wp-admin/index.php');
    $isPosts = (request()->is('wp-admin/edit.php') && request()->query('post_type', 'post') === 'post')
        || (request()->is('wp-admin/post-new.php') && request()->query('post_type', 'post') === 'post')
        || request()->is('wp-admin/edit-tags.php')
        || (request()->is('wp-admin/post.php') && ($postType ?? 'post') === 'post');
    $isMedia = request()->is('wp-admin/upload.php*');
    $isPages = (request()->is('wp-admin/edit.php') && request()->query('post_type') === 'page')
        || (request()->is('wp-admin/post-new.php') && request()->query('post_type') === 'page')
        || (request()->is('wp-admin/post.php') && ($postType ?? '') === 'page');
    $isPlugins = request()->is('wp-admin/plugins.php*');
    $isThemes = request()->is('wp-admin/themes.php*');
    $isSettings = request()->is('wp-admin/options-general.php*');
@endphp

<aside id="adminmenuwrap"
    class="fixed top-[32px] left-0 bottom-0 bg-wp-sidebar text-wp-sidebar-text z-40 transition-all duration-150 overflow-y-auto select-none"
    :class="collapsed ? 'w-[36px]' : 'w-[160px]'">
    <nav class="py-2 text-[14px]">
        {{-- Dashboard --}}
        <a href="{{ url('/wp-admin/index.php') }}"
           class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isDashboard ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
           title="Dashboard">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10Zm10 8h8V11h-8v10ZM3 21h8v-6H3v6Zm10-18v6h8V3h-8Z"/></svg>
            <span x-show="!collapsed" class="truncate">Dashboard</span>
        </a>

        <div class="my-2 border-t border-white/10"></div>

        {{-- Posts --}}
        <div>
            <a href="{{ url('/wp-admin/edit.php') }}"
               class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isPosts ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
               title="Posts">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg>
                <span x-show="!collapsed" class="truncate">Posts</span>
            </a>
            @if ($isPosts)
                <div x-show="!collapsed" class="bg-wp-sidebar-sub py-1.5 text-[13px]">
                    <a href="{{ url('/wp-admin/edit.php') }}" class="block pl-7 pr-2 py-1 {{ request()->is('wp-admin/edit.php') ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">All Posts</a>
                    <a href="{{ url('/wp-admin/post-new.php') }}" class="block pl-7 pr-2 py-1 {{ request()->is('wp-admin/post-new.php') ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">Add New</a>
                    <a href="{{ url('/wp-admin/edit-tags.php?taxonomy=category') }}" class="block pl-7 pr-2 py-1 {{ request()->query('taxonomy') === 'category' ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">Categories</a>
                    <a href="{{ url('/wp-admin/edit-tags.php?taxonomy=post_tag') }}" class="block pl-7 pr-2 py-1 {{ request()->query('taxonomy') === 'post_tag' ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">Tags</a>
                </div>
            @endif
        </div>

        {{-- Media --}}
        <a href="{{ url('/wp-admin/upload.php') }}"
           class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isMedia ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
           title="Media">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>
            <span x-show="!collapsed" class="truncate">Media</span>
        </a>

        {{-- Pages --}}
        <div>
            <a href="{{ url('/wp-admin/edit.php?post_type=page') }}"
               class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isPages ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
               title="Pages">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Z"/><path d="M14 2v6h6"/></svg>
                <span x-show="!collapsed" class="truncate">Pages</span>
            </a>
            @if ($isPages)
                <div x-show="!collapsed" class="bg-wp-sidebar-sub py-1.5 text-[13px]">
                    <a href="{{ url('/wp-admin/edit.php?post_type=page') }}" class="block pl-7 pr-2 py-1 {{ request()->is('wp-admin/edit.php') ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">All Pages</a>
                    <a href="{{ url('/wp-admin/post-new.php?post_type=page') }}" class="block pl-7 pr-2 py-1 {{ request()->is('wp-admin/post-new.php') ? 'text-white font-semibold' : 'text-wp-sidebar-muted hover:text-wp-accent' }}">Add New</a>
                </div>
            @endif
        </div>

        <div class="my-2 border-t border-white/10"></div>

        {{-- Appearance --}}
        <a href="{{ url('/wp-admin/themes.php') }}"
           class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isThemes ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
           title="Appearance">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18.37 2.63 14 7l-1.59-1.59a2 2 0 0 0-2.82 0L8 7l9 9 1.59-1.59a2 2 0 0 0 0-2.82L17 10l4.37-4.37a2.12 2.12 0 1 0-3-3Z"/><path d="M9 8c-2 3-4 3.5-7 4l8 10c2-1 6-5 6-7"/></svg>
            <span x-show="!collapsed" class="truncate">Appearance</span>
        </a>

        {{-- Plugins --}}
        <a href="{{ url('/wp-admin/plugins.php') }}"
           class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isPlugins ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
           title="Plugins">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 22v-5M9 8V2M15 8V2M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8h12Z"/></svg>
            <span x-show="!collapsed" class="truncate">Plugins</span>
        </a>

        {{-- Settings --}}
        <a href="{{ url('/wp-admin/options-general.php') }}"
           class="flex items-center gap-2.5 px-2.5 py-2 transition-colors {{ $isSettings ? 'bg-wp-primary text-white font-medium' : 'text-wp-sidebar-text hover:bg-wp-primary-hover hover:text-white' }}"
           title="Settings">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
            <span x-show="!collapsed" class="truncate">Settings</span>
        </a>

        <div class="my-2 border-t border-white/10"></div>

        {{-- Collapse Toggle --}}
        <button type="button" @click="collapsed = !collapsed"
                class="w-full flex items-center gap-2.5 px-2.5 py-2 text-wp-sidebar-muted hover:text-wp-accent cursor-pointer"
                title="Collapse menu">
            <svg class="w-4 h-4 shrink-0 transition-transform" :class="collapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
            <span x-show="!collapsed" class="text-[13px] truncate">Collapse menu</span>
        </button>
    </nav>
</aside>

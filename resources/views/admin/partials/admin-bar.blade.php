<header id="wpadminbar" class="fixed top-0 left-0 right-0 z-50 h-[32px] bg-wp-sidebar text-wp-sidebar-text flex items-center justify-between px-2 text-[13px] select-none border-b border-black/30">
    <div class="flex items-center h-full gap-1">
        {{-- WP-Laravel Emblem --}}
        <a href="{{ url('/wp-admin/index.php') }}" class="flex items-center h-full px-2 text-wp-sidebar-muted hover:text-wp-accent hover:bg-wp-sidebar-sub" title="WP-Laravel">
            <span class="font-bold tracking-tight text-white">W</span>
        </a>

        {{-- Site Name / Visit Site --}}
        <div class="relative h-full" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
            <a href="{{ url('/') }}" class="flex items-center gap-1.5 h-full px-2.5 hover:bg-wp-sidebar-sub hover:text-wp-accent">
                <svg class="w-3.5 h-3.5 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5Z"/></svg>
                <span class="truncate max-w-[180px]">{{ get_bloginfo('name') }}</span>
            </a>
            <div x-show="open" x-cloak class="absolute left-0 top-[32px] w-40 bg-wp-sidebar-sub shadow-lg py-1 z-50">
                <a href="{{ url('/') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Visit Site</a>
                <a href="{{ url('/wp-admin/index.php') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Dashboard</a>
            </div>
        </div>

        {{-- Comments Counter (WP Authentic Stub) --}}
        <a href="{{ url('/wp-admin/edit.php') }}" class="flex items-center gap-1 h-full px-2.5 text-wp-sidebar-muted hover:bg-wp-sidebar-sub hover:text-wp-accent" title="Posts">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H7l-4 3V5Z"/></svg>
            <span>0</span>
        </a>

        {{-- + New Dropdown --}}
        <div class="relative h-full" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
            <a href="{{ url('/wp-admin/post-new.php') }}" class="flex items-center gap-1 h-full px-2.5 hover:bg-wp-sidebar-sub hover:text-wp-accent">
                <span class="text-base leading-none font-semibold">+</span>
                <span>New</span>
            </a>
            <div x-show="open" x-cloak class="absolute left-0 top-[32px] w-36 bg-wp-sidebar-sub shadow-lg py-1 z-50">
                <a href="{{ url('/wp-admin/post-new.php') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Post</a>
                <a href="{{ url('/wp-admin/upload.php') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Media</a>
                <a href="{{ url('/wp-admin/post-new.php?post_type=page') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Page</a>
            </div>
        </div>
    </div>

    {{-- Profile Dropdown --}}
    <div class="relative h-full" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
        <button type="button" class="flex items-center gap-2 h-full px-2.5 hover:bg-wp-sidebar-sub hover:text-wp-accent cursor-pointer">
            <span>Howdy, {{ auth()->user()?->display_name ?: auth()->user()?->user_login ?: 'Admin' }}</span>
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-sm bg-wp-primary text-[11px] font-semibold text-white uppercase">
                {{ substr((string) (auth()->user()?->user_login ?: 'A'), 0, 1) }}
            </span>
        </button>
        <div x-show="open" x-cloak class="absolute right-0 top-[32px] w-48 bg-wp-sidebar-sub shadow-lg py-2 z-50">
            <div class="px-3 py-1.5 border-b border-white/10">
                <div class="text-white font-medium">{{ auth()->user()?->display_name ?: auth()->user()?->user_login }}</div>
                <div class="text-[11px] text-wp-sidebar-muted truncate">{{ auth()->user()?->user_email }}</div>
            </div>
            <a href="{{ url('/wp-admin/options-general.php') }}" class="block px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent">Settings</a>
            <form method="POST" action="{{ url('/wp-admin/logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-1.5 text-wp-sidebar-text hover:text-wp-accent cursor-pointer">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</header>

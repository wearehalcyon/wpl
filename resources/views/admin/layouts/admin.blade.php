<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') &lsaquo; {{ get_bloginfo('name') }} &#8212; WP-Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="wp-admin antialiased" x-data="{ collapsed: localStorage.getItem('wp_sidebar_collapsed') === '1' }" x-init="$watch('collapsed', v => localStorage.setItem('wp_sidebar_collapsed', v ? '1' : '0'))">
    @include('admin.partials.admin-bar')

    <div class="flex min-h-screen pt-[32px]">
        @include('admin.partials.admin-sidebar')

        <div class="flex-1 flex flex-col min-w-0 transition-all duration-150" :class="collapsed ? 'ml-[36px]' : 'ml-[160px]'">
            <main class="flex-1 px-5 py-4 max-w-[1440px] w-full">
                @include('admin.partials.admin-header')
                @yield('content')
            </main>

            @include('admin.partials.admin-footer')
        </div>
    </div>

    @stack('scripts')
</body>
</html>

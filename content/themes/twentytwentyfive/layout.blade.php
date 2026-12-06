<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', get_bloginfo('name'))</title>
    @wp_head
</head>
<body class="theme-twentytwentyfive">
    @auth
        @include('admin.partials.frontend-admin-bar')
    @endauth

    <header class="tt5-header">
        <div class="tt5-container tt5-header-inner">
            <div>
                <h1 class="tt5-site-title">
                    <a href="{{ url('/') }}">{{ get_bloginfo('name') }}</a>
                </h1>
                @if (get_bloginfo('description'))
                    <p class="tt5-tagline">{{ get_bloginfo('description') }}</p>
                @endif
            </div>
            <nav class="tt5-nav">
                <a href="{{ url('/') }}">Home</a>
                @foreach ($navPages ?? [] as $navPage)
                    <a href="{{ $navPage->permalink }}">{{ $navPage->filtered_title }}</a>
                @endforeach
                <a href="{{ url('/wp-admin/index.php') }}">WP-Admin</a>
            </nav>
        </div>
    </header>

    <main class="tt5-main">
        <div class="tt5-container">
            @yield('content')
        </div>
    </main>

    <footer class="tt5-footer">
        <div class="tt5-container" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <span>&copy; {{ date('Y') }} {{ get_bloginfo('name') }}</span>
            <span>Powered by WP-Laravel &middot; Theme: Twenty Twenty-Five</span>
        </div>
    </footer>

    @wp_footer
</body>
</html>

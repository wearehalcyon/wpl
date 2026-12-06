<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', get_bloginfo('name'))</title>
    @wp_head
</head>
<body class="theme-classic-journal">
    @auth
        @include('admin.partials.frontend-admin-bar')
    @endauth

    <header class="cj-header">
        <div class="cj-wrap">
            <h1 style="margin:0;font-size:30px;">
                <a href="{{ url('/') }}">{{ get_bloginfo('name') }}</a>
            </h1>
            <p style="margin:6px 0 0;color:#c3c4c7;font-size:15px;">{{ get_bloginfo('description') }}</p>
            <nav class="cj-nav">
                <a href="{{ url('/') }}">Home</a>
                @foreach ($navPages ?? [] as $navPage)
                    <a href="{{ $navPage->permalink }}">{{ $navPage->filtered_title }}</a>
                @endforeach
                <a href="{{ url('/wp-admin/index.php') }}">Admin</a>
            </nav>
        </div>
    </header>

    <main class="cj-main">
        <div class="cj-wrap">
            @yield('content')
        </div>
    </main>

    <footer class="cj-footer">
        <div class="cj-wrap">
            &copy; {{ date('Y') }} {{ get_bloginfo('name') }} &middot; Theme: Classic Journal
        </div>
    </footer>

    @wp_footer
</body>
</html>

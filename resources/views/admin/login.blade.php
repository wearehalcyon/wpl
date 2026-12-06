<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In &lsaquo; {{ get_bloginfo('name') }} &#8212; WP-Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="wp-admin min-h-screen flex flex-col items-center justify-center px-4">
    <div class="w-full max-w-[320px]">
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-wp-sidebar text-white text-2xl font-bold shadow">
                W
            </a>
            <h1 class="mt-3 text-lg font-medium text-wp-text">{{ get_bloginfo('name') }}</h1>
        </div>

        @if (session('status'))
            <div class="wp-notice wp-notice-info mb-4">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="wp-notice wp-notice-error mb-4 text-[13px] text-wp-text">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/wp-admin/login') }}" class="bg-white border border-wp-border p-6 shadow-xs">
            @csrf
            <div class="mb-4">
                <label for="user_login" class="block text-[14px] text-wp-text mb-1">Username or Email Address</label>
                <input id="user_login" type="text" name="log" value="{{ old('log') }}" required autofocus
                       class="w-full border border-[#8c8f94] rounded-[4px] px-2.5 py-1.5 text-[16px] focus:outline-none focus:border-wp-primary focus:ring-1 focus:ring-wp-primary">
            </div>

            <div class="mb-4">
                <label for="user_pass" class="block text-[14px] text-wp-text mb-1">Password</label>
                <input id="user_pass" type="password" name="pwd" required
                       class="w-full border border-[#8c8f94] rounded-[4px] px-2.5 py-1.5 text-[16px] focus:outline-none focus:border-wp-primary focus:ring-1 focus:ring-wp-primary">
            </div>

            <div class="flex items-center justify-between mt-4">
                <label class="inline-flex items-center gap-1.5 text-[13px] text-wp-text-muted">
                    <input type="checkbox" name="rememberme" value="1" class="rounded border-[#8c8f94]">
                    <span>Remember Me</span>
                </label>

                <button type="submit" class="wp-button-primary px-4">Log In</button>
            </div>
        </form>

        <p class="mt-4 text-[13px] text-wp-text-muted px-2">
            <a href="{{ url('/') }}" class="hover:text-wp-primary">&larr; Go to {{ get_bloginfo('name') }}</a>
        </p>
    </div>
</body>
</html>

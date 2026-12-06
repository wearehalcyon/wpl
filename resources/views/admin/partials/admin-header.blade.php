@php
    ob_start();
    do_action('admin_notices');
    $adminNoticesOutput = trim((string) ob_get_clean());
@endphp

@if ($adminNoticesOutput !== '')
    <div class="overflow-hidden mb-1">
        {!! $adminNoticesOutput !!}
    </div>
@endif

@if (session('status'))
    <div class="wp-notice wp-notice-success flex items-center justify-between" x-data="{ show: true }" x-show="show">
        <p class="m-0 text-wp-text">{{ session('status') }}</p>
        <button type="button" @click="show = false" class="text-wp-text-muted hover:text-wp-text text-base leading-none cursor-pointer">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="wp-notice wp-notice-error flex items-center justify-between" x-data="{ show: true }" x-show="show">
        <p class="m-0 text-wp-text">{{ session('error') }}</p>
        <button type="button" @click="show = false" class="text-wp-text-muted hover:text-wp-text text-base leading-none cursor-pointer">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="wp-notice wp-notice-error">
        <ul class="m-0 pl-4 list-disc text-wp-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

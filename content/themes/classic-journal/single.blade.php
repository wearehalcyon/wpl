@extends('theme::layout')

@section('title', $post->filtered_title . ' — ' . get_bloginfo('name'))

@section('content')
    <article class="cj-article">
        <h1 style="margin-top:0;">{{ $post->filtered_title }}</h1>
        <p style="font-size:13px;color:#50575e;font-family:sans-serif;">
            {{ optional($post->post_date)->format('F j, Y') }}
            @if ($post->author)
                &middot; {{ $post->author->display_name ?: $post->author->user_login }}
            @endif
        </p>
        <div>{!! $post->filtered_content !!}</div>
    </article>
    <p><a href="{{ url('/') }}">&larr; Back to Home</a></p>
@endsection

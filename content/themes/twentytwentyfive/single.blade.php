@extends('theme::layout')

@section('title', $post->filtered_title . ' — ' . get_bloginfo('name'))

@section('content')
    <article class="tt5-card">
        <div style="margin-bottom: 12px;">
            @foreach ($post->categories as $cat)
                @if ($cat->term)
                    <a class="tt5-badge" href="{{ url('/category/' . $cat->term->slug) }}">{{ $cat->term->name }}</a>
                @endif
            @endforeach
        </div>
        <h1 style="font-size: 34px;">{{ $post->filtered_title }}</h1>
        <div class="tt5-meta">
            <span>Published {{ optional($post->post_date)->format('F j, Y') }}</span>
            @if ($post->author)
                <span>by {{ $post->author->display_name ?: $post->author->user_login }}</span>
            @endif
        </div>
        <div class="tt5-content">
            {!! $post->filtered_content !!}
        </div>
        @if ($post->tags->isNotEmpty())
            <div style="margin-top: 28px; padding-top: 16px; border-top: 1px solid #e5e2dc; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <span style="font-size:12px;color:#5a5a5a;">Tags:</span>
                @foreach ($post->tags as $tag)
                    @if ($tag->term)
                        <a class="tt5-badge" href="{{ url('/tag/' . $tag->term->slug) }}">#{{ $tag->term->name }}</a>
                    @endif
                @endforeach
            </div>
        @endif
    </article>

    <p><a href="{{ url('/') }}" style="color:#2271b1;text-decoration:none;">&larr; Back to all posts</a></p>
@endsection

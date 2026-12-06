@extends('theme::layout')

@section('content')
    @forelse ($posts as $post)
        <article class="cj-article">
            <h2 style="margin-top:0;">
                <a href="{{ $post->permalink }}" style="color:#1d2327;text-decoration:none;">{{ $post->filtered_title }}</a>
            </h2>
            <p style="font-size:13px;color:#50575e;font-family:sans-serif;">
                {{ optional($post->post_date)->format('F j, Y') }}
                @if ($post->author)
                    &middot; {{ $post->author->display_name ?: $post->author->user_login }}
                @endif
            </p>
            <div>{!! $post->filtered_content !!}</div>
        </article>
    @empty
        <div class="cj-article">
            <p>No posts found.</p>
        </div>
    @endforelse
@endsection

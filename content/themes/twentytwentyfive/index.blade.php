@extends('theme::layout')

@section('title', get_bloginfo('name') . ' — ' . get_bloginfo('description'))

@section('content')
    @if (! empty($archiveTitle))
        <div style="margin-bottom: 24px;">
            <p style="margin:0;font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#5a5a5a;">Archive</p>
            <h1 style="margin:4px 0 0;font-size:28px;">{{ $archiveTitle }}</h1>
        </div>
    @endif

    @forelse ($posts as $post)
        <article class="tt5-card">
            <h2>
                <a href="{{ $post->permalink }}">{{ $post->filtered_title }}</a>
            </h2>
            <div class="tt5-meta">
                <span>Published {{ optional($post->post_date)->format('F j, Y') }}</span>
                @if ($post->author)
                    <span>by {{ $post->author->display_name ?: $post->author->user_login }}</span>
                @endif
                @foreach ($post->categories as $cat)
                    @if ($cat->term)
                        <a class="tt5-badge" href="{{ url('/category/' . $cat->term->slug) }}">{{ $cat->term->name }}</a>
                    @endif
                @endforeach
            </div>
            <div class="tt5-content">
                {!! $post->filtered_content !!}
            </div>
        </article>
    @empty
        <div class="tt5-card">
            <h2>Nothing Found</h2>
            <p>No published posts yet. Create your first post in <a href="{{ url('/wp-admin/index.php') }}">WP-Admin</a>.</p>
        </div>
    @endforelse
@endsection

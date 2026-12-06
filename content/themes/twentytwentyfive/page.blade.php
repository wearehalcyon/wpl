@extends('theme::layout')

@section('title', $post->filtered_title . ' — ' . get_bloginfo('name'))

@section('content')
    <article class="tt5-card">
        <h1 style="font-size: 34px; margin-bottom: 20px;">{{ $post->filtered_title }}</h1>
        <div class="tt5-content">
            {!! $post->filtered_content !!}
        </div>
    </article>
@endsection

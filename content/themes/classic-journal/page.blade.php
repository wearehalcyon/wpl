@extends('theme::layout')

@section('title', $post->filtered_title . ' — ' . get_bloginfo('name'))

@section('content')
    <article class="cj-article">
        <h1 style="margin-top:0;">{{ $post->filtered_title }}</h1>
        <div>{!! $post->filtered_content !!}</div>
    </article>
@endsection

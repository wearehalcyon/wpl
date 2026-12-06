@extends('theme::layout')

@section('title', 'Page Not Found — ' . get_bloginfo('name'))

@section('content')
    <div class="tt5-card" style="text-align:center; padding: 56px 32px;">
        <h1 style="font-size:48px; margin-bottom: 8px;">404</h1>
        <p style="color:#5a5a5a; margin-bottom: 20px;">It looks like nothing was found at this location.</p>
        <a href="{{ url('/') }}" style="color:#2271b1;text-decoration:none;font-weight:600;">Return to Homepage</a>
    </div>
@endsection

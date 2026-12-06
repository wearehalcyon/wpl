<div style="height:32px;background:#1d2327;color:#f0f0f1;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:13px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;">
    <div style="display:flex;align-items:center;gap:14px;">
        <a href="{{ url('/wp-admin/index.php') }}" style="color:#f0f0f1;text-decoration:none;font-weight:600;">WP-Admin</a>
        <a href="{{ url('/wp-admin/post-new.php') }}" style="color:#c3c4c7;text-decoration:none;">+ New Post</a>
        <a href="{{ url('/wp-admin/themes.php') }}" style="color:#c3c4c7;text-decoration:none;">Themes</a>
        <a href="{{ url('/wp-admin/plugins.php') }}" style="color:#c3c4c7;text-decoration:none;">Plugins</a>
    </div>
    <div style="display:flex;align-items:center;gap:12px;">
        <span style="color:#c3c4c7;">Howdy, {{ auth()->user()?->display_name ?: auth()->user()?->user_login }}</span>
    </div>
</div>

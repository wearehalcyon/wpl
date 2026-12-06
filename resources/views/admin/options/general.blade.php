@extends('admin.layouts.admin')

@section('title', 'General Settings')

@section('content')
    <div class="mb-4">
        <h1 class="text-[23px] font-normal text-wp-text m-0">General Settings</h1>
    </div>

    <form method="POST" action="{{ url('/wp-admin/options-general.php') }}" class="max-w-3xl">
        @csrf
        <table class="w-full text-[13px] border-separate border-spacing-y-4">
            <tr>
                <th class="text-left align-top w-52 pt-2 font-semibold text-wp-text">
                    <label for="blogname">Site Title</label>
                </th>
                <td>
                    <input id="blogname" type="text" name="blogname" value="{{ old('blogname', $blogname) }}" required
                           class="w-full max-w-md border border-[#8c8f94] bg-white rounded-[4px] px-2.5 py-1.5">
                </td>
            </tr>
            <tr>
                <th class="text-left align-top pt-2 font-semibold text-wp-text">
                    <label for="blogdescription">Tagline</label>
                </th>
                <td>
                    <input id="blogdescription" type="text" name="blogdescription" value="{{ old('blogdescription', $blogdescription) }}"
                           class="w-full max-w-md border border-[#8c8f94] bg-white rounded-[4px] px-2.5 py-1.5">
                    <p class="text-[12px] text-wp-text-muted mt-1 mb-0">In a few words, explain what this site is about.</p>
                </td>
            </tr>
            <tr>
                <th class="text-left align-top pt-2 font-semibold text-wp-text">
                    <label for="siteurl">Site Address (URL)</label>
                </th>
                <td>
                    <input id="siteurl" type="url" name="siteurl" value="{{ old('siteurl', $siteurl) }}" required
                           class="w-full max-w-md border border-[#8c8f94] bg-white rounded-[4px] px-2.5 py-1.5">
                </td>
            </tr>
            <tr>
                <th class="text-left align-top pt-2 font-semibold text-wp-text">
                    <label for="admin_email">Administration Email Address</label>
                </th>
                <td>
                    <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email', $admin_email) }}" required
                           class="w-full max-w-md border border-[#8c8f94] bg-white rounded-[4px] px-2.5 py-1.5">
                </td>
            </tr>
            <tr>
                <th class="text-left align-top pt-2 font-semibold text-wp-text">
                    <label for="posts_per_page">Blog pages show at most</label>
                </th>
                <td>
                    <input id="posts_per_page" type="number" min="1" max="100" name="posts_per_page" value="{{ old('posts_per_page', $posts_per_page) }}" required
                           class="w-24 border border-[#8c8f94] bg-white rounded-[4px] px-2.5 py-1.5">
                    <span class="ml-1 text-wp-text-muted">posts</span>
                </td>
            </tr>
            <tr>
                <th class="text-left align-top pt-1 font-semibold text-wp-text">Search engine visibility</th>
                <td>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="blog_public" value="1" @checked((string) $blog_public === '0')>
                        <span>Discourage search engines from indexing this site</span>
                    </label>
                </td>
            </tr>
        </table>

        <div class="mt-4">
            <button type="submit" class="wp-button-primary px-4">Save Changes</button>
        </div>
    </form>
@endsection

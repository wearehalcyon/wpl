<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WP-Laravel &rsaquo; Installation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="wp-admin min-h-screen py-10 px-4">
    <div class="max-w-[700px] mx-auto">
        {{-- Logo --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-wp-sidebar text-white text-2xl font-bold shadow">
                W
            </div>
            <h1 class="mt-3 text-[24px] font-normal text-wp-text">WP-Laravel 5-Minute Installer</h1>
        </div>

        {{-- Stepper --}}
        <div class="grid grid-cols-4 gap-2 mb-5 text-center text-[12px]">
            @foreach ([1 => '1. Environment', 2 => '2. Database', 3 => '3. Migrations', 4 => '4. Site & Admin'] as $num => $label)
                <div class="py-2 px-2 border rounded-[3px] {{ $step === $num ? 'bg-wp-primary text-white border-wp-primary font-semibold' : ($step > $num ? 'bg-[#edfaef] text-wp-success border-wp-success' : 'bg-white text-wp-text-muted border-wp-border') }}">
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <div class="bg-white border border-wp-border p-7 shadow-xs">
            @if (session('status'))
                <div class="wp-notice wp-notice-success mt-0 mb-5">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="wp-notice wp-notice-error mt-0 mb-5">
                    <ul class="m-0 pl-4 list-disc text-wp-danger">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STEP 1: Environment Check --}}
            @if ($step === 1)
                <h2 class="text-[19px] font-normal mt-0 mb-3">Step 1: Environment Requirements</h2>
                <p class="text-wp-text-muted mb-5">Before getting started, let's verify that your server meets WP-Laravel's requirements.</p>

                <div class="space-y-4">
                    <div>
                        <h3 class="text-[13px] font-semibold uppercase tracking-wide text-wp-text-muted mb-2">PHP Runtime</h3>
                        <div class="flex items-center justify-between py-2 px-3 bg-wp-bg border border-wp-border-light">
                            <span>PHP Version (8.3+ required)</span>
                            <span class="font-semibold {{ $checks['php']['ok'] ? 'text-wp-success' : 'text-wp-danger' }}">
                                {{ $checks['php']['version'] }} {{ $checks['php']['ok'] ? '✓' : '✗' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-[13px] font-semibold uppercase tracking-wide text-wp-text-muted mb-2">PHP Extensions</h3>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($checks['extensions'] as $ext => $ok)
                                <div class="flex items-center justify-between py-1.5 px-3 bg-wp-bg border border-wp-border-light">
                                    <code>{{ $ext }}</code>
                                    <span class="font-semibold {{ $ok ? 'text-wp-success' : 'text-wp-danger' }}">{{ $ok ? 'OK ✓' : 'Missing ✗' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-[13px] font-semibold uppercase tracking-wide text-wp-text-muted mb-2">Directory & File Permissions</h3>
                        <div class="space-y-1.5">
                            @foreach ($checks['permissions'] as $path => $ok)
                                <div class="flex items-center justify-between py-1.5 px-3 bg-wp-bg border border-wp-border-light">
                                    <code>{{ $path }}</code>
                                    <span class="font-semibold {{ $ok ? 'text-wp-success' : 'text-wp-danger' }}">{{ $ok ? 'Writable ✓' : 'Not Writable ✗' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    @if ($checks['all_passed'])
                        <a href="{{ url('/wp-admin/install.php?step=2') }}" class="wp-button-primary px-5">Let's go! &rarr;</a>
                    @else
                        <span class="text-wp-danger font-medium">Please fix the failed requirements above and reload this page.</span>
                    @endif
                </div>

            {{-- STEP 2: MySQL Database Configuration --}}
            @elseif ($step === 2)
                <h2 class="text-[19px] font-normal mt-0 mb-3">Step 2: MySQL Database Configuration</h2>
                <p class="text-wp-text-muted mb-5">Enter your MySQL database connection details. We will verify the connection live and write your <code>.env</code> file.</p>

                <form method="POST" action="{{ url('/wp-admin/install.php/database') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label class="block font-semibold mb-1">Database Host</label>
                            <input type="text" name="db_host" value="{{ old('db_host', $dbConfig['host']) }}" required
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Port</label>
                            <input type="number" name="db_port" value="{{ old('db_port', $dbConfig['port']) }}" required
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Database Name</label>
                        <input type="text" name="db_database" value="{{ old('db_database', $dbConfig['database']) }}" required
                               class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold mb-1">Username</label>
                            <input type="text" name="db_username" value="{{ old('db_username', $dbConfig['username']) }}" required
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Password</label>
                            <input type="password" name="db_password" value="{{ old('db_password', $dbConfig['password']) }}"
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold mb-1">Table Prefix</label>
                            <input type="text" name="table_prefix" value="{{ old('table_prefix', $dbConfig['prefix']) }}" required
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                            <p class="text-[12px] text-wp-text-muted mt-1 mb-0">Default: <code>wp_</code></p>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Unix Socket (Optional)</label>
                            <input type="text" name="db_socket" value="{{ old('db_socket', $dbConfig['socket']) }}"
                                   placeholder="/path/to/mysqld.sock"
                                   class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                            <p class="text-[12px] text-wp-text-muted mt-1 mb-0">Leave populated for LocalWP MySQL sockets.</p>
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-between">
                        <a href="{{ url('/wp-admin/install.php?step=1') }}" class="wp-button-secondary">&larr; Back</a>
                        <button type="submit" class="wp-button-primary px-5">Test Connection &amp; Continue &rarr;</button>
                    </div>
                </form>

            {{-- STEP 3: Run Migrations --}}
            @elseif ($step === 3)
                <h2 class="text-[19px] font-normal mt-0 mb-3">Step 3: Create WordPress Database Tables</h2>
                <p class="text-wp-text-muted mb-5">
                    Your MySQL configuration is saved with table prefix <code>{{ config('wp.table_prefix', 'wp_') }}</code>.
                    Click below to execute Laravel migrations and create <code>wp_options</code>, <code>wp_posts</code>, <code>wp_postmeta</code>,
                    <code>wp_terms</code>, <code>wp_term_taxonomy</code>, <code>wp_term_relationships</code>, <code>wp_users</code>, and <code>wp_usermeta</code>.
                </p>

                <form method="POST" action="{{ url('/wp-admin/install.php/migrate') }}" class="flex items-center justify-between pt-2">
                    @csrf
                    <a href="{{ url('/wp-admin/install.php?step=2') }}" class="wp-button-secondary">&larr; Back</a>
                    <button type="submit" class="wp-button-primary px-5">Run the Installation Migrations &rarr;</button>
                </form>

            {{-- STEP 4: Site Information & Super Admin + Seed Core Data --}}
            @elseif ($step === 4)
                <h2 class="text-[19px] font-normal mt-0 mb-3">Step 4: Information Needed</h2>
                <p class="text-wp-text-muted mb-4">Provide your site title and administrator credentials. Completing this step will seed your initial post, sample page, default category, and activate the Twenty Twenty-Five theme.</p>

                @if ($migrationOutput)
                    <pre class="bg-wp-bg border border-wp-border-light p-3 text-[11px] overflow-x-auto mb-5">{{ $migrationOutput }}</pre>
                @endif

                <form method="POST" action="{{ url('/wp-admin/install.php/setup') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block font-semibold mb-1">Site Title</label>
                        <input type="text" name="site_title" value="{{ old('site_title', 'My WP-Laravel Site') }}" required
                               class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Admin Username</label>
                        <input type="text" name="admin_username" value="{{ old('admin_username', 'admin') }}" required
                               class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Admin Password</label>
                        <input type="password" name="admin_password" required minlength="6"
                               class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Your Email</label>
                        <input type="email" name="admin_email" value="{{ old('admin_email', 'admin@example.com') }}" required
                               class="w-full border border-[#8c8f94] rounded-[3px] px-2.5 py-1.5">
                    </div>

                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="discourage_search" value="1">
                            <span>Discourage search engines from indexing this site</span>
                        </label>
                    </div>

                    <div class="pt-3 flex items-center justify-between">
                        <a href="{{ url('/wp-admin/install.php?step=3') }}" class="wp-button-secondary">&larr; Back</a>
                        <button type="submit" class="wp-button-primary px-5">Install WP-Laravel</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</body>
</html>

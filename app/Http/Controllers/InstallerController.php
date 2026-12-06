<?php

namespace App\Http\Controllers;

use App\Core\Options\OptionRepository;
use App\Models\WpPost;
use App\Models\WpTerm;
use App\Models\WpTermTaxonomy;
use App\Models\WpUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PDO;
use Throwable;

class InstallerController extends Controller
{
    public function index(Request $request): View
    {
        $step = max(1, min(4, (int) $request->query('step', 1)));

        return view('installer.index', [
            'step' => $step,
            'checks' => $this->runEnvironmentChecks(),
            'dbConfig' => [
                'host' => (string) env('DB_HOST', 'localhost'),
                'port' => (string) env('DB_PORT', '3306'),
                'database' => (string) env('DB_DATABASE', 'local'),
                'username' => (string) env('DB_USERNAME', 'root'),
                'password' => (string) env('DB_PASSWORD', ''),
                'socket' => (string) env('DB_SOCKET', ''),
                'prefix' => (string) config('wp.table_prefix', 'wp_'),
            ],
            'migrationOutput' => session('migration_output'),
        ]);
    }

    public function saveDatabase(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'db_host' => ['required', 'string', 'max:255'],
            'db_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:255'],
            'db_username' => ['required', 'string', 'max:255'],
            'db_password' => ['nullable', 'string', 'max:255'],
            'db_socket' => ['nullable', 'string', 'max:500'],
            'table_prefix' => ['required', 'regex:/^[A-Za-z0-9_]+$/', 'max:32'],
        ]);

        $prefix = str_ends_with($data['table_prefix'], '_')
            ? $data['table_prefix']
            : $data['table_prefix'].'_';

        // Test live MySQL connection before modifying .env
        try {
            $socket = trim((string) ($data['db_socket'] ?? ''));
            $dsn = $socket !== ''
                ? sprintf('mysql:unix_socket=%s;dbname=%s;charset=utf8mb4', $socket, $data['db_database'])
                : sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $data['db_host'], (int) $data['db_port'], $data['db_database']);

            new PDO($dsn, $data['db_username'], (string) ($data['db_password'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]);
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['db_connection' => 'Database connection failed: '.$e->getMessage()]);
        }

        $this->updateEnvFile([
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $data['db_host'],
            'DB_PORT' => (string) $data['db_port'],
            'DB_DATABASE' => $data['db_database'],
            'DB_USERNAME' => $data['db_username'],
            'DB_PASSWORD' => (string) ($data['db_password'] ?? ''),
            'DB_SOCKET' => trim((string) ($data['db_socket'] ?? '')),
            'WP_TABLE_PREFIX' => $prefix,
        ]);

        return redirect('/wp-admin/install.php?step=3')
            ->with('status', 'MySQL connection succeeded and .env was updated.');
    }

    public function runMigrations(): RedirectResponse
    {
        try {
            DB::purge('mysql');
            Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output());

            return redirect('/wp-admin/install.php?step=4')
                ->with('status', 'Database tables created successfully.')
                ->with('migration_output', $output);
        } catch (Throwable $e) {
            return back()->withErrors(['migrate' => 'Migration failed: '.$e->getMessage()]);
        }
    }

    public function completeSetup(Request $request, OptionRepository $options): RedirectResponse
    {
        $data = $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'admin_username' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/'],
            'admin_password' => ['required', 'string', 'min:6', 'max:255'],
            'admin_email' => ['required', 'email', 'max:100'],
            'discourage_search' => ['nullable'],
        ]);

        $prefix = (string) config('wp.table_prefix', 'wp_');
        $now = now();
        $nowGmt = now('UTC');

        // 1. Create Super Admin in wp_users
        $admin = WpUser::query()->updateOrCreate(
            ['user_login' => $data['admin_username']],
            [
                'user_pass' => Hash::make($data['admin_password']),
                'user_nicename' => Str::slug($data['admin_username']) ?: 'admin',
                'user_email' => $data['admin_email'],
                'user_url' => url('/'),
                'user_registered' => $nowGmt,
                'user_activation_key' => '',
                'user_status' => 0,
                'display_name' => $data['admin_username'],
            ]
        );

        $admin->updateMeta($prefix.'capabilities', ['administrator' => true]);
        $admin->updateMeta($prefix.'user_level', 10);

        // 2. Seed default category "Uncategorized"
        $uncatTerm = WpTerm::query()->firstOrCreate(
            ['slug' => 'uncategorized'],
            ['name' => 'Uncategorized', 'term_group' => 0]
        );

        $uncatTax = WpTermTaxonomy::query()->firstOrCreate(
            ['term_id' => $uncatTerm->term_id, 'taxonomy' => 'category'],
            ['description' => 'Default category', 'parent' => 0, 'count' => 1]
        );

        // 3. Seed sample post "Hello world!"
        $helloPost = WpPost::query()->firstOrCreate(
            ['post_name' => 'hello-world', 'post_type' => 'post'],
            [
                'post_author' => $admin->ID,
                'post_date' => $now,
                'post_date_gmt' => $nowGmt,
                'post_content' => '<p>Welcome to <strong>WP-Laravel</strong>. This is your first post. Edit or delete it, then start writing!</p>',
                'post_title' => 'Hello world!',
                'post_excerpt' => '',
                'post_status' => 'publish',
                'comment_status' => 'open',
                'ping_status' => 'open',
                'post_modified' => $now,
                'post_modified_gmt' => $nowGmt,
                'post_parent' => 0,
                'guid' => url('/?p=1'),
                'menu_order' => 0,
                'comment_count' => 0,
            ]
        );

        $helloPost->taxonomies()->syncWithoutDetaching([$uncatTax->term_taxonomy_id]);
        $uncatTax->recount();

        // 4. Seed sample page "Sample Page"
        WpPost::query()->firstOrCreate(
            ['post_name' => 'sample-page', 'post_type' => 'page'],
            [
                'post_author' => $admin->ID,
                'post_date' => $now,
                'post_date_gmt' => $nowGmt,
                'post_content' => '<p>This is an example page. It is different from a blog post because it stays in one place and shows up in your site navigation.</p><p>You can edit this page using the Classic TinyMCE editor in <strong>WP-Admin &rarr; Pages</strong>.</p>',
                'post_title' => 'Sample Page',
                'post_excerpt' => '',
                'post_status' => 'publish',
                'comment_status' => 'closed',
                'ping_status' => 'closed',
                'post_modified' => $now,
                'post_modified_gmt' => $nowGmt,
                'post_parent' => 0,
                'guid' => url('/?page_id=2'),
                'menu_order' => 0,
                'comment_count' => 0,
            ]
        );

        // 5. Seed initial wp_options
        $options->update('blogname', $data['site_title']);
        $options->update('blogdescription', 'Just another WP-Laravel site');
        $options->update('siteurl', rtrim(url('/'), '/'));
        $options->update('admin_email', $data['admin_email']);
        $options->update('active_plugins', ['hello-dolly/hello-dolly.php']);
        $options->update('template', 'twentytwentyfive');
        $options->update('stylesheet', 'twentytwentyfive');
        $options->update('posts_per_page', '10');
        $options->update('blog_public', $request->boolean('discourage_search') ? '0' : '1');
        $options->update('installed', '1');
        $options->flush();

        return redirect('/wp-admin/login')
            ->with('status', 'WP-Laravel has been installed successfully! Log in with your new admin account.');
    }

    /**
     * @return array{php: array{version: string, ok: bool}, extensions: array<string, bool>, permissions: array<string, bool>, all_passed: bool}
     */
    protected function runEnvironmentChecks(): array
    {
        $phpOk = version_compare(PHP_VERSION, '8.3.0', '>=');

        $extensions = [
            'openssl' => extension_loaded('openssl'),
            'pdo' => extension_loaded('pdo'),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'mbstring' => extension_loaded('mbstring'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
            'ctype' => extension_loaded('ctype'),
            'json' => extension_loaded('json'),
        ];

        $contentPath = (string) config('wp.content_path', base_path('content'));
        $permissions = [
            'content/' => is_dir($contentPath) && is_writable($contentPath),
            'content/plugins/' => is_dir($contentPath.'/plugins') && is_writable($contentPath.'/plugins'),
            'content/themes/' => is_dir($contentPath.'/themes') && is_writable($contentPath.'/themes'),
            'storage/' => is_dir(storage_path()) && is_writable(storage_path()),
            '.env' => file_exists(base_path('.env')) ? is_writable(base_path('.env')) : is_writable(base_path()),
        ];

        $allPassed = $phpOk
            && ! in_array(false, $extensions, true)
            && ! in_array(false, $permissions, true);

        return [
            'php' => ['version' => PHP_VERSION, 'ok' => $phpOk],
            'extensions' => $extensions,
            'permissions' => $permissions,
            'all_passed' => $allPassed,
        ];
    }

    /**
     * @param  array<string, string>  $values
     */
    protected function updateEnvFile(array $values): void
    {
        $envPath = base_path('.env');
        if (! file_exists($envPath) && file_exists(base_path('.env.example'))) {
            copy(base_path('.env.example'), $envPath);
        }

        $content = file_exists($envPath) ? (string) file_get_contents($envPath) : '';

        foreach ($values as $key => $value) {
            $needsQuotes = $value !== '' && (str_contains($value, ' ') || str_contains($value, '#') || str_contains($value, '/'));
            $formatted = $needsQuotes ? '"'.addslashes($value).'"' : $value;
            $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

            if (preg_match($pattern, $content)) {
                $content = (string) preg_replace($pattern, $key.'='.$formatted, $content);
            } else {
                $content = rtrim($content, "\n")."\n".$key.'='.$formatted."\n";
            }
        }

        file_put_contents($envPath, $content);
    }
}

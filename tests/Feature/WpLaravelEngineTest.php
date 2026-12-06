<?php

namespace Tests\Feature;

use App\Core\Hooks\HookManager;
use App\Core\Options\OptionRepository;
use App\Core\Plugins\PluginManager;
use App\Core\Themes\ThemeManager;
use App\Models\WpPost;
use App\Models\WpUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WpLaravelEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(HookManager::class)->reset();
        app(OptionRepository::class)->flush();
        app(PluginManager::class)->reset();
        app(ThemeManager::class)->reset();
    }

    protected function completeInstaller(): WpUser
    {
        $response = $this->post('/wp-admin/install.php/setup', [
            'site_title' => 'Test WP-Laravel Blog',
            'admin_username' => 'superadmin',
            'admin_password' => 'secret123',
            'admin_email' => 'admin@wpl.local',
        ]);

        $response->assertRedirect('/wp-admin/login');

        $user = WpUser::query()->where('user_login', 'superadmin')->firstOrFail();
        $this->assertSame('Test WP-Laravel Blog', get_option('blogname'));
        $this->assertSame('1', (string) get_option('installed'));

        return $user;
    }

    public function test_installer_seeds_core_data_and_allows_admin_login(): void
    {
        $this->get('/')->assertRedirect('/wp-admin/install.php');

        $this->completeInstaller();

        // Already installed should redirect installer back to wp-admin
        $this->get('/wp-admin/install.php')->assertRedirect('/wp-admin/index.php');

        // Login via /wp-admin/login
        $this->post('/wp-admin/login', [
            'log' => 'superadmin',
            'pwd' => 'secret123',
        ])->assertRedirect('/wp-admin/index.php');

        // Dashboard loads with seeded content and Hello Dolly active
        $this->get('/wp-admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Hello world!');
    }

    public function test_posts_crud_quick_edit_and_eav_postmeta(): void
    {
        $admin = $this->completeInstaller();
        $this->actingAs($admin);

        // Create a post with custom fields (wp_postmeta)
        $this->post('/wp-admin/post.php', [
            'post_type' => 'post',
            'post_title' => 'Laravel Meets WordPress',
            'post_name' => 'laravel-meets-wordpress',
            'post_content' => '<p>Classic TinyMCE content body.</p>',
            'post_status' => 'publish',
            'tags' => 'laravel, wordpress',
            'meta_keys' => ['subtitle', 'reading_time'],
            'meta_values' => ['A Modular Engine', '5 min'],
        ])->assertRedirect();

        $post = WpPost::query()->where('post_name', 'laravel-meets-wordpress')->firstOrFail();
        $this->assertSame('A Modular Engine', $post->getMeta('subtitle'));
        $this->assertSame('5 min', get_post_meta($post->ID, 'reading_time', true));

        // Verify post renders on frontend
        $this->get('/laravel-meets-wordpress')
            ->assertOk()
            ->assertSee('Laravel Meets WordPress')
            ->assertSee('Classic TinyMCE content body.');

        // Quick Edit from WP-Admin list table
        $this->post('/wp-admin/edit.php/quick-edit/'.$post->ID, [
            'post_title' => 'Laravel 13 Meets WordPress',
            'post_name' => 'laravel-13-meets-wordpress',
            'post_status' => 'publish',
        ])->assertRedirect();

        $post->refresh();
        $this->assertSame('Laravel 13 Meets WordPress', $post->post_title);
    }

    public function test_dynamic_theme_switching_via_admin_ui(): void
    {
        $admin = $this->completeInstaller();
        $this->actingAs($admin);

        // Default theme is twentytwentyfive
        $this->get('/')
            ->assertOk()
            ->assertSee('theme-twentytwentyfive')
            ->assertSee('Theme: Twenty Twenty-Five');

        // Switch theme to classic-journal via UI endpoint
        $this->post('/wp-admin/themes.php/activate', [
            'theme' => 'classic-journal',
        ])->assertRedirect('/wp-admin/themes.php');

        $this->assertSame('classic-journal', get_option('stylesheet'));
        $this->assertSame('classic-journal', get_option('template'));

        // Reset runtime caches to simulate a fresh HTTP request
        app(HookManager::class)->reset();
        app(ThemeManager::class)->reset();

        // Frontend immediately renders Classic Journal theme
        $this->get('/')
            ->assertOk()
            ->assertSee('theme-classic-journal')
            ->assertSee('Theme: Classic Journal');
    }

    public function test_custom_plugin_with_the_content_filter_modifies_frontend_output(): void
    {
        $admin = $this->completeInstaller();
        $this->actingAs($admin);

        $pluginDir = base_path('content/plugins/wpl-test-signature');
        $pluginFile = $pluginDir.'/wpl-test-signature.php';
        $relativeFile = 'wpl-test-signature/wpl-test-signature.php';

        if (! is_dir($pluginDir)) {
            mkdir($pluginDir, 0755, true);
        }

        file_put_contents($pluginFile, <<<'PHP'
<?php
/*
Plugin Name: WPL Test Signature
Description: Appends a verified signature banner via the_content filter.
Author: Verification Suite
Version: 1.0.0
*/

add_filter('the_content', function (string $content): string {
    return $content . '<p class="wpl-plugin-signature">[Filtered by WPL Test Signature Plugin]</p>';
}, 15);
PHP);

        try {
            // Confirm plugin appears in /wp-admin/plugins.php
            $this->get('/wp-admin/plugins.php')
                ->assertOk()
                ->assertSee('WPL Test Signature');

            // Activate via WP-Admin UI
            $this->post('/wp-admin/plugins.php/activate', [
                'plugin' => $relativeFile,
            ])->assertRedirect('/wp-admin/plugins.php');

            $this->assertContains($relativeFile, app(PluginManager::class)->getActivePlugins());

            // Simulate next HTTP request
            app(HookManager::class)->reset();
            app(PluginManager::class)->reset();
            app(ThemeManager::class)->reset();

            // Verify frontend output contains the filtered signature from the custom plugin
            $this->get('/hello-world')
                ->assertOk()
                ->assertSee('[Filtered by WPL Test Signature Plugin]');

            // Deactivate via WP-Admin UI
            $this->post('/wp-admin/plugins.php/deactivate', [
                'plugin' => $relativeFile,
            ])->assertRedirect('/wp-admin/plugins.php');

            $this->assertNotContains($relativeFile, app(PluginManager::class)->getActivePlugins());
        } finally {
            @unlink($pluginFile);
            @rmdir($pluginDir);
        }
    }
}

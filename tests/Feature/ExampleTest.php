<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_uninstalled_application_redirects_to_installer(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/wp-admin/install.php');

        $this->get('/wp-admin/install.php')
            ->assertStatus(200)
            ->assertSee('WP-Laravel 5-Minute Installer');
    }
}

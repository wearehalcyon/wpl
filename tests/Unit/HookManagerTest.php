<?php

namespace Tests\Unit;

use App\Core\Hooks\HookManager;
use Tests\TestCase;

class HookManagerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        app(HookManager::class)->reset();
    }

    public function test_action_priorities_and_accepted_args(): void
    {
        $log = [];

        add_action('wp_test_action', function (string $a, string $b) use (&$log): void {
            $log[] = "p20:{$a}-{$b}";
        }, 20, 2);

        add_action('wp_test_action', function (string $a) use (&$log): void {
            $log[] = "p5:{$a}";
        }, 5, 1);

        add_action('wp_test_action', function (string $a, string $b) use (&$log): void {
            $log[] = "p10:{$a}+{$b}";
        }, 10, 2);

        $this->assertTrue(has_action('wp_test_action'));
        do_action('wp_test_action', 'alpha', 'beta', 'gamma');

        $this->assertSame(['p5:alpha', 'p10:alpha+beta', 'p20:alpha-beta'], $log);
        $this->assertSame(1, did_action('wp_test_action'));
    }

    public function test_filter_pipeline_respects_priority_and_args(): void
    {
        add_filter('the_content', fn (string $content): string => $content.' [second]', 20);
        add_filter('the_content', fn (string $content, string $suffix): string => strtoupper($content).$suffix, 5, 2);
        add_filter('the_content', fn (string $content): string => "<div class=\"wrapped\">{$content}</div>", 30);

        $this->assertTrue(has_filter('the_content'));

        $result = apply_filters('the_content', 'hello world', '!');

        $this->assertSame('<div class="wrapped">HELLO WORLD! [second]</div>', $result);
    }

    public function test_remove_action_and_remove_filter(): void
    {
        $cb = fn (string $v): string => $v.'-modified';

        add_filter('custom_filter', $cb, 15);
        $this->assertSame(15, has_filter('custom_filter', $cb));
        $this->assertSame('ok-modified', apply_filters('custom_filter', 'ok'));

        $this->assertTrue(remove_filter('custom_filter', $cb, 15));
        $this->assertFalse(has_filter('custom_filter', $cb));
        $this->assertSame('ok', apply_filters('custom_filter', 'ok'));
    }
}

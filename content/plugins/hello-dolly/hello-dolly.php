<?php
/*
Plugin Name: Hello Dolly
Plugin URI: https://wordpress.org/plugins/hello-dolly/
Description: This is not just a plugin, it symbolizes the hope and enthusiasm of an entire generation summed up in two words sung most famously by Louis Armstrong: Hello, Dolly.
Author: Matt Mullenweg
Version: 1.7.2
Author URI: https://ma.tt/
*/

if (! function_exists('hello_dolly_get_lyric')) {
    function hello_dolly_get_lyric(): string
    {
        $lyrics = [
            "Hello, Dolly",
            "Well, hello, Dolly",
            "It's so nice to have you back where you belong",
            "You're lookin' swell, Dolly",
            "I can tell, Dolly",
            "You're still glowin', you're still crowin'",
            "You're still goin' strong",
            "I feel the room swayin'",
            "While the band's playin'",
            "One of our old favorite songs from way back when",
            "So, take her wrap, fellas",
            "Dolly, never go away again",
        ];

        return $lyrics[array_rand($lyrics)];
    }
}

add_action('admin_notices', function (): void {
    $chosen = hello_dolly_get_lyric();
    echo '<p id="dolly" style="float:right;margin:0;padding:4px 0 0;font-size:12px;color:#50575e;font-style:italic;">'
        .esc_html($chosen)
        .'</p>';
});

register_activation_hook(__FILE__, function (): void {
    update_option('hello_dolly_activated_at', now()->toDateTimeString(), 'no');
});

register_deactivation_hook(__FILE__, function (): void {
    delete_option('hello_dolly_activated_at');
});

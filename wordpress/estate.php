<?php
defined('ABSPATH') || exit;
nocache_headers();
$base = plugin_dir_url(__FILE__) . 'app/';
$page = get_queried_object();
$tagline = trim(wp_strip_all_tags($page->post_content, true));
$html = file_get_contents(__DIR__ . '/app/index.html');
echo strtr($html, [
    '<head>' => '<head><base href="' . esc_url($base) . '">',
    'https://aurum.virtualproperty.my/hero.' => esc_url($base) . 'hero.',
    'https://aurum.virtualproperty.my/' => esc_url_raw(get_permalink($page)) ,
    ' const [audio,toggle,enter]=card.querySelectorAll(\'button\');' =>
        ' const [audio,toggle,enter]=card.querySelectorAll("button");' .
        'card.querySelector("section p").textContent=' .
        wp_json_encode($tagline ?: 'A day in your future home.', JSON_HEX_TAG | JSON_HEX_AMP) . ';'
]);

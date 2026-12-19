<?php
defined('ABSPATH') || exit;
// Only bundled for the explicitly selected temporary Hostinger installation.
add_action('init', static function () {
    if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'STAGE_DOMAIN' || get_option('aurum_stage_id')) return;
    update_option('blog_public', '0');
    $id = wp_insert_post(['post_title'=>'Aurum Hills','post_type'=>'page','post_status'=>'publish']);
    if (!$id) return;
    update_post_meta($id, '_wp_page_template', 'aurum-estate.php');
    update_option('page_on_front', $id);
    update_option('show_on_front', 'page');
    update_option('aurum_stage_id', $id);
});
add_action('send_headers', static function () {
    header('X-Robots-Tag: noindex, nofollow');
});

// Temporary review destination only until the editor saves tour settings.
add_filter('default_option_aurum_tours', static function ($default) {
    if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'STAGE_DOMAIN') return $default;
    return ['main'=>home_url('/')];
});

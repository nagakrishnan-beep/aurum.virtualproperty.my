<?php
/**
 * Plugin Name: Aurum Hills Interactive Estate
 * Description: Adds a full-screen Aurum page template. Edit the page text to set the arrival tagline.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;
add_filter('theme_page_templates', static function ($templates) {
    $templates['aurum-estate.php'] = 'Aurum Hills — Interactive estate';
    return $templates;
});
add_filter('template_include', static function ($path) {
    if (is_page() && !post_password_required() &&
        get_page_template_slug(get_queried_object_id()) === 'aurum-estate.php') {
        return __DIR__ . '/estate.php';
    }
    return $path;
}, 99);

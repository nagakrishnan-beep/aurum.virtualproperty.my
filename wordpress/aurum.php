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

add_action('customize_register', static function ($manager) {
    $manager->add_section('aurum_media', ['title'=>'Aurum Hills media']);
    foreach (['landscape'=>'Landscape film','portrait'=>'Portrait film','poster'=>'Film poster',
              'a'=>'Aurelle photo','b'=>'Aurora photo','c'=>'Auvera photo'] as $key=>$label) {
        $id = 'aurum_' . $key;
        $manager->add_setting($id, ['type'=>'option','sanitize_callback'=>'absint']);
        $manager->add_control(new WP_Customize_Media_Control($manager, $id, [
            'label'=>$label, 'section'=>'aurum_media',
            'mime_type'=>in_array($key,['landscape','portrait'],true) ? 'video' : 'image'
        ]));
    }
});

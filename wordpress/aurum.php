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

// A single Settings page keeps tour destinations independent of theme menus.
function aurum_tour_labels() {
    return [
        'main'=>'Landing page · Main 360° tour', 'aerial'=>'Aerial masterplan', 'ground'=>'Street View',
        'a'=>'Type A · Aurelle', 'b'=>'Type B · Aurora', 'c'=>'Bungalow · Auvera',
        'f0'=>'Multipurpose Hall', 'f1'=>'Zen Wellness Garden', 'f2'=>'Therapeutic Reflexology Walk',
        'f3'=>'Serene Recreational Park', 'f4'=>'Garden Courtyard', 'f5'=>'Pickleball Court',
        'f6'=>'Outdoor Fitness Station', 'f7'=>'Children’s Playground', 'f8'=>'Basketball Court',
        'f9'=>'Sky Wellness Deck', 'f10'=>'The Nest', 'f11'=>'Hillside Canopy Lounge',
        'f12'=>'Jogging & Biking Trail'
    ];
}
function aurum_clean_tours($input) {
    $urls = [];
    foreach (aurum_tour_labels() as $key=>$label) {
        $value = trim(is_string($input[$key] ?? null) ? $input[$key] : '');
        if (!$value) continue;
        $parts = wp_parse_url($value);
        if (empty($parts['host']) || ($parts['scheme'] ?? '') !== 'https' ||
            isset($parts['user']) || isset($parts['pass']) || !filter_var($value, FILTER_VALIDATE_URL)) {
            add_settings_error('aurum_tours', 'invalid_'.$key, $label.' requires an HTTPS tour URL. No changes saved.');
            return get_option('aurum_tours', []);
        }
        $urls[$key] = $value;
    }
    return $urls;
}
add_action('admin_init', static function () {
    register_setting('aurum_tours', 'aurum_tours', ['type'=>'array', 'sanitize_callback'=>'aurum_clean_tours']);
});
add_action('admin_menu', static function () {
    add_options_page('Aurum 360° Tours','Aurum 360° Tours','manage_options','aurum-tours',static function () {
        $urls = get_option('aurum_tours', []);
        echo '<div class="wrap"><h1>Aurum 360° Tours</h1><p>Paste published 3DVista HTTPS URLs, including any panorama parameters. Tours open in a new tab. The landing page uses the main URL, then aerial, then Street View if blank. Clear all three to hide the landing link. Home and facility links appear only on their detail panels.</p><form method="post" action="options.php">';
        settings_fields('aurum_tours');
        foreach (aurum_tour_labels() as $key=>$label) {
            if (in_array($key,['main','a','f0'],true)) echo '<h2>'.esc_html(['main'=>'Estate','a'=>'Residences','f0'=>'Facilities'][$key]).'</h2>';
            printf('<p><label for="tour-%1$s">%2$s</label><br><input type="url" class="large-text" id="tour-%1$s" name="aurum_tours[%1$s]" value="%3$s" placeholder="https://"></p>',esc_attr($key),esc_html($label),esc_attr($urls[$key] ?? ''));
        }
        submit_button();
        echo '</form></div>';
    });
});

// Bootstrap the dedicated production homepage once. Leave other installs opt-in.
add_action('init', static function () {
    if (home_url('/') !== 'https://aurum.virtualproperty.my/' || get_option('aurum_front_id')) return;
    if (get_option('page_on_front')) return;
    $page = get_page_by_path('aurum-hills');
    if ($page && get_page_template_slug($page->ID) !== 'aurum-estate.php') return;
    $id = $page ? $page->ID : wp_insert_post([
        'post_title'=>'Aurum Hills', 'post_name'=>'aurum-hills',
        'post_type'=>'page', 'post_status'=>'publish',
        'page_template'=>'aurum-estate.php', 'comment_status'=>'closed'
    ]);
    if (!$id) return;
    update_post_meta($id, '_wp_page_template', 'aurum-estate.php');
    add_option('aurum_tours', ['main'=>home_url('/')]);
    update_option('page_on_front', $id);
    update_option('show_on_front', 'page');
    update_option('aurum_front_id', $id);
});

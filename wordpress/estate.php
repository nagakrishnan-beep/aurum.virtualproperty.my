<?php
defined('ABSPATH') || exit;
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; upgrade-insecure-requests");
header('X-Frame-Options: SAMEORIGIN');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
$public = !is_user_logged_in() && !is_preview() && !is_customize_preview()
    && !$_COOKIE && !$_GET && !headers_sent() && !preg_grep('/^Set-Cookie:/i',headers_list())
    && in_array($_SERVER['REQUEST_METHOD'], ['GET','HEAD'], true);
if (!$public) nocache_headers();
$base = plugin_dir_url(__FILE__) . 'app/';
$page = get_queried_object();
$tagline = trim(wp_strip_all_tags($page->post_content, true));
$html = file_get_contents(__DIR__ . '/app/index.html');
$changes = [
    '/*WP_TOURS*/{}' => wp_json_encode((object)get_option('aurum_tours', []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
    '<meta charset=utf-8>' => '<meta charset=utf-8>' . (get_option('blog_public') ? '' : '<meta name="robots" content="noindex,nofollow">'),
    '<head>' => '<head><base href="' . esc_url($base) . '">',
    'https://aurum.virtualproperty.my/hero.' => esc_url($base) . 'hero.',
    'https://aurum.virtualproperty.my/' => esc_url_raw(get_permalink($page)) ,
    ' const [audio,toggle,enter]=card.querySelectorAll(\'button\');' =>
        ' const [audio,toggle,enter]=card.querySelectorAll("button");' .
        'card.querySelector("section p").textContent=' .
        wp_json_encode($tagline ?: 'A day in your future home.', JSON_HEX_TAG | JSON_HEX_AMP) . ';'
];
foreach (['landscape'=>'aurum-film.054036c2e605.mp4','portrait'=>'aurum-portrait.1825493ac518.mp4',
          'poster'=>'0.234cf5ec63c4.webp','a'=>'4.webp','b'=>'6.webp','c'=>'1.webp'] as $key=>$file) {
    $attachment = absint(get_option('aurum_' . $key));
    if (!$attachment) continue;
    $url = wp_get_attachment_url($attachment);
    if (!$url || !preg_match('~^https?://[a-zA-Z0-9./_%+-]+$~D', $url)) continue;
    if (strlen($key) === 1) {
        if (!wp_attachment_is_image($attachment)) continue;
        if (preg_match('/"'.preg_quote($file,'/').'": "([^"]+)"/', $html, $match)) $changes[$match[1]] = $url;
    } elseif ($key === 'poster' ? wp_attachment_is_image($attachment) : get_post_mime_type($attachment)==='video/mp4') {
        $changes[$file] = $url;
    }
}
$body = strtr($html, $changes);
if ($public) {
    header_remove('Expires');
    header('Cache-Control: public, max-age=0, s-maxage=60, must-revalidate');
    header('Vary: Cookie', false);
    header('X-LiteSpeed-Cache-Control: public,max-age=60');
    $etag = 'W/"'.hash('sha256', $body).'"';
    header('ETag: '.$etag);
    if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        status_header(304);
        exit;
    }
}
echo $body;

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$pages = $wpdb->get_results("
    SELECT post_id, meta_value 
    FROM {$wpdb->postmeta} 
    WHERE meta_key = 'page_sections'
");

echo "Pages using page_sections:\n";
foreach ($pages as $p) {
    $post = get_post($p->post_id);
    if (!$post) continue;
    $layouts = unserialize($p->meta_value);
    $layouts_str = is_array($layouts) ? implode(', ', $layouts) : 'Not serialized array';
    echo "Page ID: {$p->post_id} | Title: {$post->post_title} | Slug: {$post->post_name} | Layouts: [{$layouts_str}]\n";
}

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$posts = $wpdb->get_results("SELECT ID, post_title, post_name, post_excerpt, post_type, post_parent, post_content FROM {$wpdb->posts} WHERE ID >= 1100 AND post_type = 'acf-field' ORDER BY ID ASC");
echo "Total ACF fields: " . count($posts) . "\n";
foreach ($posts as $p) {
    $content = unserialize($p->post_content);
    $type = is_array($content) && isset($content['type']) ? $content['type'] : 'unknown';
    echo "ID: {$p->ID} | Parent: {$p->post_parent} | Key: {$p->post_excerpt} | Name: {$p->post_name} | Type: {$type}\n";
}


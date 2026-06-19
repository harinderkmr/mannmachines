<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$posts = $wpdb->get_results("SELECT ID, post_title, post_name, post_excerpt, post_content FROM {$wpdb->posts} WHERE ID >= 1100 AND post_type = 'acf-field' ORDER BY ID ASC");
echo "Total ACF fields: " . count($posts) . "\n";
foreach ($posts as $p) {
    $content = unserialize($p->post_content);
    if (is_array($content)) {
        $parent_layout = isset($content['parent_layout']) ? $content['parent_layout'] : 'None';
        echo "ID: {$p->ID} | Key: {$p->post_excerpt} | Name: {$p->post_name} | Type: {$content['type']} | Parent Layout: {$parent_layout}\n";
    } else {
        echo "ID: {$p->ID} | Key: {$p->post_excerpt} | Name: {$p->post_name} | Failed to unserialize!\n";
    }
}

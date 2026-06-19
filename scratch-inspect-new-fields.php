<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$posts = $wpdb->get_results("
    SELECT ID, post_title, post_name, post_excerpt, post_parent 
    FROM {$wpdb->posts} 
    WHERE ID >= 1270 AND post_type = 'acf-field' 
    ORDER BY ID ASC
");

echo "Newly created ACF fields count: " . count($posts) . "\n";
foreach ($posts as $p) {
    echo "ID: {$p->ID} | Parent: {$p->post_parent} | Key: {$p->post_excerpt} | Name: {$p->post_name}\n";
}

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;

echo "--- Searching for service-production ---\n";
$res = $wpdb->get_results("SELECT * FROM {$wpdb->postmeta} WHERE meta_value LIKE '%service-production%' OR meta_key LIKE '%service-production%'");
print_r($res);

echo "\n--- Searching for page_sections values ---\n";
$res2 = $wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = 'page_sections'");
foreach ($res2 as $r) {
    $arr = unserialize($r->meta_value);
    echo "Post ID: {$r->post_id} | Layouts: " . implode(', ', (is_array($arr) ? $arr : [$r->meta_value])) . "\n";
}

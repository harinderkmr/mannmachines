<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$fields = $wpdb->get_results("SELECT ID, post_title, post_name, post_excerpt FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_excerpt LIKE 'field_seal_kits_%'");
echo "Found " . count($fields) . " fields in DB starting with field_seal_kits_:\n";
foreach ($fields as $f) {
    echo "  - ID: {$f->ID} | Title: {$f->post_title} | Name: {$f->post_name} | Key: {$f->post_excerpt}\n";
}

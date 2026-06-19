<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$parent_id = 2561; // from status check output
$fields = $wpdb->get_results($wpdb->prepare("SELECT ID, post_title, post_name, post_excerpt, post_content FROM {$wpdb->posts} WHERE post_parent = %d AND post_type = 'acf-field'", $parent_id));
echo "Found " . count($fields) . " sub-fields for field 2561:\n";
foreach ($fields as $f) {
    $content = unserialize($f->post_content);
    $parent_layout = isset($content['parent_layout']) ? $content['parent_layout'] : 'none';
    echo "  - ID: {$f->ID} | Title: {$f->post_title} | Name: {$f->post_name} | Key: {$f->post_excerpt} | Parent Layout: {$parent_layout}\n";
}

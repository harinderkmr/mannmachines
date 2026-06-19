<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

$page_id = 468;
echo "=== Page 468 Meta Inspection ===\n";
$page_sections = get_post_meta($page_id, 'page_sections', true);
echo "page_sections type: " . gettype($page_sections) . "\n";
echo "page_sections content:\n";
var_dump($page_sections);

// Let's also search for all meta keys starting with page_sections_ for this page
global $wpdb;
$meta = $wpdb->get_results($wpdb->prepare("
    SELECT meta_key, meta_value 
    FROM {$wpdb->postmeta} 
    WHERE post_id = %d AND meta_key LIKE 'page_sections_%'
    ORDER BY meta_key ASC
", $page_id));

echo "\nSubfields count: " . count($meta) . "\n";
foreach ($meta as $m) {
    echo "  Key: {$m->meta_key} | Value: " . substr($m->meta_value, 0, 100) . (strlen($m->meta_value) > 100 ? '...' : '') . "\n";
}

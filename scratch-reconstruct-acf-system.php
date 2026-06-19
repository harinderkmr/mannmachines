<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;

$sections_dir = __DIR__ . '/wp-content/themes/mannmachines/template-parts/sections';
if (!file_exists($sections_dir)) {
    die("Sections directory not found: $sections_dir\n");
}
$files = scandir($sections_dir);

echo "Analyzing theme section files and database postmeta...\n";

$reconstructed_layouts = [];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    $layout_name = pathinfo($file, PATHINFO_FILENAME);
    
    echo "\n=== Analyzing Layout: $layout_name ===\n";
    $filepath = "$sections_dir/$file";
    $content = file_get_contents($filepath);
    
    // Find all get_sub_field calls
    preg_match_all('/get_sub_field\(\s*\'([A-Za-z0-9_-]+)\'\s*\)/', $content, $matches_sub);
    $sub_fields = array_unique($matches_sub[1]);
    
    // Find all have_rows calls (repeaters)
    preg_match_all('/have_rows\(\s*\'([A-Za-z0-9_-]+)\'\s*\)/', $content, $matches_rows);
    $repeaters = array_unique($matches_rows[1]);
    
    echo "PHP sub_fields: " . implode(', ', $sub_fields) . "\n";
    echo "PHP repeaters: " . implode(', ', $repeaters) . "\n";
    
    // Check what metadata keys exist in DB for this layout on the specific pages where it is used
    $layout_keys = [];
    $pages = $wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = 'page_sections'");
    foreach ($pages as $p) {
        $layouts = unserialize($p->meta_value);
        if (is_array($layouts)) {
            foreach ($layouts as $idx => $name) {
                if ($name === $layout_name) {
                    $keys = $wpdb->get_col($wpdb->prepare("
                        SELECT meta_key FROM {$wpdb->postmeta} 
                        WHERE post_id = %d AND meta_key LIKE %s
                    ", $p->post_id, "page_sections_{$idx}_%"));
                    foreach ($keys as $k) {
                        $sub_part = substr($k, strlen("page_sections_{$idx}_"));
                        $layout_keys[$sub_part] = true;
                    }
                }
            }
        }
    }
    
    echo "DB meta keys found for this layout: " . implode(', ', array_keys($layout_keys)) . "\n";
}

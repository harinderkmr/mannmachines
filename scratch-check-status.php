<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;

echo "--- ACF Field Group ---\n";
$group = $wpdb->get_row("SELECT * FROM {$wpdb->posts} WHERE post_name = 'group_page_sections' AND post_type = 'acf-field-group'");
if ($group) {
    echo "ID: {$group->ID} | Title: {$group->post_title} | Slug: {$group->post_name}\n";
    $fields = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->posts} WHERE post_parent = %d AND post_type = 'acf-field'", $group->ID));
    echo "Fields count: " . count($fields) . "\n";
    foreach ($fields as $f) {
        $content = unserialize($f->post_content);
        $type = is_array($content) && isset($content['type']) ? $content['type'] : 'unknown';
        echo "  Field ID: {$f->ID} | Title: {$f->post_title} | Name: {$f->post_name} | Key: {$f->post_excerpt} | Type: {$type}\n";
        
        if ($type === 'flexible_content' && is_array($content) && isset($content['layouts'])) {
            echo "    Layouts count: " . count($content['layouts']) . "\n";
            echo "    Layout names: " . implode(', ', array_keys($content['layouts'])) . "\n";
        }
    }
} else {
    echo "Field group group_page_sections not found.\n";
}

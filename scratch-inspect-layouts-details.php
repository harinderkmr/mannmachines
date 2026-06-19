<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$field = $wpdb->get_row("SELECT * FROM {$wpdb->posts} WHERE post_name = 'field_page_sections' AND post_type = 'acf-field'");
if ($field) {
    $content = unserialize($field->post_content);
    if (isset($content['layouts']['seal-kits'])) {
        $seal_kits = $content['layouts']['seal-kits'];
        echo "Layout keys: " . implode(', ', array_keys($seal_kits)) . "\n";
        var_dump($seal_kits);
    } else {
        echo "Layout 'seal-kits' not found.\n";
    }
} else {
    echo "Field not found.\n";
}

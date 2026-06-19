<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

$field = acf_get_field('field_page_sections');
if (!$field) {
    die("field_page_sections not found.\n");
}
echo "Field key: {$field['key']} | Type: {$field['type']}\n";
if (isset($field['layouts'])) {
    echo "Layouts count: " . count($field['layouts']) . "\n";
    foreach ($field['layouts'] as $lkey => $layout) {
        echo "  Layout Key: $lkey | Name: {$layout['name']} | Subfields count: " . count($layout['sub_fields'] ?? []) . "\n";
    }
} else {
    echo "No layouts found.\n";
}

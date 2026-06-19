<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

if (!function_exists('acf_get_fields')) {
    die("ACF is not active.\n");
}

$group = acf_get_field_group('group_page_sections');
if ($group) {
    echo "Field Group Found: {$group['title']} (Key: {$group['key']})\n";
    $fields = acf_get_fields($group['key']);
    echo "Fields count: " . count($fields) . "\n";
    foreach ($fields as $f) {
        echo "  Field: {$f['label']} ({$f['name']}) | Type: {$f['type']}\n";
        if ($f['type'] === 'flexible_content') {
            echo "    Layouts count: " . count($f['layouts']) . "\n";
            echo "    Layouts: " . implode(', ', array_keys($f['layouts'])) . "\n";
        }
    }
} else {
    echo "Field group group_page_sections not found.\n";
}

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $acf_local_groups;
echo "ACF Local groups in memory count: " . (function_exists('acf_get_local_field_groups') ? count(acf_get_local_field_groups()) : 'N/A') . "\n";
foreach (acf_get_local_field_groups() as $g) {
    echo "Group Name: {$g['key']} | Title: {$g['title']}\n";
    if ($g['key'] === 'group_page_sections') {
        foreach ($g['fields'] as $f) {
            if ($f['name'] === 'page_sections') {
                echo "  page_sections type: {$f['type']}\n";
                echo "  Layouts count: " . count($f['layouts']) . "\n";
                echo "  Layouts: " . implode(', ', array_keys($f['layouts'])) . "\n";
            }
        }
    }
}

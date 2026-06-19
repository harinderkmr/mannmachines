<?php
$captured_groups = [];
function acf_add_local_field_group($group) {
    $GLOBALS['captured_groups'][] = $group;
}

require_once __DIR__ . '/wp-content/themes/mannmachines/inc/acf-fields.php';

echo "Captured groups count: " . count($captured_groups) . "\n";
foreach ($captured_groups as $g) {
    echo "Group key: {$g['key']} | Fields count: " . count($g['fields']) . "\n";
    if ($g['key'] === 'group_page_sections') {
        foreach ($g['fields'] as $f) {
            if ($f['name'] === 'page_sections') {
                echo "  Layouts: " . implode(', ', array_keys($f['layouts'])) . "\n";
            }
        }
    }
}

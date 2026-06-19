<?php
$captured_groups = [];
function acf_add_local_field_group($group) {
    $GLOBALS['captured_groups'][] = $group;
}

require_once __DIR__ . '/wp-content/themes/mannmachines/inc/acf-fields.php';

foreach ($captured_groups as $g) {
    if ($g['key'] === 'group_page_sections') {
        file_put_contents(__DIR__ . '/scratch-baseline-layouts.json', json_encode($g, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        echo "Successfully wrote baseline group definition to scratch-baseline-layouts.json\n";
        exit;
    }
}
echo "Error: group_page_sections not found in programmatic registrations.\n";

<?php
$json_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';
$json = json_decode(file_get_contents($json_path), true);
if (!$json) {
    die("JSON Decode failed: " . json_last_error_msg() . "\n");
}
echo "Group Key: {$json['key']}\n";
echo "Fields count: " . count($json['fields']) . "\n";
foreach ($json['fields'] as $index => $field) {
    echo "  Field Index $index | Key: {$field['key']} | Name: {$field['name']} | Type: {$field['type']}\n";
    if (isset($field['layouts'])) {
        echo "    Layouts keys: " . implode(', ', array_keys($field['layouts'])) . "\n";
    }
}

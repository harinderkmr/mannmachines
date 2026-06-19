<?php
$filepath = __DIR__ . '/reconstructed_layouts_test.json';
$data = json_decode(file_get_contents($filepath), true);

echo "Layouts count: " . count($data['layouts']) . "\n";
foreach ($data['layouts'] as $key => $layout) {
    $sub_fields_count = isset($layout['sub_fields']) ? count($layout['sub_fields']) : 0;
    echo "Layout: {$layout['name']} (Key: $key) | Subfields count: $sub_fields_count\n";
    if ($sub_fields_count > 0) {
        $names = [];
        foreach ($layout['sub_fields'] as $sf) {
            $names[] = $sf['name'] . " (" . $sf['type'] . ")";
        }
        echo "  Subfields: " . implode(', ', $names) . "\n";
    }
}

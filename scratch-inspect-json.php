<?php
$files_to_check = [
    'wp-content/themes/mannmachines/acf-json/group_page_sections.json',
    'group_page_sections_reconstructed.json',
    'group_page_sections_reconstructed_all.json',
    'group_page_sections_reconstructed_old.json'
];
foreach ($files_to_check as $rel_path) {
    $json_path = __DIR__ . '/' . $rel_path;
    if (!file_exists($json_path)) {
        echo "File NOT found: $rel_path\n";
        continue;
    }
    $raw = file_get_contents($json_path);
    $json = json_decode($raw, true);
    echo "\n=== File: $rel_path ===\n";
    if ($json === null) {
        echo "JSON Decode failed: " . json_last_error_msg() . "\n";
        echo "First 150 chars: " . substr($raw, 0, 150) . "\n";
        continue;
    }
    echo "Key: " . (isset($json['key']) ? $json['key'] : 'N/A') . "\n";
    echo "Title: " . (isset($json['title']) ? $json['title'] : 'N/A') . "\n";
    if (isset($json['fields'][0]['layouts'])) {
        $layouts = $json['fields'][0]['layouts'];
        echo "Layouts count: " . count($layouts) . "\n";
        echo "Layouts: " . implode(', ', array_keys($layouts)) . "\n";
    } else {
        echo "No layouts found in the first field.\n";
    }
}


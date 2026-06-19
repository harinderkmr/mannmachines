<?php
$json_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';
$json = json_decode(file_get_contents($json_path), true);
$layouts = $json['fields'][0]['layouts'];

$layouts_to_check = ['service-cards', 'service-intro', 'service-double-list', 'machine-spec-dashboard', 'service-split-image-list', 'service-highlight-box'];

foreach ($layouts_to_check as $lname) {
    if (isset($layouts[$lname])) {
        echo "=== Layout: $lname ===\n";
        $sub_fields = $layouts[$lname]['sub_fields'];
        foreach ($sub_fields as $sf) {
            echo "  Field Key: {$sf['key']} | Name: {$sf['name']} | Type: {$sf['type']}\n";
            if ($sf['name'] === 'style_mode') {
                echo "    Choices: " . json_encode($sf['choices']) . "\n";
            }
        }
    } else {
        echo "Layout $lname not found.\n";
    }
}

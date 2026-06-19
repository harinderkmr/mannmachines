<?php
$files = [
    'group_page_sections_reconstructed.json',
    'group_page_sections_reconstructed_all.json',
    'group_page_sections_reconstructed_old.json'
];

foreach ($files as $f) {
    $filepath = __DIR__ . '/' . $f;
    if (!file_exists($filepath)) {
        echo "File NOT found: $f\n";
        continue;
    }
    
    $content = file_get_contents($filepath);
    echo "\n=== File: $f (Size: " . strlen($content) . " bytes) ===\n";
    
    // Find first '{' and last '}'
    $first_brace = strpos($content, '{');
    $last_brace = strrpos($content, '}');
    
    if ($first_brace === false || $last_brace === false || $last_brace < $first_brace) {
        echo "Could not find matching braces.\n";
        continue;
    }
    
    $json_str = substr($content, $first_brace, $last_brace - $first_brace + 1);
    echo "Extracted JSON string length: " . strlen($json_str) . " bytes.\n";
    
    $json = json_decode($json_str, true);
    if ($json) {
        echo "Successfully decoded JSON!\n";
        echo "Key: " . ($json['key'] ?? 'N/A') . "\n";
        echo "Title: " . ($json['title'] ?? 'N/A') . "\n";
        if (isset($json['fields'][0]['layouts'])) {
            $layouts = $json['fields'][0]['layouts'];
            echo "Layouts count: " . count($layouts) . "\n";
            echo "Layouts list: " . implode(', ', array_keys($layouts)) . "\n";
            
            // Check subfields counts for some layouts
            $check_layouts = ['inner-hero', 'about-content', 'service-cards', 'machine-spec-dashboard'];
            foreach ($check_layouts as $cl) {
                if (isset($layouts[$cl])) {
                    echo "  Layout '$cl' subfields count: " . count($layouts[$cl]['sub_fields'] ?? []) . "\n";
                }
            }
            
            // Save valid recovered JSON to a separate file
            $recovered_path = __DIR__ . "/recovered_valid_$f";
            file_put_contents($recovered_path, $json_str);
            echo "Saved recovered clean JSON to $recovered_path\n";
        }
    } else {
        echo "Failed to decode extracted JSON: " . json_last_error_msg() . "\n";
        // Print first and last 200 chars of extracted string
        echo "Start of extracted:\n" . substr($json_str, 0, 200) . "\n";
        echo "End of extracted:\n" . substr($json_str, -200) . "\n";
    }
}

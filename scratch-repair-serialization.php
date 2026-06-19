<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;
$post = $wpdb->get_row("SELECT * FROM {$wpdb->posts} WHERE ID = 1099");
if (!$post) {
    die("Post 1099 not found.\n");
}

$raw = $post->post_content;
echo "Original raw length: " . strlen($raw) . "\n";

// Replace &amp; with & to restore correct serialization length
$repaired = str_replace('&amp;', '&', $raw);
echo "Repaired raw length: " . strlen($repaired) . "\n";

$unserialized = @unserialize($repaired);
if ($unserialized !== false) {
    echo "SUCCESS! Unserialized successfully!\n";
    echo "Keys: " . implode(', ', array_keys($unserialized)) . "\n";
    echo "Layouts count: " . count($unserialized['layouts']) . "\n";
    echo "Layouts: " . implode(', ', array_keys($unserialized['layouts'])) . "\n";
    
    // Save to a json file to inspect
    file_put_contents(__DIR__ . '/reconstructed_layouts_test.json', json_encode($unserialized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "Saved to reconstructed_layouts_test.json\n";
} else {
    echo "Failed to unserialize even after basic repair.\n";
    
    // Let's write a generic serialized string repair function
    // This adjusts s:XX:"..." length headers automatically based on the actual string length inside quotes.
    $repaired_generic = preg_replace_callback(
        '/s:(\d+):"([\s\S]*?)";/',
        function($matches) {
            $len = strlen($matches[2]);
            return 's:' . $len . ':"' . $matches[2] . '";';
        },
        $raw
    );
    
    $unserialized_generic = @unserialize($repaired_generic);
    if ($unserialized_generic !== false) {
        echo "SUCCESS via generic regex repair!\n";
        echo "Layouts count: " . count($unserialized_generic['layouts']) . "\n";
        file_put_contents(__DIR__ . '/reconstructed_layouts_test.json', json_encode($unserialized_generic, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        echo "Saved to reconstructed_layouts_test.json\n";
    } else {
        echo "Generic repair also failed.\n";
    }
}

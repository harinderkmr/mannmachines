<?php
$filepath = __DIR__ . '/group_page_sections_reconstructed.json';
if (!file_exists($filepath)) {
    die("File not found: $filepath\n");
}
$content = file_get_contents($filepath);
echo "File size: " . strlen($content) . " bytes\n";
echo "First 200 chars:\n" . substr($content, 0, 200) . "\n";
echo "Last 500 chars:\n" . substr($content, -500) . "\n";

<?php
$filepath = __DIR__ . '/group_page_sections_reconstructed.json';
$lines = file($filepath);
echo "Total lines: " . count($lines) . "\n";
for ($i = 750; $i <= 820; $i++) {
    if (isset($lines[$i])) {
        echo ($i + 1) . ": " . $lines[$i];
    }
}

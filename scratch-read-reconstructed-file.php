<?php
$filepath = __DIR__ . '/scratch-reconstruct-acf-final.php';
$lines = file($filepath);
echo "Total lines read: " . count($lines) . "\n";
for ($i = 0; $i < min(150, count($lines)); $i++) {
    echo ($i + 1) . ": " . $lines[$i];
}

<?php
$filepath = __DIR__ . '/scratch-reconstruct-acf-final.php';
$raw = file_get_contents($filepath);

$decoded = json_decode($raw);
if ($decoded !== null) {
    file_put_contents($filepath, $decoded);
    echo "Decoded and cleaned scratch-reconstruct-acf-final.php!\n";
} else {
    echo "Failed to decode as JSON. Raw length: " . strlen($raw) . "\n";
    // If it starts with quote and ends with quote, strip them
    if (substr($raw, 0, 1) === '"' && substr($raw, -1) === '"') {
        $stripped = substr($raw, 1, -1);
        $cleaned = stripcslashes($stripped);
        file_put_contents($filepath, $cleaned);
        echo "Stripped quotes and slashes manually!\n";
    }
}

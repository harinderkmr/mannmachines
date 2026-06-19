<?php
$filepath = __DIR__ . '/group_page_sections_reconstructed.json';
$content = file_get_contents($filepath);
$json = json_decode($content, true);

if ($json === null) {
    $error = json_last_error();
    $msg = json_last_error_msg();
    echo "JSON Error: $msg ($error)\n";
    
    // Try to find the position
    // Since PHP 7.3 we don't get the error position directly, but we can do a binary search or parse with standard regex
    // Let's do a simple check. Let's see if we can find any control characters, non-utf8 characters, or duplicate keys.
    if (!mb_check_encoding($content, 'UTF-8')) {
        echo "The file is not valid UTF-8!\n";
    } else {
        echo "The file is valid UTF-8.\n";
    }
    
    // Let's find the approximate character index of syntax error by trying to decode substrings
    $len = strlen($content);
    $low = 0;
    $high = $len;
    $last_valid = 0;
    
    // Let's do a linear scan from the beginning to see where it becomes invalid JSON
    // We can do this by using a helper function that trims the string and appends matching brackets
    // But since that's complex, let's look for known problematic characters or try to decode chunks
    // Let's write a loop that tries to decode prefix characters
    for ($i = 100; $i < $len; $i += 100) {
        $sub = substr($content, 0, $i);
        // Add closing braces to check validity of prefix
        // A simple estimate is just printing where it breaks
    }
} else {
    echo "No syntax error! Decoded successfully!\n";
}

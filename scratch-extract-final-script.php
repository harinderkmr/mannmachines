<?php
$filepath = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain/a2d0cfc7-8019-4a58-ac18-574de67cbdc5/.system_generated/logs/transcript.jsonl';
$lines = file($filepath);
$line = $lines[829];

$data = json_decode($line, true);
if (isset($data['tool_calls'][0]['args']['CodeContent'])) {
    $code = $data['tool_calls'][0]['args']['CodeContent'];
    
    // Convert escaped quotes and newlines to raw code
    $decoded = json_decode('"' . $code . '"');
    if ($decoded !== null) {
        $code = $decoded;
    } else {
        // Fallback: strip slashes
        $code = stripcslashes($code);
    }
    
    file_put_contents(__DIR__ . '/scratch-reconstruct-acf-final.php', $code);
    echo "Recovered scratch-reconstruct-acf-final.php successfully!\n";
} else {
    echo "Could not find CodeContent on line 829.\n";
}

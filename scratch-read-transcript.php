<?php
$filepath = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain/a2d0cfc7-8019-4a58-ac18-574de67cbdc5/.system_generated/logs/transcript.jsonl';
if (!file_exists($filepath)) {
    die("File not found: $filepath\n");
}
$lines = file($filepath);
echo "Total lines: " . count($lines) . "\n";
for ($i = 0; $i < min(10, count($lines)); $i++) {
    echo "Line $i: " . substr($lines[$i], 0, 300) . "...\n";
}

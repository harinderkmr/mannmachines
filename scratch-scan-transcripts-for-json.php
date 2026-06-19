<?php
$brain_dir = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain';
$folders = scandir($brain_dir);

echo "Scanning all brain transcripts for machine-spec-dashboard...\n";

foreach ($folders as $f) {
    if ($f === '.' || $f === '..') continue;
    $log_file = "$brain_dir/$f/.system_generated/logs/transcript.jsonl";
    if (file_exists($log_file)) {
        $lines = file($log_file);
        foreach ($lines as $idx => $line) {
            if (strpos($line, 'machine-spec-dashboard') !== false) {
                echo "  Folder: $f | Line: $idx | Length: " . strlen($line) . " bytes\n";
                echo "    Snippet: " . substr($line, 0, 150) . "...\n";
            }
        }
    }
}
echo "Scan complete.\n";

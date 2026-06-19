<?php
$brain_dir = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain';
$folders = scandir($brain_dir);

echo "Scanning all brain folders...\n";

foreach ($folders as $f) {
    if ($f === '.' || $f === '..') continue;
    $log_file = "$brain_dir/$f/.system_generated/logs/transcript.jsonl";
    if (file_exists($log_file)) {
        echo "Scanning log file: $log_file\n";
        $lines = file($log_file);
        foreach ($lines as $idx => $line) {
            if (strpos($line, 'group_page_sections.json') !== false && (strpos($line, 'write_to_file') !== false || strpos($line, 'replace_file_content') !== false)) {
                $data = json_decode($line, true);
                if (!$data) continue;
                if (isset($data['tool_calls'])) {
                    foreach ($data['tool_calls'] as $tc) {
                        if (isset($tc['args']['TargetFile']) && strpos(str_replace('\\', '/', $tc['args']['TargetFile']), 'group_page_sections.json') !== false) {
                            $content = $tc['args']['CodeContent'] ?? $tc['args']['ReplacementContent'] ?? '';
                            $len = strlen($content);
                            if ($len > 3000) {
                                echo "  [SUCCESS] Found write in folder $f at Line $idx (Length: $len bytes)\n";
                                $out_path = __DIR__ . "/recovered_json_{$f}_line_{$idx}.json";
                                file_put_contents($out_path, $content);
                                echo "    Saved to $out_path\n";
                            }
                        }
                    }
                }
            }
        }
    }
}
echo "Scan complete.\n";

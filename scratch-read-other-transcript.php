<?php
$filepath = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain/cae1972e-6efe-415f-9079-596d5db9c489/.system_generated/logs/transcript.jsonl';
if (!file_exists($filepath)) {
    die("File not found: $filepath\n");
}

$lines = file($filepath);
echo "Total lines in older transcript: " . count($lines) . "\n";

foreach ($lines as $idx => $line) {
    if (strpos($line, 'group_page_sections.json') !== false && (strpos($line, 'write_to_file') !== false || strpos($line, 'replace_file_content') !== false)) {
        echo "Found write action at Line $idx (Length: " . strlen($line) . " bytes)\n";
        
        $data = json_decode($line, true);
        if (!$data) continue;
        
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $tc) {
                if (isset($tc['args']['TargetFile']) && strpos(str_replace('\\', '/', $tc['args']['TargetFile']), 'group_page_sections.json') !== false) {
                    $content = $tc['args']['CodeContent'] ?? $tc['args']['ReplacementContent'] ?? '';
                    if (!empty($content) && strlen($content) > 5000) {
                        echo "  Found substantial content! Length: " . strlen($content) . " bytes.\n";
                        $recovery_path = __DIR__ . "/recovered_older_group_page_sections_line_$idx.json";
                        file_put_contents($recovery_path, $content);
                        echo "  Saved recovered JSON to $recovery_path\n";
                    }
                }
            }
        }
    }
}

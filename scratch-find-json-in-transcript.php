<?php
$filepath = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain/a2d0cfc7-8019-4a58-ac18-574de67cbdc5/.system_generated/logs/transcript.jsonl';
if (!file_exists($filepath)) {
    die("File not found: $filepath\n");
}

$lines = file($filepath);
echo "Total lines in transcript: " . count($lines) . "\n";

foreach ($lines as $idx => $line) {
    // Check if the line mentions group_page_sections.json and write_to_file / replace_file_content
    if (strpos($line, 'group_page_sections.json') !== false && (strpos($line, 'write_to_file') !== false || strpos($line, 'WRITE_TO_FILE') !== false)) {
        echo "Found write action at Line $idx (Length: " . strlen($line) . " bytes)\n";
        
        // Decode the JSON line
        $data = json_decode($line, true);
        if (!$data) {
            echo "  Failed to decode JSON on line $idx\n";
            continue;
        }
        
        // Check tool_calls
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $tc) {
                echo "  Tool: " . $tc['name'] . "\n";
                if (isset($tc['args'])) {
                    foreach ($tc['args'] as $k => $v) {
                        $val_str = is_array($v) ? json_encode($v) : (string)$v;
                        echo "    Arg $k: " . substr($val_str, 0, 100) . "\n";
                    }
                    if (isset($tc['args']['TargetFile']) && strpos(str_replace('\\', '/', $tc['args']['TargetFile']), 'group_page_sections.json') !== false) {
                        $content = $tc['args']['CodeContent'] ?? '';
                        if (!empty($content)) {
                            echo "  Found CodeContent! Length: " . strlen($content) . " bytes.\n";
                            $recovery_path = __DIR__ . "/recovered_group_page_sections_line_$idx.json";
                            file_put_contents($recovery_path, $content);
                            echo "  Saved recovered JSON to $recovery_path\n";
                        }
                    }
                }
            }
        }
    }
}

<?php
$dir = 'C:/Users/Cybertron/.gemini/antigravity-ide/brain';
$folders = scandir($dir);
foreach ($folders as $f) {
    if ($f === '.' || $f === '..') continue;
    if (is_dir("$dir/$f")) {
        echo "Folder: $f\n";
    }
}

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

$post = get_post(1099);
if ($post) {
    echo "Raw post_content:\n";
    var_dump($post->post_content);
    
    echo "\nUnserialized content:\n";
    $unserialized = unserialize($post->post_content);
    var_dump($unserialized);
} else {
    echo "Post 1099 not found.\n";
}

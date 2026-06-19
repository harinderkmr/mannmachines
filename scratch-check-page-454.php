<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

$p = get_post(454);
if ($p) {
    echo "Post 454 Title: {$p->post_title} | Slug: {$p->post_name} | Status: {$p->post_status} | Type: {$p->post_type}\n";
} else {
    echo "Post 454 not found.\n";
}

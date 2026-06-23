<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

// Log in as admin to bypass KSES and capability checks
$admin_users = get_users(array('role' => 'administrator', 'number' => 1));
if (!empty($admin_users)) {
    wp_set_current_user($admin_users[0]->ID);
    echo "Logged in programmatically as admin: " . $admin_users[0]->user_login . "\n";
} else {
    echo "Warning: No administrator user found.\n";
}

// Disable KSES filtering which corrupts serialized arrays
kses_remove_filters();
remove_filter('content_save_pre', 'wp_filter_post_kses');
remove_filter('content_filtered_save_pre', 'wp_filter_post_kses');

if (!function_exists('acf_import_field_group')) {
    die("ACF is not active or function acf_import_field_group does not exist.\n");
}

$theme_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';

if (!file_exists($theme_path)) {
    die("Theme layouts file not found: $theme_path\n");
}

$json_content = file_get_contents($theme_path);
$group_data = json_decode($json_content, true);

if (!$group_data) {
    die("Invalid JSON content in theme group_page_sections.json.\n");
}

global $wpdb;

// Recursive delete helper for ACF fields to avoid duplicates/orphans
function recursively_delete_acf_fields($parent_id) {
    global $wpdb;
    $fields = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_name 
        FROM {$wpdb->posts} 
        WHERE post_parent = %d AND post_type = 'acf-field'
    ", $parent_id));
    
    foreach ($fields as $f) {
        recursively_delete_acf_fields($f->ID);
        wp_delete_post($f->ID, true);
        echo "  Deleted DB Field ID: {$f->ID} | Key: {$f->post_name}\n";
    }
}

// Find existing field group post
$group_post = $wpdb->get_row("
    SELECT ID 
    FROM {$wpdb->posts} 
    WHERE post_name = 'group_page_sections' AND post_type = 'acf-field-group'
");

if ($group_post) {
    $group_id = $group_post->ID;
    echo "Found existing field group in DB (ID: $group_id). Cleaning up database fields...\n";
    recursively_delete_acf_fields($group_id);
    wp_delete_post($group_id, true);
    echo "Deleted field group post ID: $group_id\n";
} else {
    echo "No existing field group found in DB to delete.\n";
}

// Perform ACF import
echo "Importing field group cleanly from local JSON...\n";
$imported_group = acf_import_field_group($group_data);
if ($imported_group) {
    echo "SUCCESS! Imported field group cleanly! New DB ID: " . $imported_group['ID'] . "\n";
} else {
    echo "Error: Failed to import field group.\n";
}
?>

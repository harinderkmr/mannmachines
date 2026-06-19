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

$reconstructed_path = __DIR__ . '/scratch-fully-reconstructed-all.json';
$theme_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';

if (!file_exists($reconstructed_path)) {
    die("Fully reconstructed JSON not found: $reconstructed_path\n");
}

// 1. Copy reconstructed JSON to the theme path
$json_content = file_get_contents($reconstructed_path);
file_put_contents($theme_path, $json_content);
echo "Copied fully reconstructed JSON to theme path: $theme_path\n";

// 2. Load the JSON data
$group_data = json_decode($json_content, true);
if (!$group_data) {
    die("Invalid JSON content.\n");
}

// 3. Database cleanup: Recursively delete existing field group and all its child fields
global $wpdb;

// Recursive delete helper for ACF fields
function recursively_delete_acf_fields($parent_id) {
    global $wpdb;
    // Find all children fields
    $fields = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_title, post_name 
        FROM {$wpdb->posts} 
        WHERE post_parent = %d AND post_type = 'acf-field'
    ", $parent_id));
    
    foreach ($fields as $f) {
        // Delete child fields of this field (recursive for repeater fields)
        recursively_delete_acf_fields($f->ID);
        
        // Delete the field itself
        wp_delete_post($f->ID, true);
        echo "  Deleted child field ID: {$f->ID} | Name: {$f->post_name}\n";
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
    echo "Found existing field group in DB (ID: $group_id). Starting recursive deletion of its fields...\n";
    
    // Start recursive deletion from the field group ID
    recursively_delete_acf_fields($group_id);
    
    // Finally delete the group post itself
    wp_delete_post($group_id, true);
    echo "Deleted field group post ID: $group_id\n";
} else {
    echo "No existing field group found in DB to delete.\n";
}

// 4. Import the reconstructed group cleanly
echo "Importing fully reconstructed field group programmatically...\n";
$imported_group = acf_import_field_group($group_data);
if ($imported_group) {
    echo "SUCCESS! Imported field group cleanly! New ID: " . $imported_group['ID'] . "\n";
} else {
    echo "Error: Failed to import field group.\n";
}

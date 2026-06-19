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

$baseline_path = __DIR__ . '/scratch-baseline-layouts.json';
$theme_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';

if (!file_exists($baseline_path)) {
    die("Baseline layouts file not found: $baseline_path\n");
}
if (!file_exists($theme_path)) {
    die("Theme layouts file not found: $theme_path\n");
}

$baseline = json_decode(file_get_contents($baseline_path), true);
$theme = json_decode(file_get_contents($theme_path), true);

if (!$baseline || !isset($baseline['fields'][0]['layouts'])) {
    die("Invalid baseline layouts JSON.\n");
}
if (!$theme || !isset($theme['fields'][0]['layouts'])) {
    die("Invalid theme layouts JSON.\n");
}

$baseline_layouts = $baseline['fields'][0]['layouts'];
$theme_layouts = $theme['fields'][0]['layouts'];

echo "Baseline layouts count: " . count($baseline_layouts) . " (" . implode(', ', array_keys($baseline_layouts)) . ")\n";
echo "Theme layouts count: " . count($theme_layouts) . " (" . implode(', ', array_keys($theme_layouts)) . ")\n";

// Merge layouts
$merged_layouts = array_merge($baseline_layouts, $theme_layouts);
echo "Merged layouts count: " . count($merged_layouts) . " (" . implode(', ', array_keys($merged_layouts)) . ")\n";

// Put merged layouts back into theme structure
$theme['fields'][0]['layouts'] = $merged_layouts;

// Save merged JSON to theme acf-json path
$json_content = json_encode($theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
file_put_contents($theme_path, $json_content);
echo "Wrote merged JSON to $theme_path\n";

// DB cleanup and fresh import
global $wpdb;
$group_post = $wpdb->get_row("SELECT ID FROM {$wpdb->posts} WHERE post_name = 'group_page_sections' AND post_type = 'acf-field-group'");
if ($group_post) {
    $group_id = $group_post->ID;
    echo "Found existing field group in DB (ID: $group_id). Deleting it and its fields to prevent duplicates...\n";
    
    // Find child fields
    $fields = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_parent = %d AND post_type = 'acf-field'", $group_id));
    foreach ($fields as $field_id) {
        wp_delete_post($field_id, true);
        echo "  Deleted field post ID: $field_id\n";
    }
    
    // Delete the group itself
    wp_delete_post($group_id, true);
    echo "  Deleted field group post ID: $group_id\n";
} else {
    echo "No existing field group found in DB to delete.\n";
}

// Perform ACF import
echo "Importing merged field group programmatically...\n";
$imported_group = acf_import_field_group($theme);
if ($imported_group) {
    echo "Successfully imported field group! ID: " . $imported_group['ID'] . "\n";
} else {
    echo "Failed to import field group.\n";
}

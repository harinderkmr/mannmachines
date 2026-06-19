<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

if (!function_exists('acf_get_field')) {
    die("ACF is not active.\n");
}

$page_id = 468;
$page_sections = get_post_meta($page_id, 'page_sections', true);

if (!is_array($page_sections) || empty($page_sections) || !isset($page_sections[0]['acf_fc_layout'])) {
    die("Page 468 does not contain nested layouts array or is already migrated.\n");
}

echo "Found nested layouts array with " . count($page_sections) . " sections. Starting migration...\n";

// 1. Build the key map from ACF configurations
$main_field = acf_get_field('field_page_sections');
if (!$main_field || !isset($main_field['layouts'])) {
    die("Error: field_page_sections not found or missing layouts.\n");
}

$key_map = [];
foreach ($main_field['layouts'] as $lkey => $layout) {
    $lname = $layout['name'];
    foreach ($layout['sub_fields'] as $sf) {
        $key_map[$lname][$sf['name']] = $sf['key'];
        if ($sf['type'] === 'repeater' && isset($sf['sub_fields'])) {
            foreach ($sf['sub_fields'] as $sub_sf) {
                $key_map[$lname][$sf['name'] . '_sub_' . $sub_sf['name']] = $sub_sf['key'];
            }
        }
    }
}

echo "Key Map Keys:\n";
print_r(array_keys($key_map));
echo "\nservice-hero key map:\n";
print_r($key_map['service-hero'] ?? 'not found');
exit;


// 2. Helper to get attachment ID by URL
function get_attachment_id_by_url($url) {
    global $wpdb;
    if (empty($url)) return '';
    $id = attachment_url_to_postid($url);
    if (!$id) {
        $path = parse_url($url, PHP_URL_PATH);
        $filename = basename($path);
        if ($filename) {
            $id = $wpdb->get_var($wpdb->prepare("
                SELECT ID FROM {$wpdb->posts} 
                WHERE guid LIKE %s AND post_type = 'attachment' 
                LIMIT 1
            ", "%$filename"));
        }
    }
    return $id ? (int)$id : $url;
}

// 3. Write metadata helper
function write_meta_field($post_id, $meta_key, $val, $field_key) {
    update_post_meta($post_id, $meta_key, $val);
    update_post_meta($post_id, '_' . $meta_key, $field_key);
    echo "  Wrote key: $meta_key | Field Key: $field_key | Value: " . (is_array($val) ? json_encode($val) : substr((string)$val, 0, 80)) . "\n";
}

$layout_names = [];

// Clean up any existing page_sections_% metadata keys to start fresh
global $wpdb;
$wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE 'page_sections_%'", $page_id));
echo "Cleared existing page_sections_% postmeta fields.\n";

// 4. Iterate and migrate
foreach ($page_sections as $idx => $layout) {
    $lname = $layout['acf_fc_layout'];
    $layout_names[$idx] = $lname;
    
    echo "\nProcessing Section $idx: $lname\n";
    
    foreach ($layout as $key => $val) {
        if ($key === 'acf_fc_layout') continue;
        
        // Find field key
        if (!isset($key_map[$lname][$key])) {
            echo "  Warning: No field key mapping found for layout '$lname' field '$key'\n";
            continue;
        }
        $field_key = $key_map[$lname][$key];
        
        // Handle repeaters
        if (is_array($val) && !isset($val['url'])) { // Not a return_format array (like link/image)
            $count = count($val);
            write_meta_field($page_id, "page_sections_{$idx}_{$key}", $count, $field_key);
            
            foreach ($val as $row_idx => $row) {
                foreach ($row as $sub_key => $sub_val) {
                    $sub_map_key = $key . '_sub_' . $sub_key;
                    if (!isset($key_map[$lname][$sub_map_key])) {
                        echo "    Warning: No subfield key mapping found for '$lname' -> '$sub_map_key'\n";
                        continue;
                    }
                    $sub_field_key = $key_map[$lname][$sub_map_key];
                    
                    // If sub_val is image or link url, resolve if needed (e.g. attachment IDs)
                    if ($sub_key === 'image' || $sub_key === 'img') {
                        $sub_val = get_attachment_id_by_url($sub_val);
                    }
                    
                    write_meta_field($page_id, "page_sections_{$idx}_{$key}_{$row_idx}_{$sub_key}", $sub_val, $sub_field_key);
                }
            }
        } else {
            // Simple value or image/link URL
            if ($key === 'image' || $key === 'img' || $key === 'bg_image' || $key === 'sec1_image_1' || $key === 'sec1_image_2') {
                $val = get_attachment_id_by_url($val);
            }
            write_meta_field($page_id, "page_sections_{$idx}_{$key}", $val, $field_key);
        }
    }
}

// 5. Update main page_sections field to store array of layout name strings
update_post_meta($page_id, 'page_sections', $layout_names);
update_post_meta($page_id, '_page_sections', 'field_page_sections');
echo "\nSuccessfully updated page_sections to: " . json_encode($layout_names) . "\n";
echo "Migration complete!\n";

<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;

// 1. Get parent field dynamically and repair/unserialize it
$parent_post = $wpdb->get_row("
    SELECT * FROM {$wpdb->posts} 
    WHERE (post_name = 'field_page_sections' OR post_excerpt = 'field_page_sections') 
      AND post_type = 'acf-field'
");
if (!$parent_post) {
    die("Error: Parent post field_page_sections not found.\n");
}
$parent_id = $parent_post->ID;
$raw_parent = $parent_post->post_content;
$repaired_parent = str_replace('&amp;', '&', $raw_parent);
$parent_field = unserialize($repaired_parent);
if (!$parent_field) {
    die("Error: Failed to unserialize parent field.\n");
}

$parent_field['key'] = $parent_post->post_excerpt ?: $parent_post->post_name;
$parent_field['label'] = $parent_post->post_title;
$parent_field['name'] = $parent_post->post_name;

// Initialize subfields array for each layout
foreach ($parent_field['layouts'] as $lname => &$layout) {
    $layout['sub_fields'] = [];
}
unset($layout);

// Recursive function to get children of a field (for repeaters etc.)
function get_child_fields_from_db($parent_id) {
    global $wpdb;
    $posts = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_title, post_excerpt, post_name, post_content 
        FROM {$wpdb->posts} 
        WHERE post_parent = %d AND post_type = 'acf-field' 
        ORDER BY menu_order ASC
    ", $parent_id));
    
    $fields = [];
    foreach ($posts as $p) {
        $content = unserialize($p->post_content);
        if (!$content) continue;
        
        $content['ID'] = $p->ID;
        $content['key'] = $p->post_name;
        $content['label'] = $p->post_title;
        $content['name'] = $p->post_excerpt;
        
        if ($content['type'] === 'repeater' || $content['type'] === 'group') {
            $content['sub_fields'] = get_child_fields_from_db($p->ID);
        }
        $fields[] = $content;
    }
    return $fields;
}

// 2. Query all direct children of parent_id (the subfields of the layouts)
$child_posts = $wpdb->get_results($wpdb->prepare("
    SELECT ID, post_title, post_excerpt, post_name, post_content 
    FROM {$wpdb->posts} 
    WHERE post_parent = %d AND post_type = 'acf-field' 
    ORDER BY menu_order ASC
", $parent_id));

echo "Found " . count($child_posts) . " direct child fields in DB.\n";

$reconstructed_layouts_subfields = [];

foreach ($child_posts as $p) {
    $content = unserialize($p->post_content);
    if (!$content) continue;
    
    $content['ID'] = $p->ID;
    $content['key'] = $p->post_name;
    $content['label'] = $p->post_title;
    $content['name'] = $p->post_excerpt;
    
    // Get nested subfields recursively (e.g. if this field is a repeater)
    if ($content['type'] === 'repeater' || $content['type'] === 'group') {
        $content['sub_fields'] = get_child_fields_from_db($p->ID);
    }
    
    $parent_layout = isset($content['parent_layout']) ? $content['parent_layout'] : '';
    if ($parent_layout) {
        $reconstructed_layouts_subfields[$parent_layout][] = $content;
    } else {
        echo "Warning: Field {$content['key']} has no parent_layout.\n";
    }
}

// Nest subfields into their layouts in parent_field
foreach ($parent_field['layouts'] as $lname => &$layout) {
    $lkey = $layout['key'];
    if (isset($reconstructed_layouts_subfields[$lkey])) {
        $layout['sub_fields'] = $reconstructed_layouts_subfields[$lkey];
    }
}
unset($layout);

// Clean up temp ID and key mappings inside fields before writing to JSON (matching ACF's standard format)
function clean_field_keys(&$field) {
    unset($field['ID']);
    if (isset($field['sub_fields'])) {
        foreach ($field['sub_fields'] as &$sub) {
            clean_field_keys($sub);
        }
        unset($sub);
    }
}

// Clean fields in parent_field layouts
foreach ($parent_field['layouts'] as $lname => &$layout) {
    if (isset($layout['sub_fields'])) {
        foreach ($layout['sub_fields'] as &$sub) {
            clean_field_keys($sub);
        }
        unset($sub);
    }
}
unset($layout);

// 3. Load baseline layouts from JSON
$baseline_path = __DIR__ . '/scratch-baseline-layouts.json';
if (!file_exists($baseline_path)) {
    die("Baseline JSON not found.\n");
}
$baseline_data = json_decode(file_get_contents($baseline_path), true);
$baseline_layouts = $baseline_data['fields'][0]['layouts'];

// 4. Merge baseline layouts and database reconstructed layouts
// The database has the 17 layouts. Let's filter out baseline layouts from the DB parent_field if they don't have subfields.
// Since the baseline layouts in the DB parent_field currently have 0 subfields, we overwrite them with the baseline JSON layouts.
$final_layouts = [];
foreach ($parent_field['layouts'] as $lname => $layout) {
    if (isset($baseline_layouts[$lname]) || isset($baseline_layouts['layout_' . $lname])) {
        // Use the baseline layout from JSON which is fully populated
        $final_layouts[$lname] = isset($baseline_layouts[$lname]) ? $baseline_layouts[$lname] : $baseline_layouts['layout_' . $lname];
    } else {
        // Use the reconstructed layout from the DB
        $final_layouts[$lname] = $layout;
    }
}

// Update the parent field layouts
$parent_field['layouts'] = $final_layouts;

// Reconstruct the full field group array
$field_group = [
    'key' => 'group_page_sections',
    'title' => 'Page Sections',
    'fields' => [
        $parent_field
    ],
    'location' => [
        [
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'page'
            ]
        ]
    ],
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => '',
    'active' => true,
    'description' => '',
    'show_in_rest' => 0,
    'display_title' => '',
];

echo "Total layouts merged: " . count($field_group['fields'][0]['layouts']) . "\n";
foreach ($field_group['fields'][0]['layouts'] as $lname => $layout) {
    echo "  - Layout: $lname | Subfields count: " . count($layout['sub_fields']) . "\n";
}

file_put_contents(__DIR__ . '/scratch-fully-reconstructed-all.json', json_encode($field_group, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "Saved fully reconstructed layout to scratch-fully-reconstructed-all.json\n";

"<?php
define('WP_ADMIN', true);
require_once __DIR__ . '/wp-load.php';

global $wpdb;

echo "Starting ACF Reconstruct System...\n";

// 1. Get baseline layouts programmatically registered in acf-fields.php
// We disable local JSON temporary so we don't read the truncated file from disk
acf_update_setting('local', false);

$field_group = acf_get_local_field_group('group_page_sections');
if (!$field_group) {
    // If it can't be fetched programmatically (e.g. if the file wasn't loaded), let's define it manually
    echo "Warning: Programmatic field group group_page_sections not found. Building baseline layouts from scratch...\n";
    // We will build the basic group structure
    $field_group = array(
        'key' => 'group_page_sections',
        'title' => 'Page Sections',
        'fields' => array(
            array(
                'key' => 'field_page_sections',
                'label' => 'Page Sections',
                'name' => 'page_sections',
                'type' => 'flexible_content',
                'layouts' => array()
            )
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'page',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    );
} else {
    echo "Loaded baseline programmatic field group.\n";
}

// Find the page_sections flexible content field index
$flex_index = -1;
foreach ($field_group['fields'] as $index => $field) {
    if ($field['name'] === 'page_sections') {
        $flex_index = $index;
        break;
    }
}

if ($flex_index === -1) {
    // If it's not found or registered as text d
<truncated 36271 bytes>
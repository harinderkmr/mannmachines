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

// 1. Load baseline layouts from scratch-baseline-layouts.json
$baseline_path = __DIR__ . '/scratch-baseline-layouts.json';
if (!file_exists($baseline_path)) {
    die("Baseline JSON not found.\n");
}
$baseline_data = json_decode(file_get_contents($baseline_path), true);
$baseline_layouts = $baseline_data['fields'][0]['layouts'];

// 2. Define the 17 theme layouts and their subfields programmatically
$theme_layouts = [
    'inner-hero' => [
        'key' => 'layout_inner-hero',
        'name' => 'inner-hero',
        'label' => 'Inner Page Hero',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_inner_hero_bg_image', 'label' => 'Background Image', 'name' => 'bg_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_inner_hero_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_inner_hero_description', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
        ]
    ],
    'about-content' => [
        'key' => 'layout_about-content',
        'name' => 'about-content',
        'label' => 'About Us Content',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_about_content_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_about_content_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            ['key' => 'field_about_content_content', 'label' => 'Content', 'name' => 'content', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic'],
            ['key' => 'field_about_content_stat_1_number', 'label' => 'Stat 1 Number', 'name' => 'stat_1_number', 'type' => 'text'],
            ['key' => 'field_about_content_stat_1_label', 'label' => 'Stat 1 Label', 'name' => 'stat_1_label', 'type' => 'text'],
            ['key' => 'field_about_content_stat_2_number', 'label' => 'Stat 2 Number', 'name' => 'stat_2_number', 'type' => 'text'],
            ['key' => 'field_about_content_stat_2_label', 'label' => 'Stat 2 Label', 'name' => 'stat_2_label', 'type' => 'text'],
            ['key' => 'field_about_content_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'],
        ]
    ],
    'foundation-cards' => [
        'key' => 'layout_foundation-cards',
        'name' => 'foundation-cards',
        'label' => 'Foundation Cards',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_foundation_cards_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            ['key' => 'field_foundation_cards_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            [
                'key' => 'field_foundation_cards_cards',
                'label' => 'Cards',
                'name' => 'cards',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_foundation_cards_card_icon', 'label' => 'Card Icon (Material Icons)', 'name' => 'card_icon', 'type' => 'text'],
                    ['key' => 'field_foundation_cards_card_title', 'label' => 'Card Title', 'name' => 'card_title', 'type' => 'text'],
                    ['key' => 'field_foundation_cards_card_description', 'label' => 'Card Description', 'name' => 'card_description', 'type' => 'textarea', 'rows' => 3],
                ]
            ]
        ]
    ],
    'certified-excellence' => [
        'key' => 'layout_certified-excellence',
        'name' => 'certified-excellence',
        'label' => 'Certified for Excellence',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_certified_exc_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_certified_exc_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            ['key' => 'field_certified_exc_cert_1_name', 'label' => 'Certificate 1 Name', 'name' => 'cert_1_name', 'type' => 'text'],
            ['key' => 'field_certified_exc_cert_1_sub', 'label' => 'Certificate 1 Subtitle', 'name' => 'cert_1_sub', 'type' => 'text'],
            ['key' => 'field_certified_exc_cert_1_desc', 'label' => 'Certificate 1 Description', 'name' => 'cert_1_desc', 'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_certified_exc_cert_1_image', 'label' => 'Certificate 1 Image', 'name' => 'cert_1_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_certified_exc_cert_2_name', 'label' => 'Certificate 2 Name', 'name' => 'cert_2_name', 'type' => 'text'],
            ['key' => 'field_certified_exc_cert_2_sub', 'label' => 'Certificate 2 Subtitle', 'name' => 'cert_2_sub', 'type' => 'text'],
            ['key' => 'field_certified_exc_cert_2_desc', 'label' => 'Certificate 2 Description', 'name' => 'cert_2_desc', 'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_certified_exc_cert_2_image', 'label' => 'Certificate 2 Image', 'name' => 'cert_2_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_certified_exc_why_title', 'label' => 'Why Choose Title', 'name' => 'why_title', 'type' => 'text'],
            [
                'key' => 'field_certified_exc_why_reasons',
                'label' => 'Why Choose Reasons',
                'name' => 'why_reasons',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => [
                    ['key' => 'field_certified_exc_why_reason', 'label' => 'Reason', 'name' => 'reason', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'testimonials' => [
        'key' => 'layout_testimonials',
        'name' => 'testimonials',
        'label' => 'Testimonials Slider',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_testimonials_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_testimonials_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            [
                'key' => 'field_testimonials_list',
                'label' => 'Testimonials List',
                'name' => 'testimonials_list',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_testimonials_item_quote', 'label' => 'Quote', 'name' => 'quote', 'type' => 'textarea', 'rows' => 3],
                    ['key' => 'field_testimonials_item_author', 'label' => 'Author', 'name' => 'author', 'type' => 'text'],
                    ['key' => 'field_testimonials_item_role', 'label' => 'Role/Title', 'name' => 'role', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'precision-machinery' => [
        'key' => 'layout_precision-machinery',
        'name' => 'precision-machinery',
        'label' => 'Precision Machinery Slider',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_precision_mach_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_precision_mach_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            [
                'key' => 'field_precision_mach_list',
                'label' => 'Machines List',
                'name' => 'machines_list',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_precision_mach_item_tag', 'label' => 'Tag', 'name' => 'tag', 'type' => 'text'],
                    ['key' => 'field_precision_mach_item_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_precision_mach_item_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
                    ['key' => 'field_precision_mach_item_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'],
                    [
                        'key' => 'field_precision_mach_item_specs',
                        'label' => 'Specs',
                        'name' => 'specs',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'sub_fields' => [
                            ['key' => 'field_precision_mach_item_spec_val', 'label' => 'Spec Value/Text', 'name' => 'spec', 'type' => 'text'],
                        ]
                    ]
                ]
            ]
        ]
    ],
    'hiring' => [
        'key' => 'layout_hiring',
        'name' => 'hiring',
        'label' => 'Hiring Section',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_hiring_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_hiring_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_hiring_primary_btn', 'label' => 'Primary Button', 'name' => 'primary_button', 'type' => 'link'],
            ['key' => 'field_hiring_secondary_btn', 'label' => 'Secondary Button', 'name' => 'secondary_button', 'type' => 'link'],
        ]
    ],
    'service-hero' => [
        'key' => 'layout_service-hero',
        'name' => 'service-hero',
        'label' => 'Service Hero',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_service_hero_bg_image', 'label' => 'Background Image', 'name' => 'bg_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_service_hero_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_service_hero_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_service_hero_parent_lbl', 'label' => 'Parent Page Label', 'name' => 'parent_label', 'type' => 'text'],
            ['key' => 'field_service_hero_parent_lnk', 'label' => 'Parent Page Link/URL', 'name' => 'parent_link', 'type' => 'text'],
        ]
    ],
    'single-image-block' => [
        'key' => 'layout_single-image-block',
        'name' => 'single-image-block',
        'label' => 'Single Image Block',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_single_img_blk_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_single_img_blk_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            [
                'key' => 'field_single_img_blk_paras',
                'label' => 'Paragraphs',
                'name' => 'paragraphs',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_single_img_blk_para', 'label' => 'Paragraph Text', 'name' => 'paragraph', 'type' => 'textarea', 'rows' => 3],
                ]
            ],
            ['key' => 'field_single_img_blk_inset', 'label' => 'Inset Image', 'name' => 'inset_image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_single_img_blk_caption', 'label' => 'Image Caption', 'name' => 'image_caption', 'type' => 'text'],
        ]
    ],
    'service-intro' => [
        'key' => 'layout_service-intro',
        'name' => 'service-intro',
        'label' => 'Service Intro Layout',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_service_intro_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (White Background)', 'dark' => 'Dark Mode (Deep Surface Background)'],
                'default_value' => 'light'
            ],
            ['key' => 'field_service_intro_sec1_title', 'label' => 'Section 1 Title', 'name' => 'sec1_title', 'type' => 'text'],
            ['key' => 'field_service_intro_sec1_sub', 'label' => 'Section 1 Subtitle', 'name' => 'sec1_subtitle', 'type' => 'text'],
            [
                'key' => 'field_service_intro_sec1_paras',
                'label' => 'Section 1 Paragraphs',
                'name' => 'sec1_paragraphs',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_service_intro_sec1_para', 'label' => 'Paragraph Text', 'name' => 'paragraph', 'type' => 'textarea', 'rows' => 3],
                ]
            ],
            ['key' => 'field_service_intro_sec1_img1', 'label' => 'Section 1 Image 1', 'name' => 'sec1_image_1', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_service_intro_sec1_img1_cap', 'label' => 'Section 1 Image 1 Caption', 'name' => 'sec1_image_1_caption', 'type' => 'text'],
            ['key' => 'field_service_intro_sec1_img2', 'label' => 'Section 1 Image 2', 'name' => 'sec1_image_2', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_service_intro_sec1_img2_cap', 'label' => 'Section 1 Image 2 Caption', 'name' => 'sec1_image_2_caption', 'type' => 'text'],
        ]
    ],
    'service-checklist' => [
        'key' => 'layout_service-checklist',
        'name' => 'service-checklist',
        'label' => 'Service Checklist',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_service_chk_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (White Background)', 'dark' => 'Dark Mode (Deep Surface Background)'],
                'default_value' => 'light'
            ],
            ['key' => 'field_service_chk_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            [
                'key' => 'field_service_chk_list',
                'label' => 'Checklist Items',
                'name' => 'list',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => [
                    ['key' => 'field_service_chk_item', 'label' => 'Item Text', 'name' => 'item', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'service-cards' => [
        'key' => 'layout_service-cards',
        'name' => 'service-cards',
        'label' => 'Service Cards Grid',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_service_crd_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (White Background)', 'dark' => 'Dark Mode (Deep Surface Background)'],
                'default_value' => 'light'
            ],
            ['key' => 'field_service_crd_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            [
                'key' => 'field_service_crd_list',
                'label' => 'Cards List',
                'name' => 'list',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_service_crd_item_icon', 'label' => 'Icon Name (Material Icons)', 'name' => 'icon', 'type' => 'text'],
                    ['key' => 'field_service_crd_item_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_service_crd_item_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
                ]
            ]
        ]
    ],
    'service-double-list' => [
        'key' => 'layout_service-double-list',
        'name' => 'service-double-list',
        'label' => 'Service Double List',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_service_dbl_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (White Background)', 'dark' => 'Dark Mode (Deep Surface Background)'],
                'default_value' => 'dark'
            ],
            ['key' => 'field_service_dbl_left_title', 'label' => 'Left Column Title', 'name' => 'col_left_title', 'type' => 'text'],
            [
                'key' => 'field_service_dbl_left_list',
                'label' => 'Left Column List',
                'name' => 'col_left_list',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => [
                    ['key' => 'field_service_dbl_left_item', 'label' => 'Item Text', 'name' => 'item', 'type' => 'text'],
                ]
            ],
            ['key' => 'field_service_dbl_right_title', 'label' => 'Right Column Title', 'name' => 'col_right_title', 'type' => 'text'],
            [
                'key' => 'field_service_dbl_right_list',
                'label' => 'Right Column List',
                'name' => 'col_right_list',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => [
                    ['key' => 'field_service_dbl_right_item', 'label' => 'Item Text', 'name' => 'item', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'global-services-grid' => [
        'key' => 'layout_global-services-grid',
        'name' => 'global-services-grid',
        'label' => 'Global Services Grid',
        'display' => 'block',
        'sub_fields' => [
            ['key' => 'field_global_serv_title_override', 'label' => 'Title Override', 'name' => 'title_override', 'type' => 'text'],
            ['key' => 'field_global_serv_sub_override', 'label' => 'Subtitle Override', 'name' => 'subtitle_override', 'type' => 'text'],
        ]
    ],
    'machine-spec-dashboard' => [
        'key' => 'layout_machine-spec-dashboard',
        'name' => 'machine-spec-dashboard',
        'label' => 'Machine Spec Dashboard',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_mach_spec_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (Technical Table)', 'dark' => 'Dark Mode (Digital Diagnostic Panel)'],
                'default_value' => 'dark'
            ],
            ['key' => 'field_mach_spec_subtitle', 'label' => 'Subtitle', 'name' => 'subtitle', 'type' => 'text'],
            ['key' => 'field_mach_spec_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_mach_spec_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_mach_spec_accent', 'label' => 'Accent Text/Badge', 'name' => 'accent_text', 'type' => 'text'],
            [
                'key' => 'field_mach_spec_metrics',
                'label' => 'Spec Metrics',
                'name' => 'metrics',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_mach_spec_metric_icon', 'label' => 'Metric Icon (Material Icons)', 'name' => 'icon', 'type' => 'text'],
                    ['key' => 'field_mach_spec_metric_label', 'label' => 'Metric Label', 'name' => 'label', 'type' => 'text'],
                    ['key' => 'field_mach_spec_metric_val', 'label' => 'Metric Value', 'name' => 'value', 'type' => 'text'],
                    ['key' => 'field_mach_spec_metric_sub', 'label' => 'Metric Sub-label/Detail', 'name' => 'sub_label', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'service-split-image-list' => [
        'key' => 'layout_service-split-image-list',
        'name' => 'service-split-image-list',
        'label' => 'Service Split Panel Showcases',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_split_panel_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (White Background)', 'dark' => 'Dark Mode (Deep Surface Background)'],
                'default_value' => 'dark'
            ],
            [
                'key' => 'field_split_panel_img_pos',
                'label' => 'Image Position',
                'name' => 'image_position',
                'type' => 'select',
                'choices' => ['left' => 'Image on Left', 'right' => 'Image on Right'],
                'default_value' => 'left'
            ],
            ['key' => 'field_split_panel_image', 'label' => 'Showcase Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'array'],
            ['key' => 'field_split_panel_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
            ['key' => 'field_split_panel_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3],
            [
                'key' => 'field_split_panel_list',
                'label' => 'Checklist / Specifications List',
                'name' => 'list',
                'type' => 'repeater',
                'layout' => 'block',
                'sub_fields' => [
                    ['key' => 'field_split_panel_item', 'label' => 'Item Title', 'name' => 'item', 'type' => 'text'],
                    ['key' => 'field_split_panel_item_desc', 'label' => 'Item Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2],
                    ['key' => 'field_split_panel_item_icon', 'label' => 'Item Icon (Material Icons)', 'name' => 'icon', 'type' => 'text'],
                ]
            ]
        ]
    ],
    'service-highlight-box' => [
        'key' => 'layout_service-highlight-box',
        'name' => 'service-highlight-box',
        'label' => 'Service Highlight Box',
        'display' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_highlight_box_style_mode',
                'label' => 'Style Mode',
                'name' => 'style_mode',
                'type' => 'select',
                'choices' => ['light' => 'Light Mode (Bordered Panel)', 'dark' => 'Dark Mode (Deep Gradient Accent Panel)'],
                'default_value' => 'dark'
            ],
            ['key' => 'field_highlight_box_text', 'label' => 'Highlight Statement Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 4],
        ]
    ]
];

// Merge baseline layouts (which are fully defined in baseline json) and theme layouts
$merged_layouts = array_merge($baseline_layouts, $theme_layouts);
echo "Total layouts merged: " . count($merged_layouts) . "\n";

// Construct the full, perfect field group array
$field_group = [
    'key' => 'group_page_sections',
    'title' => 'Page Sections',
    'fields' => [
        [
            'key' => 'field_page_sections',
            'label' => 'Page Sections',
            'name' => 'page_sections',
            'type' => 'flexible_content',
            'layouts' => $merged_layouts,
            'button_label' => 'Add Row'
        ]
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
];

// Write this clean JSON to the theme path
$theme_path = __DIR__ . '/wp-content/themes/mannmachines/acf-json/group_page_sections.json';
file_put_contents($theme_path, json_encode($field_group, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "Wrote perfect JSON configuration to: $theme_path\n";

// 3. Database cleanup: Recursively delete existing field group and all child fields
global $wpdb;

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
        echo "  Deleted DB Field ID: {$f->ID} | Name/Key: {$f->post_name}\n";
    }
}

$group_post = $wpdb->get_row("
    SELECT ID 
    FROM {$wpdb->posts} 
    WHERE post_name = 'group_page_sections' AND post_type = 'acf-field-group'
");

if ($group_post) {
    $group_id = $group_post->ID;
    echo "Found existing field group in DB (ID: $group_id). Cleaning up fields...\n";
    recursively_delete_acf_fields($group_id);
    wp_delete_post($group_id, true);
    echo "Deleted field group post ID: $group_id\n";
} else {
    echo "No existing field group found in DB to delete.\n";
}

// 4. Import the field group cleanly
echo "Importing fully merged field group into the database...\n";
$imported_group = acf_import_field_group($field_group);
if ($imported_group) {
    echo "SUCCESS! Imported field group cleanly! New DB ID: " . $imported_group['ID'] . "\n";
} else {
    die("Error: Failed to import field group.\n");
}

// 5. Migrate page 468 (Custom Build Machine Parts) layout metadata
$page_id = 468;
$hardcoded_page_sections = [
    [
        "acf_fc_layout" => "service-hero",
        "style_mode" => "dark",
        "title" => "Custom Build & Specialty Parts",
        "description" => "Engineering high-performance component solutions for heavy industrial equipment.",
        "parent_label" => "Products",
        "parent_link" => "http://localhost/mannmachines/products/",
        "bg_image" => "http://localhost/mannmachines/wp-content/uploads/2026/06/custom-build-hero.png"
    ],
    [
        "acf_fc_layout" => "service-cards",
        "style_mode" => "dark",
        "title" => "Precision Engineering Capabilities",
        "list" => [
            ["icon" => "precision_manufacturing", "title" => "CNC Machining", "description" => "Advanced multi-axis milling and turning centers delivering tight tolerances for critical components."],
            ["icon" => "build", "title" => "Custom Component Manufacturing", "description" => "Design and fabrication of specialized shafts, pistons, gland nuts, and custom structural assemblies."],
            ["icon" => "science", "title" => "Materials & Metallurgy", "description" => "Curated selection of high-yield alloys, heat-treating profiles, and surface finishes optimized for heavy wear."],
            ["icon" => "design_services", "title" => "Reverse Engineering", "description" => "Recreating exact component specifications from worn or broken parts to restore original performance."],
            ["icon" => "shield", "title" => "Quality Inspection", "description" => "CMM verification, pressure testing, and chemical composition analysis to guarantee zero failures."]
        ]
    ],
    [
        "acf_fc_layout" => "service-checklist",
        "style_mode" => "dark",
        "title" => "Core Capabilities",
        "list" => [
            ["item" => "All brands and series of hydraulic cylinders repaired to original factory conditions."],
            ["item" => "Any Specification, Metric, Mill Type Cylinders, Tie Rod and Welded Construction, Stainless Steel and Coated Process Cylinders."],
            ["item" => "Telescopic Cylinders."],
            ["item" => "Up to date service and repair with a complete inventory of seals, wear bands, welding capabilities, CNC and Manual Machining Facilities."],
            ["item" => "Disassemble, evaluate to find underlying problems to fix right."],
            ["item" => "Manufacturing and Repairing of Piston Rods, Tubes and other components. Honing."],
            ["item" => "Quality chroming, re-chroming of piston rods."],
            ["item" => "Precision Machining to allow for a tight fit between parts and offer a superior quality cylinder."],
            ["item" => "Disassembly Bench and Tools to remove and replace piston retaining nuts (50,000 lbs/ft)."],
            ["item" => "Pressure testing of all cylinders to make sure that cylinder meets strict quality standards of Mann Hydraulics."]
        ]
    ],
    [
        "acf_fc_layout" => "service-double-list",
        "style_mode" => "dark",
        "col_left_title" => "Manifold Features",
        "col_right_title" => "Advantages of Cartridge Manifolds",
        "col_left_list" => [
            ["item" => "100% Rust Free Alloys & Finishes"],
            ["item" => "Strict Dimensional Tolerances"],
            ["item" => "Heavy-Duty Structural Durability"]
        ],
        "col_right_list" => [
            ["item" => "Cost & Size Optimization (reduces package sizing, eliminates heavy piping, and lowers overall installation overheads)"],
            ["item" => "Leakage Zero-Tolerance (integrated valve cavities negate standard pipe fittings, sealing off potential fluid leakages)"],
            ["item" => "Reliable Fluid Control (faster response times, reduced pressure drops, and quiet operational profiles)"],
            ["item" => "Simplified Servicing (modular components allow seamless element swap-outs and troubleshooting sequences)"]
        ]
    ],
    [
        "acf_fc_layout" => "machine-spec-dashboard",
        "style_mode" => "dark",
        "subtitle" => "Heavy-Duty Infrastructure",
        "title" => "TUXCO HO560 L9213",
        "description" => "Powered by an advanced air/hydraulic drive matrix, this workhorse delivers <strong>70,000 lb-ft</strong> of precision torque. It is specifically designed to safely disassemble stubborn threaded glands, pistons, and retaining nuts without warping structural elements.",
        "accent_text" => "Provides massive hydraulic force to unlock tight tolerances on industrial double acting rams.",
        "metrics" => [
            ["icon" => "straighten", "label" => "Max Ram Length", "value" => "22 ft.", "sub_label" => "Metric: 6.7m"],
            ["icon" => "adjust", "label" => "Bore Diameter Capacity", "value" => "22″", "sub_label" => "Metric: 558mm"],
            ["icon" => "bolt", "label" => "Torque Output", "value" => "70,000", "sub_label" => "lbs/ft Torque"]
        ]
    ],
    [
        "acf_fc_layout" => "service-split-image-list",
        "style_mode" => "dark",
        "image_position" => "left",
        "image" => "http://localhost/mannmachines/wp-content/themes/mannmachines/assets/images/seal-types.png",
        "title" => "Standard sealing profiles",
        "description" => "We manufacture and distribute high-performance sealing profiles in diverse chemical elastomers (urethane, viton, nitrile, PTFE) matching standard and metric sizing.",
        "list" => [
            ["item" => "Static Seals & O-Rings", "description" => "", "icon" => "radio_button_checked"],
            ["item" => "Dynamic & Reciprocating Seals", "description" => "", "icon" => "swap_vert"],
            ["item" => "Rod Seals & Gland Wipers", "description" => "", "icon" => "circle"],
            ["item" => "Piston & Double-Acting Seals", "description" => "", "icon" => "lens"]
        ]
    ],
    [
        "acf_fc_layout" => "service-highlight-box",
        "style_mode" => "dark",
        "text" => "Mann Machines and Hydraulics is a leading manufacturer and distributor of hydraulic & pneumatic seal kits for cylinders. We also manufacture oil seals, molded rubber and custom-machined wear elements, in standard and metric sizes, for critical mining, defense, and industrial equipment."
    ],
    [
        "acf_fc_layout" => "service-split-image-list",
        "style_mode" => "dark",
        "image_position" => "right",
        "image" => "http://localhost/mannmachines/wp-content/themes/mannmachines/assets/images/hydraulic-seals-collection.png",
        "title" => "Specialty Sealing Systems",
        "description" => "High-performance seal compounds designed for operating limits ranging from extreme cryogenic levels to ultra-high temperatures.",
        "list" => [
            ["item" => "Mining & Earthmoving Seal Matrices", "description" => "High-durability compounds engineered to withstand mud, grit, and high impact pressures.", "icon" => "verified"],
            ["item" => "FDA & Sanitary Approved Compounds", "description" => "Neutral elements designed for zero contamination in food processing, packaging, and pharma.", "icon" => "verified"],
            ["item" => "Marine & Pulp/Paper Corrosion Barriers", "description" => "Salty-water resistant and chemical-shielded compounds for heavy industrial environments.", "icon" => "verified"],
            ["item" => "Petrochemical & Oil Field Packings", "description" => "Formulated to handle abrasive drilling fluids and hydrocarbon chemical attacks.", "icon" => "verified"]
        ]
    ]
];

echo "\nStarting Migration of Page 468 Metadata...\n";

// Get new key map
$active_field = acf_get_field('field_page_sections');
$key_map = [];
foreach ($active_field['layouts'] as $lkey => $layout) {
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

// Clear existing page_sections_% metadata keys for this page
$wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE 'page_sections_%'", $page_id));
echo "Cleared existing page_sections_% postmeta fields.\n";

// Helper to get attachment ID by URL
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

// Write metadata helper
function write_meta_field($post_id, $meta_key, $val, $field_key) {
    update_post_meta($post_id, $meta_key, $val);
    update_post_meta($post_id, '_' . $meta_key, $field_key);
    echo "  Wrote key: $meta_key | Field Key: $field_key | Value: " . (is_array($val) ? json_encode($val) : substr((string)$val, 0, 80)) . "\n";
}

$layout_names = [];

foreach ($hardcoded_page_sections as $idx => $layout) {
    $lname = $layout['acf_fc_layout'];
    $layout_names[$idx] = $lname;
    
    echo "\nProcessing Section $idx: $lname\n";
    
    foreach ($layout as $key => $val) {
        if ($key === 'acf_fc_layout') continue;
        
        $field_key = $key_map[$lname][$key] ?? '';
        if (empty($field_key)) {
            echo "  Error: No field key mapping found for layout '$lname' field '$key'\n";
            continue;
        }
        
        if (is_array($val)) {
            $count = count($val);
            write_meta_field($page_id, "page_sections_{$idx}_{$key}", $count, $field_key);
            
            foreach ($val as $row_idx => $row) {
                foreach ($row as $sub_key => $sub_val) {
                    $sub_map_key = $key . '_sub_' . $sub_key;
                    $sub_field_key = $key_map[$lname][$sub_map_key] ?? '';
                    if (empty($sub_field_key)) {
                        echo "    Error: No subfield key mapping found for '$lname' -> '$sub_map_key'\n";
                        continue;
                    }
                    
                    if ($sub_key === 'image' || $sub_key === 'img') {
                        $sub_val = get_attachment_id_by_url($sub_val);
                    }
                    
                    write_meta_field($page_id, "page_sections_{$idx}_{$key}_{$row_idx}_{$sub_key}", $sub_val, $sub_field_key);
                }
            }
        } else {
            if ($key === 'image' || $key === 'img' || $key === 'bg_image' || $key === 'sec1_image_1' || $key === 'sec1_image_2') {
                $val = get_attachment_id_by_url($val);
            }
            write_meta_field($page_id, "page_sections_{$idx}_{$key}", $val, $field_key);
        }
    }
}

// Update main page_sections field to store array of layout name strings
update_post_meta($page_id, 'page_sections', $layout_names);
update_post_meta($page_id, '_page_sections', 'field_page_sections');
echo "\nSuccessfully updated page_sections to: " . json_encode($layout_names) . "\n";
echo "Page 468 migration complete!\n";

<?php
/**
 * Programmatic ACF field registrations for MannMachines
 */

if (function_exists('acf_add_local_field_group')) {

    // 1. Theme Options (Options Page)
    acf_add_local_field_group(array(
        'key' => 'group_theme_options',
        'title' => 'Theme Options',
        'fields' => array(
            array(
                'key' => 'field_options_copyright',
                'label' => 'Copyright Text',
                'name' => 'copyright',
                'type' => 'text',
                'default_value' => '© 2024 MANN HYDRAULICS. ENGINEERED FOR PRECISION. ALL RIGHTS RESERVED.',
            ),
            array(
                'key' => 'field_options_footer_logo',
                'label' => 'Footer Logo Image',
                'name' => 'footer_logo',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_options_footer_description',
                'label' => 'Footer Description',
                'name' => 'footer_description',
                'type' => 'textarea',
                'rows' => 3,
                'default_value' => 'World-class hydraulic engineering and manufacturing. From deep-sea exploration to aerospace actuators, we provide the force that moves the modern world.',
            ),
            array(
                'key' => 'field_options_social_links',
                'label' => 'Social Links',
                'name' => 'social_links',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_options_social_icon',
                        'label' => 'Icon Name (Material Icons)',
                        'name' => 'icon',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_options_social_link',
                        'label' => 'URL',
                        'name' => 'link',
                        'type' => 'url',
                    ),
                ),
            ),
            array(
                'key' => 'field_options_footer_phone',
                'label' => 'Phone',
                'name' => 'footer_phone',
                'type' => 'text',
                'default_value' => '+1 (800) HYDRAULICS',
            ),
            array(
                'key' => 'field_options_footer_email',
                'label' => 'Email',
                'name' => 'footer_email',
                'type' => 'text',
                'default_value' => 'engineering@mannhydraulics.com',
            ),
            array(
                'key' => 'field_options_footer_address',
                'label' => 'Address',
                'name' => 'footer_address',
                'type' => 'text',
                'default_value' => 'Global HQ: Munich, Germany',
            ),
            array(
                'key' => 'field_options_footer_map_image',
                'label' => 'Map Image',
                'name' => 'footer_map_image',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_options_footer_map_location',
                'label' => 'Map Location Label',
                'name' => 'footer_map_location',
                'type' => 'text',
                'default_value' => 'Munich',
            ),
            array(
                'key' => 'field_options_footer_map_link',
                'label' => 'Map Directions URL',
                'name' => 'footer_map_link',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'acf-options',
                ),
            ),
        ),
    ));

    // 2. Flexible Page Sections (Front Page & templates)
    acf_add_local_field_group(array(
        'key' => 'group_page_sections',
        'title' => 'Page Sections',
        'fields' => array(
            array(
                'key' => 'field_page_sections',
                'label' => 'Page Sections',
                'name' => 'page_sections',
                'type' => 'flexible_content',
                'layouts' => array(
                    // layout: hero
                    'layout_hero' => array(
                        'key' => 'layout_hero',
                        'name' => 'hero',
                        'label' => 'Hero Section',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_hero_background',
                                'label' => 'Background Image',
                                'name' => 'hero_background',
                                'type' => 'image',
                                'return_format' => 'array',
                            ),
                            array(
                                'key' => 'field_hero_badge',
                                'label' => 'Badge Text',
                                'name' => 'hero_badge',
                                'type' => 'text',
                                'default_value' => 'ISO 9001:2015 CERTIFIED',
                            ),
                            array(
                                'key' => 'field_hero_title',
                                'label' => 'Title Part 1',
                                'name' => 'hero_title',
                                'type' => 'textarea',
                                'rows' => 2,
                                'default_value' => 'Precision',
                            ),
                            array(
                                'key' => 'field_hero_highlight',
                                'label' => 'Highlighted Text',
                                'name' => 'hero_highlight',
                                'type' => 'text',
                                'default_value' => 'Hydraulic',
                            ),
                            array(
                                'key' => 'field_hero_title2',
                                'label' => 'Title Part 2',
                                'name' => 'hero_title2',
                                'type' => 'textarea',
                                'rows' => 2,
                                'default_value' => 'Engineering',
                            ),
                            array(
                                'key' => 'field_hero_description',
                                'label' => 'Description Text',
                                'name' => 'hero_description',
                                'type' => 'textarea',
                                'rows' => 3,
                                'default_value' => 'Built for Heavy Industrial Performance. We engineer high-pressure solutions for the world\'s most demanding environments.',
                            ),
                            array(
                                'key' => 'field_hero_primary_button',
                                'label' => 'Primary Button',
                                'name' => 'primary_button',
                                'type' => 'link',
                            ),
                            array(
                                'key' => 'field_hero_secondary_button',
                                'label' => 'Secondary Button',
                                'name' => 'secondary_button',
                                'type' => 'link',
                            ),
                        ),
                    ),
                    // layout: stats
                    'layout_stats' => array(
                        'key' => 'layout_stats',
                        'name' => 'stats',
                        'label' => 'Stats Strip',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_stats_items',
                                'label' => 'Stats Items',
                                'name' => 'stats_items',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_stats_icon',
                                        'label' => 'Icon (Material Icons)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_stats_label',
                                        'label' => 'Label',
                                        'name' => 'label',
                                        'type' => 'text',
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: section-why-mann
                    'layout_section-why-mann' => array(
                        'key' => 'layout_section-why-mann',
                        'name' => 'section-why-mann',
                        'label' => 'Why Mann / About Section',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_why_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_subtitle',
                                'label' => 'Subtitle',
                                'name' => 'subtitle',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_description_1',
                                'label' => 'Description Paragraph 1',
                                'name' => 'description_1',
                                'type' => 'wysiwyg',
                                'tabs' => 'visual',
                                'toolbar' => 'basic',
                            ),
                            array(
                                'key' => 'field_why_description_2',
                                'label' => 'Description Paragraph 2',
                                'name' => 'description_2',
                                'type' => 'wysiwyg',
                                'tabs' => 'visual',
                                'toolbar' => 'basic',
                            ),
                            array(
                                'key' => 'field_why_stat_1_number',
                                'label' => 'Stat 1 Number',
                                'name' => 'stat_1_number',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_stat_1_label',
                                'label' => 'Stat 1 Label',
                                'name' => 'stat_1_label',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_stat_2_number',
                                'label' => 'Stat 2 Number',
                                'name' => 'stat_2_number',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_stat_2_label',
                                'label' => 'Stat 2 Label',
                                'name' => 'stat_2_label',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_why_image',
                                'label' => 'Image',
                                'name' => 'image',
                                'type' => 'image',
                                'return_format' => 'array',
                            ),
                        ),
                    ),
                    // layout: partners
                    'layout_partners' => array(
                        'key' => 'layout_partners',
                        'name' => 'partners',
                        'label' => 'Trusted Partners & Stats',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_partners_subtitle',
                                'label' => 'Subtitle',
                                'name' => 'subtitle',
                                'type' => 'text',
                                'default_value' => 'Trusted Partners',
                            ),
                            array(
                                'key' => 'field_partners_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Built With The World\'s Best',
                            ),
                            array(
                                'key' => 'field_partners_description',
                                'label' => 'Description',
                                'name' => 'description',
                                'type' => 'textarea',
                                'rows' => 2,
                                'default_value' => 'We collaborate with leading global manufacturers and technology innovators to deliver reliable, engineered hydraulic solutions.',
                            ),
                            array(
                                'key' => 'field_partners_logos',
                                'label' => 'Partner Logos',
                                'name' => 'logos',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_partners_logo_type',
                                        'label' => 'Logo Type',
                                        'name' => 'logo_type',
                                        'type' => 'select',
                                        'choices' => array(
                                            'image' => 'Image File (PNG, SVG, JPG)',
                                            'code' => 'Inline SVG / Custom HTML Code',
                                        ),
                                        'default_value' => 'image',
                                    ),
                                    array(
                                        'key' => 'field_partners_logo_image',
                                        'label' => 'Logo Image',
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                        'conditional_logic' => array(
                                            array(
                                                array(
                                                    'field' => 'field_partners_logo_type',
                                                    'operator' => '==',
                                                    'value' => 'image',
                                                ),
                                            ),
                                        ),
                                    ),
                                    array(
                                        'key' => 'field_partners_logo_code',
                                        'label' => 'Custom SVG/HTML Code',
                                        'name' => 'code',
                                        'type' => 'textarea',
                                        'rows' => 4,
                                        'conditional_logic' => array(
                                            array(
                                                array(
                                                    'field' => 'field_partners_logo_type',
                                                    'operator' => '==',
                                                    'value' => 'code',
                                                ),
                                            ),
                                        ),
                                    ),
                                ),
                            ),
                            array(
                                'key' => 'field_partners_stats',
                                'label' => 'Statistics',
                                'name' => 'stats',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_partners_stat_icon',
                                        'label' => 'Icon (Material Icons)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_partners_stat_number',
                                        'label' => 'Stat Number',
                                        'name' => 'number',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_partners_stat_label',
                                        'label' => 'Stat Label',
                                        'name' => 'label',
                                        'type' => 'text',
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: services-grid
                    'layout_services-grid' => array(
                        'key' => 'layout_services-grid',
                        'name' => 'services-grid',
                        'label' => 'Specialized Solutions Grid',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_services_subtitle',
                                'label' => 'Subtitle',
                                'name' => 'subtitle',
                                'type' => 'text',
                                'default_value' => 'OUR CAPABILITIES',
                            ),
                            array(
                                'key' => 'field_services_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Specialized Solutions',
                            ),
                            array(
                                'key' => 'field_services_large_icon',
                                'label' => 'Large Service - Icon (Material Icons)',
                                'name' => 'large_service_icon',
                                'type' => 'text',
                                'default_value' => 'layers',
                            ),
                            array(
                                'key' => 'field_services_large_title',
                                'label' => 'Large Service - Title',
                                'name' => 'large_service_title',
                                'type' => 'text',
                                'default_value' => 'Hydraulic Cylinders',
                            ),
                            array(
                                'key' => 'field_services_large_description',
                                'label' => 'Large Service - Description',
                                'name' => 'large_service_description',
                                'type' => 'textarea',
                                'rows' => 3,
                                'default_value' => 'Custom designed high-pressure cylinders for extreme load applications.',
                            ),
                            array(
                                'key' => 'field_services_large_link',
                                'label' => 'Large Service - Link/URL',
                                'name' => 'large_service_link',
                                'type' => 'link',
                            ),
                            array(
                                'key' => 'field_services_list',
                                'label' => 'Small Service Cards',
                                'name' => 'services',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_services_icon',
                                        'label' => 'Icon (Material Icons)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_services_title',
                                        'label' => 'Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_services_description',
                                        'label' => 'Description',
                                        'name' => 'description',
                                        'type' => 'textarea',
                                        'rows' => 2,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: industries
                    'layout_industries' => array(
                        'key' => 'layout_industries',
                        'name' => 'industries',
                        'label' => 'Industries Served Grid',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_industries_title',
                                'label' => 'Section Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Industries Served',
                            ),
                            array(
                                'key' => 'field_industries_list',
                                'label' => 'Industry Cards',
                                'name' => 'industries_list',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_industries_image',
                                        'label' => 'Background Image',
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                    ),
                                    array(
                                        'key' => 'field_industries_item_title',
                                        'label' => 'Industry Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_industries_description',
                                        'label' => 'Description',
                                        'name' => 'description',
                                        'type' => 'textarea',
                                        'rows' => 2,
                                    ),
                                    array(
                                        'key' => 'field_industries_link',
                                        'label' => 'Link/URL',
                                        'name' => 'link',
                                        'type' => 'link',
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: quality
                    'layout_quality' => array(
                        'key' => 'layout_quality',
                        'name' => 'quality',
                        'label' => 'Inspection + Quality Assurance',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_quality_subtitle',
                                'label' => 'Subtitle',
                                'name' => 'subtitle',
                                'type' => 'text',
                                'default_value' => 'Certified Standards',
                            ),
                            array(
                                'key' => 'field_quality_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Inspection + Quality Assurance',
                            ),
                            array(
                                'key' => 'field_quality_description',
                                'label' => 'Description Paragraph',
                                'name' => 'description',
                                'type' => 'wysiwyg',
                                'tabs' => 'visual',
                                'toolbar' => 'basic',
                                'default_value' => 'Our priority is providing superior Quality Control. As an AS9100D and CGP certified facility, we maintain rigorous documentation and inspection protocols to ensure every part meets exact specifications.',
                            ),
                            array(
                                'key' => 'field_quality_image',
                                'label' => 'Main Image',
                                'name' => 'image',
                                'type' => 'image',
                                'return_format' => 'array',
                            ),
                            array(
                                'key' => 'field_quality_cmm_value',
                                'label' => 'Precision Badge - Value',
                                'name' => 'cmm_value',
                                'type' => 'text',
                                'default_value' => '0.001mm',
                            ),
                            array(
                                'key' => 'field_quality_cmm_label',
                                'label' => 'Precision Badge - Label',
                                'name' => 'cmm_label',
                                'type' => 'text',
                                'default_value' => 'CMM Precision Tolerance',
                            ),
                            array(
                                'key' => 'field_quality_features',
                                'label' => 'Quality Features',
                                'name' => 'features',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_quality_feature_icon',
                                        'label' => 'Icon (Material Icons)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_quality_feature_title',
                                        'label' => 'Feature Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_quality_feature_description',
                                        'label' => 'Feature Description',
                                        'name' => 'description',
                                        'type' => 'textarea',
                                        'rows' => 2,
                                    ),
                                ),
                            ),
                            array(
                                'key' => 'field_quality_button',
                                'label' => 'Action Button',
                                'name' => 'button',
                                'type' => 'link',
                            ),
                        ),
                    ),
                    // layout: contact
                    'layout_contact' => array(
                        'key' => 'layout_contact',
                        'name' => 'contact',
                        'label' => 'Contact Section',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_contact_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Let\'s Engineer Your Solution',
                            ),
                            array(
                                'key' => 'field_contact_phone',
                                'label' => 'Contact Phone',
                                'name' => 'phone',
                                'type' => 'text',
                                'default_value' => '+1 (800) HYDRAULICS',
                            ),
                            array(
                                'key' => 'field_contact_email',
                                'label' => 'Contact Email',
                                'name' => 'email',
                                'type' => 'text',
                                'default_value' => 'engineering@mannhydraulics.com',
                            ),
                            array(
                                'key' => 'field_contact_address',
                                'label' => 'Contact Address',
                                'name' => 'address',
                                'type' => 'text',
                                'default_value' => 'Global HQ: Munich, Germany',
                            ),
                            array(
                                'key' => 'field_contact_form_shortcode',
                                'label' => 'Contact Form Shortcode (e.g. from CF7 or WPForms)',
                                'name' => 'form_shortcode',
                                'type' => 'text',
                                'instructions' => 'Paste contact form plugin shortcode here. Leave empty to use default static form.',
                            ),
                        ),
                    ),
                    // layout: faqs
                    'layout_faqs' => array(
                        'key' => 'layout_faqs',
                        'name' => 'faqs',
                        'label' => 'FAQs Section',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_faqs_style_mode',
                                'label' => 'Style Mode',
                                'name' => 'style_mode',
                                'type' => 'select',
                                'choices' => array(
                                    'light' => 'Light Mode',
                                    'dark' => 'Dark Mode',
                                ),
                                'default_value' => 'light',
                            ),
                            array(
                                'key' => 'field_faqs_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Application Areas',
                            ),
                            array(
                                'key' => 'field_faqs_items',
                                'label' => 'FAQ Items',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_faqs_item_title',
                                        'label' => 'Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_faqs_item_description',
                                        'label' => 'Description',
                                        'name' => 'description',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: icon-checklist
                    'layout_icon-checklist' => array(
                        'key' => 'layout_icon-checklist',
                        'name' => 'icon-checklist',
                        'label' => 'Icon Checklist',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_icon_chk_style_mode',
                                'label' => 'Style Mode',
                                'name' => 'style_mode',
                                'type' => 'select',
                                'choices' => array(
                                    'light' => 'Light Mode',
                                    'dark' => 'Dark Mode',
                                ),
                                'default_value' => 'light',
                            ),
                            array(
                                'key' => 'field_icon_chk_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Expert Repair and Rebuild Center for Hydraulic Cylinders in Canada',
                            ),
                            array(
                                'key' => 'field_icon_chk_left_border',
                                'label' => 'Show Left Border',
                                'name' => 'left_border',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ),
                            array(
                                'key' => 'field_icon_chk_columns',
                                'label' => 'Columns',
                                'name' => 'columns',
                                'type' => 'select',
                                'choices' => array(
                                    '1' => 'Single Column',
                                    '2' => 'Two Columns',
                                    '3' => 'Three Columns',
                                ),
                                'default_value' => '1',
                            ),
                            array(
                                'key' => 'field_icon_chk_items',
                                'label' => 'FAQ Items',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_icon_chk_item_icon',
                                        'label' => 'Icon (Material Symbols)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                        'default_value' => 'build',
                                    ),
                                    array(
                                        'key' => 'field_icon_chk_item_text',
                                        'label' => 'Text',
                                        'name' => 'text',
                                        'type' => 'textarea',
                                        'rows' => 2,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: features-advantages
                    'layout_features-advantages' => array(
                        'key' => 'layout_features-advantages',
                        'name' => 'features-advantages',
                        'label' => 'Features & Advantages Block',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_feat_adv_style_mode',
                                'label' => 'Style Mode',
                                'name' => 'style_mode',
                                'type' => 'select',
                                'choices' => array(
                                    'light' => 'Light Mode',
                                    'dark' => 'Dark Mode',
                                ),
                                'default_value' => 'dark',
                            ),
                            array(
                                'key' => 'field_feat_adv_left_border',
                                'label' => 'Show Accent Border',
                                'name' => 'left_border',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ),
                            array(
                                'key' => 'field_feat_adv_left_icon',
                                'label' => 'Left Column Icon',
                                'name' => 'left_icon',
                                'type' => 'text',
                                'default_value' => 'widgets',
                            ),
                            array(
                                'key' => 'field_feat_adv_left_title',
                                'label' => 'Left Column Title',
                                'name' => 'left_title',
                                'type' => 'text',
                                'default_value' => 'Manifold Features',
                            ),
                            array(
                                'key' => 'field_feat_adv_left_description',
                                'label' => 'Left Column Description',
                                'name' => 'left_description',
                                'type' => 'textarea',
                                'rows' => 3,
                                'default_value' => 'Our custom-machined hydraulic manifold assemblies are engineered for absolute fluid control under intense operating pressures.',
                            ),
                            array(
                                'key' => 'field_feat_adv_left_features',
                                'label' => 'Left Column Features',
                                'name' => 'left_features',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_feat_adv_left_feature_icon',
                                        'label' => 'Icon (Material Symbols)',
                                        'name' => 'icon',
                                        'type' => 'text',
                                        'default_value' => 'verified_user',
                                    ),
                                    array(
                                        'key' => 'field_feat_adv_left_feature_text',
                                        'label' => 'Feature Text',
                                        'name' => 'text',
                                        'type' => 'text',
                                    ),
                                ),
                            ),
                            array(
                                'key' => 'field_feat_adv_right_icon',
                                'label' => 'Right Column Icon',
                                'name' => 'right_icon',
                                'type' => 'text',
                                'default_value' => 'dashboard_customize',
                            ),
                            array(
                                'key' => 'field_feat_adv_right_title',
                                'label' => 'Right Column Title',
                                'name' => 'right_title',
                                'type' => 'text',
                                'default_value' => 'Advantages of Cartridge Manifolds',
                            ),
                            array(
                                'key' => 'field_feat_adv_right_advantages',
                                'label' => 'Right Column Advantages',
                                'name' => 'right_advantages',
                                'type' => 'repeater',
                                'layout' => 'row',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_feat_adv_right_advantage_title',
                                        'label' => 'Advantage Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_feat_adv_right_advantage_description',
                                        'label' => 'Advantage Description',
                                        'name' => 'description',
                                        'type' => 'textarea',
                                        'rows' => 2,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // layout: seal-kits
                    'layout_seal-kits' => array(
                        'key' => 'layout_seal-kits',
                        'name' => 'seal-kits',
                        'label' => 'Seal Kits & Parts Block',
                        'display' => 'block',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_seal_kits_title',
                                'label' => 'Section Title',
                                'name' => 'title',
                                'type' => 'text',
                                'default_value' => 'Seal Kits & Hydraulic Parts',
                            ),
                            array(
                                'key' => 'field_seal_kits_subtitle',
                                'label' => 'Section Subtitle',
                                'name' => 'subtitle',
                                'type' => 'text',
                                'default_value' => 'Precision Seals & Components for Industrial Excellence',
                            ),
                            array(
                                'key' => 'field_seal_kits_rows',
                                'label' => 'Content Rows',
                                'name' => 'rows',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_seal_kits_row_title',
                                        'label' => 'Row Title',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ),
                                    array(
                                        'key' => 'field_seal_kits_row_image',
                                        'label' => 'Row Image',
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                    ),
                                    array(
                                        'key' => 'field_seal_kits_row_layout_type',
                                        'label' => 'Layout Type',
                                        'name' => 'layout_type',
                                        'type' => 'select',
                                        'choices' => array(
                                            'left_image' => 'Image Left, Points Right (Default Red Icons)',
                                            'right_image' => 'Image Right, Points Left (Default Orange Icons)',
                                        ),
                                        'default_value' => 'left_image',
                                    ),
                                    array(
                                        'key' => 'field_seal_kits_row_custom_color',
                                        'label' => 'Custom Icon Color (Optional)',
                                        'name' => 'custom_icon_color',
                                        'type' => 'color_picker',
                                    ),
                                    array(
                                        'key' => 'field_seal_kits_row_points',
                                        'label' => 'Points List',
                                        'name' => 'points',
                                        'type' => 'repeater',
                                        'layout' => 'row',
                                        'sub_fields' => array(
                                            array(
                                                'key' => 'field_seal_kits_row_point_icon',
                                                'label' => 'Icon (Material Symbols)',
                                                'name' => 'icon',
                                                'type' => 'text',
                                                'default_value' => 'check_circle',
                                            ),
                                            array(
                                                'key' => 'field_seal_kits_row_point_text',
                                                'label' => 'Point Text',
                                                'name' => 'text',
                                                'type' => 'text',
                                            ),
                                        ),
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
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
    ));
// 3. Manufacturing Facility details has been deleted.
}

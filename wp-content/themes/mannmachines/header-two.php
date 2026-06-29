<?php
/**
 * The header-two template for our theme
 *
 * This is the template that displays all of the <head> section and everything up to <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package MannMachines
 */

$cta_text = get_field('header_cta_text', 'option');
if (empty($cta_text)) {
    $cta_text = 'Get a Quote';
}

$cta_link = get_field('header_cta_link', 'option');
if (empty($cta_link)) {
    $cta_link = '/about-us/#about';
}

// Ensure local relative URLs are resolved correctly to home directory
if ($cta_link !== '#' && !preg_match('/^(http|https|\/\/)/', $cta_link)) {
    if ($cta_link === 'contactus.html') {
        $cta_link = esc_url(home_url('/contact/'));
    } else {
        $cta_link = esc_url(home_url('/') . ltrim($cta_link, '/'));
    }
}

// Build the menu tree once to use in desktop and mobile layouts
$menu_locations = get_nav_menu_locations();
$header_menu_tree = [];

if (isset($menu_locations['primary'])) {
    $menu_obj = wp_get_nav_menu_object($menu_locations['primary']);
    if ($menu_obj) {
        $raw_items = wp_get_nav_menu_items($menu_obj->term_id, array('update_post_term_cache' => false));
        if (!empty($raw_items)) {
            $items_by_id = [];
            foreach ($raw_items as $item) {
                $item->children = [];
                $items_by_id[$item->ID] = $item;
            }
            foreach ($items_by_id as $id => $item) {
                if (!empty($item->menu_item_parent)) {
                    $parent_id = $item->menu_item_parent;
                    if (isset($items_by_id[$parent_id])) {
                        $items_by_id[$parent_id]->children[] = $item;
                    }
                } else {
                    $header_menu_tree[] = $item;
                }
            }
        }
    }
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:FILL,wght,GRAD,opsz@0..1,100..700,-50..200,20..48">

    <?php wp_head(); ?>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>

    <script id="tailwind-config">
        (function () {
            var myConfig = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "tertiary-fixed-dim": "#c8c6c5",
                            "on-surface-variant": "#e7bcba",
                            "surface-tint": "#ffb3af",
                            "on-error-container": "#ffdad6",
                            "inverse-surface": "#e5e2e1",
                            "tertiary-fixed": "#e5e2e1",
                            "on-tertiary-fixed": "#1c1b1b",
                            "on-surface": "#e5e2e1",
                            "on-primary": "#68000e",
                            "outline": "#ae8885",
                            "primary-fixed-dim": "#ffb3af",
                            "surface-bright": "#393939",
                            "primary": "#ffb3af",
                            "on-background": "#e5e2e1",
                            "error-container": "#93000a",
                            "on-secondary-fixed": "#1c1b1b",
                            "tertiary-container": "#6d6c6c",
                            "background": "#131313",
                            "on-tertiary-fixed-variant": "#474746",
                            "on-secondary": "#313030",
                            "surface-container": "#1f2020",
                            "primary-container": "#d90429",
                            "on-secondary-fixed-variant": "#474646",
                            "on-primary-fixed": "#410005",
                            "surface-container-high": "#2a2a2a",
                            "on-tertiary": "#313030",
                            "outline-variant": "#5d3f3d",
                            "primary-fixed": "#ffdad7",
                            "on-secondary-container": "#bab8b7",
                            "secondary": "#c9c6c5",
                            "surface-container-low": "#1b1c1c",
                            "on-tertiary-container": "#f1eeee",
                            "on-primary-fixed-variant": "#930018",
                            "surface-container-lowest": "#0e0e0e",
                            "tertiary": "#c8c6c5",
                            "secondary-fixed": "#e5e2e1",
                            "secondary-container": "#4a4949",
                            "surface-container-highest": "#353535",
                            "on-error": "#690005",
                            "inverse-primary": "#bf0022",
                            "surface": "#131313",
                            "surface-variant": "#353535",
                            "on-primary-container": "#ffeae8",
                            "surface-dim": "#131313",
                            "error": "#ffb4ab",
                            "secondary-fixed-dim": "#c9c6c5",
                            "inverse-on-surface": "#303030"
                        },
                        "borderRadius": {
                            "DEFAULT": "0.125rem",
                            "lg": "0.25rem",
                            "xl": "0.5rem",
                            "full": "9999px"
                        },
                        "spacing": {
                            "margin-desktop": "80px",
                            "section-padding": "120px",
                            "stack-sm": "8px",
                            "gutter": "32px",
                            "stack-lg": "64px",
                            "margin-mobile": "20px",
                            "grid-columns": "12",
                            "stack-md": "24px"
                        },
                        "fontFamily": {
                            "body-md": ["Inter"],
                            "label-caps": ["Inter"],
                            "headline-lg": ["Montserrat"],
                            "display-lg": ["Montserrat"],
                            "headline-md": ["Montserrat"],
                            "body-lg": ["Inter"],
                            "headline-lg-mobile": ["Montserrat"],
                            "stat-lg": ["Montserrat"]
                        },
                        "fontSize": {
                            "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                            "label-caps": ["12px", { "lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "700" }],
                            "headline-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "0.02em", "fontWeight": "800" }],
                            "display-lg": ["80px", { "lineHeight": "90px", "letterSpacing": "-0.02em", "fontWeight": "900" }],
                            "headline-md": ["24px", { "lineHeight": "32px", "letterSpacing": "0.05em", "fontWeight": "700" }],
                            "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                            "headline-lg-mobile": ["32px", { "lineHeight": "38px", "letterSpacing": "0.02em", "fontWeight": "800" }],
                            "stat-lg": ["64px", { "lineHeight": "64px", "fontWeight": "900" }]
                        }
                    },
                },
            };

            function applyConfig(tailwindObj) {
                if (tailwindObj) {
                    tailwindObj.config = myConfig;
                }
            }

            if (window.tailwind) {
                applyConfig(window.tailwind);
            }

            var _tailwind = window.tailwind;
            Object.defineProperty(window, 'tailwind', {
                get: function () {
                    return _tailwind;
                },
                set: function (val) {
                    _tailwind = val;
                    applyConfig(_tailwind);
                },
                configurable: true,
                enumerable: true
            });
        })();
    </script>
</head>

<body <?php body_class('bg-background text-on-background font-body-md selection:bg-primary-container selection:text-white'); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary">
            <?php esc_html_e('Skip to content', 'mannmachines'); ?>
        </a>

        <!-- TopNavBar -->
        <nav id="site-navigation-two"
            class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md border-b border-outline-variant flex justify-between items-center px-margin-mobile md:px-margin-desktop py-6 transition-all duration-300">

            <!-- LOGO -->
            <?php
            $custom_logo_id = get_theme_mod('custom_logo');
            $logo_url = '';
            if ($custom_logo_id) {
                $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
            }
            ?>
            <?php if ($logo_url): ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img alt="<?php bloginfo('name'); ?>" class="h-10 w-auto" src="<?php echo esc_url($logo_url); ?>" />
                </a>
            <?php else: ?>
                <a href="<?php echo esc_url(home_url('/')); ?>"
                    class="font-headline-md text-headline-md font-black text-on-surface uppercase tracking-tight no-underline">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>

            <!-- DESKTOP NAV -->
            <div class="hidden lg:flex gap-6 xl:gap-8 items-center">
                <?php if (!empty($header_menu_tree)): ?>
                    <?php foreach ($header_menu_tree as $item): ?>
                        <?php if (empty($item->children)): ?>
                            <!-- Simple links -->
                            <a class="font-label-caps text-label-caps text-on-surface hover:text-primary transition-colors duration-300 pb-1"
                                href="<?php echo esc_url($item->url); ?>">
                                <?php echo esc_html($item->title); ?>
                            </a>
                        <?php else: ?>
                            <?php
                            // Determine if mega menu (if child has children)
                            $is_mega = false;
                            foreach ($item->children as $child) {
                                if (!empty($child->children)) {
                                    $is_mega = true;
                                    break;
                                }
                            }
                            ?>
                            <?php if (!$is_mega): ?>
                                <!-- Standard Dropdown -->
                                <?php
                                $panel_width_class = (strtolower($item->title) === 'capabilities') ? 'w-72' : 'w-64';
                                ?>
                                <div class="relative group py-2">
                                    <a href="<?php echo esc_url($item->url); ?>"
                                        class="font-label-caps text-label-caps text-on-surface hover:text-primary transition-colors duration-300 flex items-center gap-1 focus:outline-none py-1">
                                        <?php echo esc_html($item->title); ?>
                                        <span
                                            class="material-symbols-outlined text-[16px] transition-transform duration-300 group-hover:rotate-180">expand_more</span>
                                    </a>
                                    <div
                                        class="absolute left-0 top-full pt-2 <?php echo esc_attr($panel_width_class); ?> opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-300 z-50">
                                        <div
                                            class="bg-surface-container/95 backdrop-blur-md border border-outline-variant/30 py-2 shadow-2xl rounded-xl">
                                            <?php foreach ($item->children as $child): ?>
                                                <a class="block px-4 py-2.5 text-sm font-label-caps text-on-surface hover:bg-primary/10 hover:text-primary transition-colors duration-200"
                                                    href="<?php echo esc_url($child->url); ?>">
                                                    <?php echo esc_html($child->title); ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Mega Dropdown -->
                                <div class="relative group py-2">
                                    <button
                                        class="font-label-caps text-label-caps text-on-surface hover:text-primary transition-colors duration-300 flex items-center gap-1 focus:outline-none py-1">
                                        <?php echo esc_html($item->title); ?>
                                        <span
                                            class="material-symbols-outlined text-[16px] transition-transform duration-300 group-hover:rotate-180">expand_more</span>
                                    </button>
                                    <div
                                        class="absolute left-1/2 -translate-x-1/2 top-full pt-2 w-[860px] opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-300 z-50">
                                        <div
                                            class="bg-surface-container/95 backdrop-blur-md border border-outline-variant/30 p-6 shadow-2xl rounded-2xl grid grid-cols-3 gap-6">
                                            <?php foreach ($item->children as $child): ?>
                                                <div>
                                                    <div
                                                        class="font-label-caps text-xs text-primary border-b border-outline-variant/30 pb-2 mb-3 tracking-widest font-bold">
                                                        <?php echo esc_html($child->title); ?>
                                                    </div>
                                                    <div class="flex flex-col gap-2">
                                                        <?php foreach ($child->children as $grandchild): ?>
                                                            <a class="block text-sm font-label-caps text-on-surface hover:text-primary transition-colors duration-200 whitespace-nowrap"
                                                                href="<?php echo esc_url($grandchild->url); ?>">
                                                                <?php echo esc_html($grandchild->title); ?>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- RIGHT AREA -->
            <div class="flex items-center gap-4">
                <a href="<?php echo esc_url($cta_link); ?>"
                    class="orange-red-gradient text-white px-5 py-2.5 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hover:brightness-110 text-sm">
                    <?php echo esc_html($cta_text); ?>
                </a>

                <!-- Hamburger button for mobile/tablet -->
                <button id="mobile-menu-toggle"
                    class="lg:hidden text-on-surface hover:text-primary transition-colors focus:outline-none p-1 flex items-center justify-center"
                    aria-label="Toggle mobile menu">
                    <span class="material-symbols-outlined text-3xl">menu</span>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Backdrop -->
        <div id="mobile-menu-backdrop"
            class="fixed inset-0 z-30 bg-black/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden">
        </div>

        <!-- Mobile Menu Drawer (Hidden by default, slides in from right) -->
        <div id="mobile-menu-drawer"
            class="fixed inset-y-0 right-0 z-40 w-full max-w-sm bg-surface-container/98 backdrop-blur-xl border-l border-outline-variant/30 transform translate-x-full transition-transform duration-300 ease-in-out lg:hidden flex flex-col pt-24 px-6 pb-8 overflow-y-auto shadow-2xl">
            <div class="flex flex-col gap-5 mt-4">

                <?php if (!empty($header_menu_tree)): ?>
                    <?php foreach ($header_menu_tree as $lvl1): ?>
                        <?php if (empty($lvl1->children)): ?>
                            <!-- Level 1 Link (No children) -->
                            <a class="mobile-nav-link font-label-caps text-base text-on-surface hover:text-primary transition-colors py-3 border-b border-outline-variant/10"
                                href="<?php echo esc_url($lvl1->url); ?>">
                                <?php echo esc_html($lvl1->title); ?>
                            </a>
                        <?php else: ?>
                            <!-- Level 1 Dropdown / Accordion -->
                            <div>
                                <button
                                    class="w-full flex justify-between items-center font-label-caps text-base text-on-surface hover:text-primary transition-colors py-3 border-b border-outline-variant/10 focus:outline-none"
                                    onclick="toggleMobileDropdown('mobile-dropdown-<?php echo esc_attr($lvl1->ID); ?>')">
                                    <?php echo esc_html($lvl1->title); ?>
                                    <span id="mobile-dropdown-<?php echo esc_attr($lvl1->ID); ?>-arrow"
                                        class="material-symbols-outlined text-xl transition-transform duration-300">expand_more</span>
                                </button>
                                <div id="mobile-dropdown-<?php echo esc_attr($lvl1->ID); ?>"
                                    class="hidden flex-col pl-4 mt-2 gap-3 transition-all duration-300">
                                    <?php foreach ($lvl1->children as $lvl2): ?>
                                        <?php if (empty($lvl2->children)): ?>
                                            <!-- Level 2 Link (No children) -->
                                            <a class="mobile-nav-link font-label-caps text-sm text-secondary hover:text-primary transition-colors py-1.5"
                                                href="<?php echo esc_url($lvl2->url); ?>">
                                                <?php echo esc_html($lvl2->title); ?>
                                            </a>
                                        <?php else: ?>
                                            <!-- Level 2 Accordion (Has children, e.g. Products/Services columns in Mega Menu) -->
                                            <div>
                                                <button
                                                    class="w-full flex justify-between items-center font-label-caps text-sm text-secondary hover:text-primary transition-colors py-2 focus:outline-none"
                                                    onclick="toggleMobileDropdown('mobile-dropdown-<?php echo esc_attr($lvl2->ID); ?>')">
                                                    <?php echo esc_html($lvl2->title); ?>
                                                    <span id="mobile-dropdown-<?php echo esc_attr($lvl2->ID); ?>-arrow"
                                                        class="material-symbols-outlined text-base transition-transform duration-300">expand_more</span>
                                                </button>
                                                <div id="mobile-dropdown-<?php echo esc_attr($lvl2->ID); ?>"
                                                    class="hidden flex-col pl-3 mt-1 gap-2 border-l border-outline-variant/20">
                                                    <?php foreach ($lvl2->children as $lvl3): ?>
                                                        <!-- Level 3 Link -->
                                                        <a class="mobile-nav-link font-label-caps text-xs text-secondary hover:text-primary transition-colors py-1"
                                                            href="<?php echo esc_url($lvl3->url); ?>">
                                                            <?php echo esc_html($lvl3->title); ?>
                                                        </a>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="mt-6 pt-4 border-t border-outline-variant/30">
                    <a href="<?php echo esc_url($cta_link); ?>"
                        class="orange-red-gradient text-white block text-center py-3 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 text-sm">
                        <?php echo esc_html($cta_text); ?>
                    </a>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Micro-interactions and effects for sticky header
                const navHeader = document.getElementById('site-navigation-two');
                if (navHeader) {
                    window.addEventListener('scroll', () => {
                        if (window.scrollY > 50) {
                            navHeader.classList.add('py-4');
                            navHeader.classList.remove('py-6');
                        } else {
                            navHeader.classList.add('py-6');
                            navHeader.classList.remove('py-4');
                        }
                    });
                }

                // Mobile Menu Functionality
                const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
                const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
                const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');

                if (mobileMenuToggle && mobileMenuDrawer && mobileMenuBackdrop) {
                    function openMobileMenu() {
                        mobileMenuDrawer.classList.remove('translate-x-full');
                        mobileMenuBackdrop.classList.remove('opacity-0', 'pointer-events-none');
                        mobileMenuBackdrop.classList.add('opacity-100', 'pointer-events-auto');
                        const iconSpan = mobileMenuToggle.querySelector('span');
                        if (iconSpan) iconSpan.textContent = 'close';
                    }

                    function closeMobileMenu() {
                        mobileMenuDrawer.classList.add('translate-x-full');
                        mobileMenuBackdrop.classList.add('opacity-0', 'pointer-events-none');
                        mobileMenuBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
                        const iconSpan = mobileMenuToggle.querySelector('span');
                        if (iconSpan) iconSpan.textContent = 'menu';
                    }

                    mobileMenuToggle.addEventListener('click', () => {
                        const isOpen = !mobileMenuDrawer.classList.contains('translate-x-full');
                        if (isOpen) {
                            closeMobileMenu();
                        } else {
                            openMobileMenu();
                        }
                    });

                    mobileMenuBackdrop.addEventListener('click', closeMobileMenu);

                    // Close mobile menu when nav links are clicked
                    document.querySelectorAll('.mobile-nav-link').forEach(link => {
                        if (link.tagName.toLowerCase() === 'a') {
                            link.addEventListener('click', closeMobileMenu);
                        }
                    });
                }

                // Mobile dropdown accordion toggler
                window.toggleMobileDropdown = function (id) {
                    const dropdown = document.getElementById(id);
                    const arrow = document.getElementById(id + '-arrow');
                    if (dropdown) {
                        if (dropdown.classList.contains('hidden')) {
                            dropdown.classList.remove('hidden');
                            dropdown.classList.add('flex');
                            if (arrow) arrow.classList.add('rotate-180');
                        } else {
                            dropdown.classList.remove('flex');
                            dropdown.classList.add('hidden');
                            if (arrow) arrow.classList.remove('rotate-180');
                        }
                    }
                };
            });
        </script>
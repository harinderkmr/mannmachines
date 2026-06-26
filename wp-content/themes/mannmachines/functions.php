<?php

/**
 * MannMachines functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package MannMachines
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function mannmachines_setup()
{

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	add_theme_support('custom-logo', [
		'height' => 80,
		'width' => 300,
		'flex-height' => true,
		'flex-width' => true,
	]);
}
add_action('after_setup_theme', 'mannmachines_setup');

function mannmachines_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'mannmachines'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'mannmachines'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'mannmachines_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function mannmachines_scripts()
{
	wp_enqueue_style('mannmachines-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('mannmachines-style', 'rtl', 'replace');

	wp_enqueue_script('mannmachines-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'mannmachines_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

// ----------------------------------------------------------------------------------------------------------------------------------------------------------
add_action('wp_enqueue_scripts', function () {

	wp_enqueue_style(
		'local-fonts',
		get_template_directory_uri() . '/assets/css/fonts.css',
		[],
		filemtime(get_template_directory() . '/assets/css/fonts.css')
	);

	wp_enqueue_style(
		'home-page',
		get_template_directory_uri() . '/assets/css/home-page.css',
		[],
		filemtime(get_template_directory() . '/assets/css/home-page.css')
	);
	wp_enqueue_style(
		'custom',
		get_template_directory_uri() . '/assets/css/custom.css',
		[],
		filemtime(get_template_directory() . '/assets/css/custom.css')
	);
	//wp_enqueue_style('bootstrap', "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap-grid.min.css");
	//wp_enqueue_style('bootstrap-icons', "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css");

	wp_enqueue_script('home-page', get_template_directory_uri() . '/assets/js/home-page.js', [], null, true);
	wp_enqueue_script('tailwind-cdn', get_template_directory_uri() . '/assets/js/tailwind.js', [], null, false);
	wp_enqueue_script(
		'custom-theme',
		get_template_directory_uri() . '/assets/js/custom-theme.js',
		[],
		filemtime(get_template_directory() . '/assets/js/custom-theme.js'),
		true
	);
	// wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js', [], null, true);
});

function mm_theme_setup()
{

	register_nav_menus([
		'primary' => 'Primary Menu',
		'footer' => 'Footer Menu'
	]);
}

add_action(
	'after_setup_theme',
	'mm_theme_setup'
);



if (function_exists('acf_add_options_page')) {

	acf_add_options_page();
}

// Save ACF fields to JSON
add_filter('acf/settings/save_json', function($path) {
	return get_stylesheet_directory() . '/acf-json';
});

// Load ACF fields from JSON
add_filter('acf/settings/load_json', function($paths) {
	unset($paths[0]); // remove default path
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
});

// Programmatic ACF registrations are disabled to allow editing fields in the ACF plugin UI.
// The fields are synced and loaded automatically via the local JSON files in the /acf-json directory.
/*
if (function_exists('acf_add_local_field_group')) {
	require get_template_directory() . '/inc/acf-fields.php';
}
*/


/**
 * Append menu arrow icon for items with children.
 */
function mannmachines_add_menu_arrows($item_output, $item, $depth, $args)
{
	if (in_array('menu-item-has-children', $item->classes)) {
		$arrow = '<span class="material-symbols-outlined text-[16px] transition-transform duration-300 group-hover:rotate-180">expand_more</span>';
		$item_output = str_replace('</a>', $arrow . '</a>', $item_output);
	}
	return $item_output;
}
add_filter('walker_nav_menu_start_el', 'mannmachines_add_menu_arrows', 10, 4);

/**
 * Disable Contact Form 7 automatic paragraph formatting (wpcf7_autop)
 */
add_filter('wpcf7_autop_or_not', '__return_false');




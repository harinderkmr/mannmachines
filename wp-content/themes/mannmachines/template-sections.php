<?php
/**
 * Template Name: Page with Sections
 *
 * @package MannMachines
 */

get_header('two');

if (have_rows('page_sections')):

	while (have_rows('page_sections')):
		the_row();

		get_template_part('template-parts/sections/' . get_row_layout());
	endwhile;

else:
	// Fallback to standard page content if no sections are configured
	?>
	<main id="primary" class="site-main">
		<?php
		while (have_posts()):
			the_post();

			get_template_part('template-parts/content', 'page');

			if (comments_open() || get_comments_number()):
				comments_template();
			endif;

		endwhile;
		?>
	</main>
	<?php
endif;

get_footer();

<?php
/**
 * Template part for displaying the Inner Page Hero section layout
 *
 * @package MannMachines
 */

$bg_image_field = get_sub_field('bg_image');
$bg_image_url = !empty($bg_image_field) ? $bg_image_field['url'] : get_template_directory_uri() . '/assets/images/hero.jpg';
$bg_image_alt = !empty($bg_image_field) ? ($bg_image_field['alt'] ? $bg_image_field['alt'] : get_the_title()) : 'Inner Hero Background';

$title = get_sub_field('title');
$description = get_sub_field('description');

if (empty($title)) {
	$title = get_the_title();
}
if (empty($description)) {
	$description = 'Exploring the engineering excellence and technical infrastructure behind Mann Hydraulics.';
}
?>

<section
	class="relative h-[50vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-24 overflow-hidden">
	<div class="absolute inset-0 z-0">
		<img class="w-full h-full object-cover opacity-40 mix-blend-luminosity" src="<?= esc_url($bg_image_url); ?>"
			alt="<?= esc_attr($bg_image_alt); ?>" />
		<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
	</div>
	<div class="relative z-20 max-w-4xl w-full">
		<nav
			class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-4">
			<a class="hover:text-primary transition-colors no-underline text-on-surface"
				href="<?= esc_url(home_url('/')); ?>">Home</a>
			<span>&gt;</span>
			<span class="text-primary"><?= the_title(); ?></span>
		</nav>
		<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
			<span class="text-[#ef7201]"><?= esc_html($title); ?></span>
		</h1>
		<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6"
			style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
			<?= esc_html($description); ?>
		</p>
	</div>
</section>
<?php
/**
 * Template part for Service Hero Section layout
 *
 * @package MannMachines
 */

$bg_image_field = get_sub_field('bg_image');
$bg_image_url = !empty($bg_image_field) ? (is_array($bg_image_field) ? $bg_image_field['url'] : $bg_image_field) : get_template_directory_uri() . '/assets/images/hero-hydraulic-cylinders.png';
$bg_image_alt = !empty($bg_image_field) && is_array($bg_image_field) && !empty($bg_image_field['alt']) ? $bg_image_field['alt'] : get_the_title();

$title = get_sub_field('title');
if (empty($title)) {
	$title = get_the_title();
}

$description = get_sub_field('description');

$parent_label = get_sub_field('parent_label');
if (empty($parent_label)) {
	$parent_label = 'Services';
}

$parent_link = get_sub_field('parent_link');
if (empty($parent_link)) {
	$parent_link = home_url('/#capabilities');
}
?>

<section class="relative h-[50vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-24 overflow-hidden bg-background">
	<?php if (!empty($bg_image_url)): ?>
		<div class="absolute inset-0 z-0">
			<img class="w-full h-full object-cover opacity-40 mix-blend-luminosity" src="<?= esc_url($bg_image_url); ?>" alt="<?= esc_attr($bg_image_alt); ?>" />
			<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
		</div>
	<?php endif; ?>
	<div class="relative z-20 max-w-4xl w-full">
		<nav class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-4">
			<a class="hover:text-primary transition-colors no-underline text-on-surface-variant" href="<?= esc_url(home_url('/')); ?>">Home</a>
			<span>&gt;</span>
			<?php if (!empty($parent_link) && !empty($parent_label)): ?>
				<a class="hover:text-primary transition-colors no-underline text-on-surface-variant" href="<?= esc_url($parent_link); ?>"><?= esc_html($parent_label); ?></a>
				<span>&gt;</span>
			<?php endif; ?>
			<span class="text-primary"><?= esc_html($title); ?></span>
		</nav>
		<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
			<span class="text-[#ef7201]"><?= esc_html($title); ?></span>
		</h1>
		<?php if (!empty($description)): ?>
			<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6" style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
				<?= esc_html($description); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

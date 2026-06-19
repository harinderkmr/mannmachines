<?php
/**
 * Template part for displaying the Hiring section layout
 *
 * @package MannMachines
 */

$title            = get_sub_field('title');
$description      = get_sub_field('description');
$primary_button   = get_sub_field('primary_button');
$secondary_button = get_sub_field('secondary_button');

if (empty($title)) {
	$title = 'We Are Hiring CNC Operators';
}
if (empty($description)) {
	$description = 'Join our team of precision engineers and work with industry-leading machinery in a high-performance environment. We value expertise, dedication, and precision.';
}
?>

<section class="orange-red-gradient text-white py-section-padding px-margin-mobile md:px-margin-desktop diagonal-bg text-center relative overflow-hidden font-body-md">
	<div class="max-w-[1280px] mx-auto w-full pt-12">
		<h2 class="font-display-lg text-[40px] md:text-[64px] uppercase mb-8 tracking-tighter">
			<?= esc_html($title); ?>
		</h2>
		<p class="font-body-lg text-body-lg mb-12 max-w-2xl mx-auto opacity-90 leading-relaxed">
			<?= esc_html($description); ?>
		</p>
		<div class="flex flex-col sm:flex-row justify-center items-center gap-6">
			<?php if ($primary_button): ?>
				<a href="<?= esc_url($primary_button['url']); ?>" target="<?= esc_attr($primary_button['target'] ? $primary_button['target'] : '_self'); ?>" class="btn-hero-org text-white px-8 py-4 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hover:brightness-110 no-underline text-base inline-block">
					<?= esc_html($primary_button['title']); ?>
				</a>
			<?php else: ?>
				<a href="#" class="btn-hero-org text-white px-8 py-4 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hover:brightness-110 no-underline text-base inline-block">
					Apply Now
				</a>
			<?php endif; ?>

			<?php if ($secondary_button): ?>
				<a href="<?= esc_url($secondary_button['url']); ?>" target="<?= esc_attr($secondary_button['target'] ? $secondary_button['target'] : '_self'); ?>" class="border-2 border-[#d90429] text-[#d90429] bg-white px-8 py-4 rounded-xl font-bold hover:bg-neutral-50 transition-all duration-200 active:scale-95 no-underline text-base inline-block">
					<?= esc_html($secondary_button['title']); ?>
				</a>
			<?php else: ?>
				<a href="#" class="border-2 border-[#d90429] text-[#d90429] bg-white px-8 py-4 rounded-xl font-bold hover:bg-neutral-50 transition-all duration-200 active:scale-95 no-underline text-base inline-block">
					View Careers
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

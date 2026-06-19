<?php
/**
 * Template part for displaying the quality & certifications section layout using Tailwind
 *
 * @package MannMachines
 */

$subtitle = get_sub_field('subtitle');
$title = get_sub_field('title');
$desc = get_sub_field('description');
$image = get_sub_field('image');
$cmm_val = get_sub_field('cmm_value');
$cmm_lbl = get_sub_field('cmm_label');
$features = get_sub_field('features');
$btn = get_sub_field('button');
?>

<section class="bg-background py-section-padding px-margin-mobile md:px-margin-desktop overflow-hidden border-bottom">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg items-center">
		<!-- Left Side: Image and precision badge -->
		<div class="lg:col-span-6 relative p-4 md:p-8">
			<div class="absolute top-2 left-2 w-40 h-40 border-l-4 border-t-4 border-[#ef7201] z-10"></div>

			<?php if ($image): ?>
				<img class="w-full h-auto object-cover relative z-20" src="<?= esc_url($image['url']); ?>"
					alt="<?= esc_attr($image['alt'] ? $image['alt'] : 'Inspection Quality Assurance'); ?>" />
			<?php endif; ?>

			<!-- CMM precision badge -->
			<?php if ($cmm_val): ?>
				<div class="absolute bottom-2 right-2 orange-red-gradient p-4 md:p-6 lg:p-8 z-30">
					<span class="font-stat-lg text-3xl md:text-5xl lg:text-stat-lg text-white block leading-none"><?= esc_html($cmm_val); ?></span>
					<?php if ($cmm_lbl): ?>
						<span
							class="font-label-caps text-label-caps text-white/70 block uppercase mt-2"><?= esc_html($cmm_lbl); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Right Side: Text details and features -->
		<div class="lg:col-span-6 text-white">
			<?php if ($subtitle): ?>
				<span
					class="font-label-caps text-label-caps text-primary-container block mb-4"><?= esc_html($subtitle); ?></span>
			<?php endif; ?>

			<?php if ($title): ?>
				<h2 class="font-headline-lg text-headline-lg-mobile md:text-4xl lg:text-headline-lg uppercase mb-6 md:mb-8 leading-tight"><?= esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if ($desc): ?>
				<div class="font-body-lg text-body-md md:text-body-lg text-tertiary mb-6 md:mb-10">
					<?= wp_kses_post($desc); ?>
				</div>
			<?php endif; ?>

			<!-- Features sub-grid -->
			<?php if (!empty($features)): ?>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 md:gap-8 mb-8 md:mb-12">
					<?php foreach ($features as $feat): ?>
						<div class="flex items-start gap-4">
							<?php if (!empty($feat['icon'])): ?>
								<span
									class="material-symbols-outlined text-primary-container text-3xl"><?= esc_html($feat['icon']); ?></span>
							<?php endif; ?>
							<div>
								<h4 class="font-headline-md text-headline-md uppercase mb-2"><?= esc_html($feat['title']); ?>
								</h4>
								<p class="text-tertiary text-sm"><?= esc_html($feat['description']); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Action Button -->
			<?php if ($btn): ?>
				<a href="<?= esc_url($btn['url']); ?>"
					class="btn-hero-org inline-block transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hover:brightness-110 text-decoration-none">
					<?= esc_html($btn['title']); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
/**
 * Template part for displaying the specialized capabilities section layout using Tailwind
 *
 * @package MannMachines
 */

$subtitle = get_sub_field('subtitle');
$title = get_sub_field('title');
$l_icon = get_sub_field('large_service_icon');
$l_title = get_sub_field('large_service_title');
$l_desc = get_sub_field('large_service_description');
$l_link = get_sub_field('large_service_link');
$services = get_sub_field('services');
?>

<section class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop">
	<div class="mb-stack-lg flex justify-between items-end">
		<div>
			<?php if ($subtitle): ?>
				<span class="font-label-caps text-label-caps text-[#ef7201] block mb-2"><?= esc_html($subtitle); ?></span>
			<?php endif; ?>
			<?php if ($title): ?>
				<h2 class="font-headline-lg text-headline-lg-mobile  lg:text-headline-lg uppercase m-0">
					<?= esc_html($title); ?>
				</h2>
			<?php endif; ?>
		</div>
		<div class="hidden md:block w-1/3 h-[2px] bg-outline-variant mb-4"></div>
	</div>

	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
		<!-- Large Card -->
		<div
			class="sm:col-span-2 lg:col-span-2 lg:row-span-2 bg-surface-container border border-outline-variant p-6 sm:p-8 lg:p-12 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300 flex flex-col justify-between">
			<div>
				<?php if ($l_icon): ?>
					<span
						class="material-symbols-outlined text-primary-container text-5xl md:text-6xl mb-8 group-hover:text-white block"><?= esc_html($l_icon); ?></span>
				<?php endif; ?>
				<h3 class="font-headline-lg text-headline-lg uppercase mb-6"><?= esc_html($l_title); ?></h3>
				<p class="font-body-lg text-body-lg text-tertiary group-hover:text-white max-w-lg">
					<?= esc_html($l_desc); ?>
				</p>
			</div>

			<?php if ($l_link): ?>
				<div class="flex justify-end opacity-0 group-hover:opacity-100 transition-opacity mt-4">
					<a href="<?= esc_url($l_link['url']); ?>" class="text-white text-decoration-none">
						<span class="material-symbols-outlined text-4xl">arrow_outward</span>
					</a>
				</div>
			<?php endif; ?>
		</div>

		<!-- Standard Cards -->
		<?php if (!empty($services)): ?>
			<?php foreach ($services as $service): ?>
				<div
					class="bg-surface-container border border-outline-variant p-6 sm:p-8 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300">
					<?php if (!empty($service['icon'])): ?>
						<span
							class="material-symbols-outlined text-primary-container text-4xl mb-6 group-hover:text-white block"><?= esc_html($service['icon']); ?></span>
					<?php endif; ?>
					<h3 class="font-headline-md text-headline-md uppercase mb-4"><?= esc_html($service['title']); ?>
					</h3>
					<p class="font-body-md text-body-md text-tertiary group-hover:text-white">
						<?= esc_html($service['description']); ?>
					</p>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>
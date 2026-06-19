<?php
/**
 * Template part for Service Highlight Box layout (e.g. Seal kits statement highlight)
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'dark';
$text = get_sub_field('text');

if (!empty($text)):
	?>
	<?php if ($style_mode === 'dark'): ?>
		<section class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop pt-0 pb-0">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="p-8 bg-surface-container border border-outline-variant/30 relative overflow-hidden group shadow-xl">
					<div class="absolute left-0 top-0 w-1.5 h-full bg-gradient-to-b from-[#d90429] to-[#ef7201]"></div>
					<p class="font-body-lg text-body-lg text-tertiary leading-relaxed">
						<?= wp_kses_post($text); ?>
					</p>
				</div>
			</div>
		</section>
	<?php else: // light mode ?>
		<section class="bg-white py-section-padding px-margin-mobile md:px-margin-desktop pt-0 pb-0 text-black">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="p-8 bg-[#f7f9fb] border border-neutral-200 relative overflow-hidden group shadow-sm">
					<div class="absolute left-0 top-0 w-1.5 h-full orange-red-gradient"></div>
					<p class="font-body-lg text-body-lg text-neutral-700 leading-relaxed font-medium">
						<?= wp_kses_post($text); ?>
					</p>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
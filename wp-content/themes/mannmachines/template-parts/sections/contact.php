<?php
/**
 * Template part for displaying the contact section layout using Tailwind
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$phone = get_sub_field('phone');
$email = get_sub_field('email');
$address = get_sub_field('address');
$shortcode = get_sub_field('form_shortcode');
?>

<section
	class="orange-red-gradient text-white py-section-padding px-margin-mobile md:px-margin-desktop diagonal-bg border-bottom">
	<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg pt-12">
		<!-- Left Side: Address Details -->
		<div>
			<?php if ($title): ?>
				<h2 class="font-display-lg text-[48px] md:text-[64px] uppercase mb-8"><?= esc_html($title); ?></h2>
				<?php endif; ?>

				<div class="space-y-4 font-body-lg">
					<?php if ($phone): ?>
						<div class="flex items-center gap-4">
							<span class="material-symbols-outlined">call</span>
							<span><?= esc_html($phone); ?></span>
						</div>
					<?php endif; ?>

					<?php if ($email): ?>
						<div class="flex items-center gap-4">
							<span class="material-symbols-outlined">mail</span>
							<a href="mailto:<?= esc_attr($email); ?>"
								class="text-white hover:text-white/80"><?= esc_html($email); ?></a>
						</div>
					<?php endif; ?>

					<?php if ($address): ?>
						<div class="flex items-center gap-4">
							<span class="material-symbols-outlined">location_on</span>
							<span><?= esc_html($address); ?></span>
						</div>
					<?php endif; ?>
				</div>
		</div>

		<!-- Right Side: Contact Form -->
		<div class="bg-black/20 p-8 backdrop-blur-sm border border-white/20">
			<?php if (!empty($shortcode)): ?>
				<div class="wp-form-container">
					<?= do_shortcode($shortcode); ?>
				</div>
			<?php else: ?>
				<!-- Fallback form matching original HTML design exactly -->
				<form class="space-y-6">
					<div>
						<label class="font-label-caps text-label-caps block mb-2">FULL NAME</label>
						<input
							class="w-full bg-transparent border-b border-white/40 focus:border-white focus:ring-0 text-white p-2 outline-none"
							type="text" required />
					</div>
					<div>
						<label class="font-label-caps text-label-caps block mb-2">COMPANY / INDUSTRY</label>
						<input
							class="w-full bg-transparent border-b border-white/40 focus:border-white focus:ring-0 text-white p-2 outline-none"
							type="text" />
					</div>
					<div>
						<label class="font-label-caps text-label-caps block mb-2">TECHNICAL REQUIREMENTS</label>
						<textarea
							class="w-full bg-transparent border-b border-white/40 focus:border-white focus:ring-0 text-white p-2 h-32 outline-none resize-none"
							required></textarea>
					</div>
					<button
						class="w-full bg-white text-[#d90429] py-4 rounded-xl font-bold hover:bg-neutral-50 transition-all duration-200 active:scale-95 shadow-md border-0"
						type="submit">Submit Inquiry</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
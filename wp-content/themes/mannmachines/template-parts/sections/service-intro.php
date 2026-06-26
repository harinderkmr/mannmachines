<?php
/**
 * Template part for Service Intro Section layout
 *
 * @package MannMachines
 */

$title = get_sub_field('sec1_title');
$subtitle = get_sub_field('sec1_subtitle');
$style_mode = get_sub_field('style_mode');
if (empty($style_mode)) {
	$style_mode = 'light';
}

$paragraphs = [];
$acf_paragraphs = get_sub_field('sec1_paragraphs');
if (!empty($acf_paragraphs) && is_array($acf_paragraphs)) {
	foreach ($acf_paragraphs as $row) {
		if (!empty($row['paragraph'])) {
			$paragraphs[] = $row['paragraph'];
		}
	}
}

$img1 = get_sub_field('sec1_image_1');
$img1_url = is_array($img1) ? $img1['url'] : $img1;
$img1_alt = is_array($img1) && !empty($img1['alt']) ? $img1['alt'] : 'Service Intro Image 1';
$img1_caption = get_sub_field('sec1_image_1_caption');

$img2 = get_sub_field('sec1_image_2');
$img2_url = is_array($img2) ? $img2['url'] : $img2;
$img2_alt = is_array($img2) && !empty($img2['alt']) ? $img2['alt'] : 'Service Intro Image 2';
$img2_caption = get_sub_field('sec1_image_2_caption');

$has_content = !empty($title) || !empty($subtitle) || !empty($paragraphs) || !empty($img1_url) || !empty($img2_url);
if ($has_content):
	?>
	<?php if ($style_mode === 'light'): ?>
		<section class="pb-8 bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="flex items-stretch gap-6 mb-8">
					<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
					<div>
						<?php if (!empty($title)): ?>
							<h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight">
								<?= esc_html($title); ?>
							</h2>
						<?php endif; ?>
						<?php if (!empty($subtitle)): ?>
							<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
								<?= esc_html($subtitle); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
				<div>
					<?php if (!empty($paragraphs)): ?>
						<div class="font-body-lg text-body-lg text-surface-container-highest mb-8 leading-relaxed">
							<?php foreach ($paragraphs as $index => $para): ?>
								<p class="mb-6">
									<?= wp_kses_post($para); ?>
								</p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if (!empty($img1_url) || !empty($img2_url)): ?>
						<!-- Double Side-by-Side Images Grid -->
						<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 mb-0">
							<?php if (!empty($img1_url)): ?>
								<div class="flex flex-col">
									<img class="w-full border border-neutral-200 grayscale hover:grayscale-0 transition-all duration-500 aspect-[4/3] object-cover"
										src="<?= esc_url($img1_url); ?>" alt="<?= esc_attr($img1_alt); ?>" />
									<?php if (!empty($img1_caption)): ?>
										<p class="font-label-caps text-[10px] mt-2 text-neutral-500 uppercase tracking-widest text-center">
											<?= esc_html($img1_caption); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<?php if (!empty($img2_url)): ?>
								<div class="flex flex-col">
									<img class="w-full border border-neutral-200 grayscale hover:grayscale-0 transition-all duration-500 aspect-[4/3] object-cover"
										src="<?= esc_url($img2_url); ?>" alt="<?= esc_attr($img2_alt); ?>" />
									<?php if (!empty($img2_caption)): ?>
										<p class="font-label-caps text-[10px] mt-2 text-neutral-500 uppercase tracking-widest text-center">
											<?= esc_html($img2_caption); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php else: // dark mode ?>
		<section
			class="bg-surface text-white py-section-padding px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="flex items-stretch gap-6 mb-8">
					<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
					<div>
						<?php if (!empty($title)): ?>
							<h2
								class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase text-white leading-tight">
								<?= esc_html($title); ?>
							</h2>
						<?php endif; ?>
						<?php if (!empty($subtitle)): ?>
							<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
								<?= esc_html($subtitle); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
				<div>
					<?php if (!empty($paragraphs)): ?>
						<div class="font-body-lg text-body-lg text-tertiary mb-8 leading-relaxed">
							<?php foreach ($paragraphs as $index => $para): ?>
								<p class="mb-6">
									<?= wp_kses_post($para); ?>
								</p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if (!empty($img1_url) || !empty($img2_url)): ?>
						<!-- Double Side-by-Side Images Grid -->
						<div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
							<?php if (!empty($img1_url)): ?>
								<div
									class="flex flex-col border border-outline-variant/30 p-3 bg-surface-container rounded-2xl relative group overflow-hidden shadow-2xl">
									<div class="absolute top-0 left-0 w-1.5 h-full bg-[#ef7201]"></div>
									<img class="w-full object-cover rounded-xl grayscale group-hover:grayscale-0 transition-all duration-500 aspect-[4/3]"
										src="<?= esc_url($img1_url); ?>" alt="<?= esc_attr($img1_alt); ?>" />
									<?php if (!empty($img1_caption)): ?>
										<p class="font-label-caps text-[10px] mt-3 text-neutral-500 uppercase tracking-widest text-center">
											<?= esc_html($img1_caption); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<?php if (!empty($img2_url)): ?>
								<div
									class="flex flex-col border border-outline-variant/30 p-3 bg-surface-container rounded-2xl relative group overflow-hidden shadow-2xl">
									<div class="absolute top-0 right-0 w-1.5 h-full bg-[#d90429]"></div>
									<img class="w-full object-cover rounded-xl grayscale group-hover:grayscale-0 transition-all duration-500 aspect-[4/3]"
										src="<?= esc_url($img2_url); ?>" alt="<?= esc_attr($img2_alt); ?>" />
									<?php if (!empty($img2_caption)): ?>
										<p class="font-label-caps text-[10px] mt-3 text-neutral-500 uppercase tracking-widest text-center">
											<?= esc_html($img2_caption); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
<?php
/**
 * Template part for Global Developments Slider Section layout
 *
 * @package MannMachines
 */

$title_override = get_sub_field('title_override');
$subtitle_override = get_sub_field('subtitle_override');

$title = !empty($title_override) ? $title_override : get_field('global_developments_title', 'option');
if (empty($title)) {
	$title = 'LATEST DEVELOPMENTS';
}

$subtitle = !empty($subtitle_override) ? $subtitle_override : get_field('global_developments_subtitle', 'option');
if (empty($subtitle)) {
	$subtitle = 'New Machinery & Infrastructure Upgrades';
}

$acf_devs_list = get_field('global_developments_list', 'option');
$developments_list = [];

if (!empty($acf_devs_list) && is_array($acf_devs_list)) {
	foreach ($acf_devs_list as $row) {
		$img = isset($row['image']) ? $row['image'] : null;
		$img_url = '';
		$img_alt = 'Development Machine';
		if (!empty($img)) {
			$img_url = is_array($img) ? $img['url'] : $img;
			$img_alt = is_array($img) && !empty($img['alt']) ? $img['alt'] : 'Development Machine';
		}

		if (!empty($row['description'])) {
			$developments_list[] = [
				'image_url' => $img_url,
				'image_alt' => $img_alt,
				'description' => $row['description']
			];
		}
	}
}

if (!empty($developments_list)):
	?>
	<section
		class="bg-surface-container-lowest text-white py-section-padding px-margin-mobile md:px-margin-desktop grid-pattern">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="flex items-stretch gap-6 mb-12">
				<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
				<div>
					<h2 class="font-headline-md text-headline-md uppercase text-white leading-tight">
						<?= esc_html($title); ?>
					</h2>
					<?php if (!empty($subtitle)): ?>
						<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
							<?= esc_html($subtitle); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<div id="developments-container"
				class="flex gap-12 mb-12 overflow-x-auto scrollbar-none snap-x snap-mandatory scroll-smooth pb-4">
				<?php foreach ($developments_list as $dev): ?>
					<div
						class="w-full lg:w-[calc(50%-24px)] flex-shrink-0 snap-center bg-surface-container border border-outline-variant/30 group overflow-hidden hover:border-[#ef7201]/50 hover:shadow-lg transition-all duration-300">
						<div class="h-80 overflow-hidden relative">
							<?php if (!empty($dev['image_url'])): ?>
								<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-transform duration-500 group-hover:scale-105"
									src="<?= esc_url($dev['image_url']); ?>" alt="<?= esc_attr($dev['image_alt']); ?>" />
							<?php endif; ?>
						</div>
						<div class="p-8">
							<p class="text-tertiary font-body-md mb-6 leading-relaxed">
								<?= wp_kses_post($dev['description']); ?>
							</p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Navigation Controls -->
			<div class="flex justify-center gap-4 mt-12">
				<button id="prev-development"
					class="w-12 h-12 border border-neutral-700 flex items-center justify-center text-white hover:bg-[#d90429] hover:border-transparent transition-all cursor-pointer"
					aria-label="Previous card">
					<span class="material-symbols-outlined">chevron_left</span>
				</button>
				<button id="next-development"
					class="w-12 h-12 border border-neutral-700 flex items-center justify-center text-white hover:bg-[#d90429] hover:border-transparent transition-all cursor-pointer"
					aria-label="Next card">
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
			</div>
		</div>
	</section>
<?php endif; ?>

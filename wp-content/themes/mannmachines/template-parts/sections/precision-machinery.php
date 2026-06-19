<?php
/**
 * Template part for displaying the Precision Machinery Slider section layout
 *
 * @package MannMachines
 */

$title         = get_sub_field('title');
$subtitle      = get_sub_field('subtitle');
$machines_list = get_sub_field('machines_list');

if (empty($title)) {
	$title = 'LATEST DEVELOPMENTS';
}
if (empty($subtitle)) {
	$subtitle = 'New Machinery & Infrastructure Upgrades';
}

if (empty($machines_list)) {
	$machines_list = [
		[
			'tag'         => 'Wire EDM',
			'title'       => 'AG600LH Wire EDM',
			'description' => 'Our AG600LH represents the peak of electrical discharge machining, allowing for ultra-fine tolerances and complex geometries in even the hardest materials.',
			'image_fallback' => '/assets/images/wire_edm.jpg',
			'specs'       => [
				['spec' => 'Submerged Cutting'],
				['spec' => 'High Speed Control'],
				['spec' => 'Auto Threading']
			]
		],
		[
			'tag'         => 'Vertical Machining',
			'title'       => 'VM76R VM Series',
			'description' => 'The VM76R provides immense power and stability for vertical machining operations, specialized for heavy milling in aerospace and defense components.',
			'image_fallback' => '/assets/images/vm_machining.jpg',
			'specs'       => [
				['spec' => 'High Torque Spindle'],
				['spec' => 'Advanced Cooling'],
				['spec' => '4-Axis Capable']
			]
		],
		[
			'tag'         => 'Advanced EDM',
			'title'       => 'Sodick ALN400G',
			'description' => 'Linear motor driven EDM designed for ultra-high precision machining, specialized for aerospace components and defense equipment with extreme tolerances.',
			'image_fallback' => '/assets/images/wire_edm.jpg',
			'specs'       => [
				['spec' => 'Linear Motor'],
				['spec' => 'Micro Machining'],
				['spec' => 'High Stability']
			]
		],
		[
			'tag'         => 'Heavy Machining',
			'title'       => 'VM84R Large VMC',
			'description' => 'Large-capacity vertical machining center providing immense structural rigidity for heavy-duty structural steel components in nuclear energy setups.',
			'image_fallback' => '/assets/images/vm_machining.jpg',
			'specs'       => [
				['spec' => 'Large Capacity'],
				['spec' => 'Heavy Rigidity'],
				['spec' => 'High Torque']
			]
		]
	];
}
?>

<section class="bg-background text-white py-section-padding px-margin-mobile md:px-margin-desktop grid-pattern font-body-md">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="flex items-stretch gap-6 mb-12">
			<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
			<div>
				<h2 class="font-headline-md text-headline-md uppercase text-white leading-tight">
					<?= esc_html($title); ?>
				</h2>
				<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
					<?= esc_html($subtitle); ?>
				</p>
			</div>
		</div>

		<?php if (!empty($machines_list)): ?>
			<div id="developments-container" class="flex gap-12 mb-12 overflow-x-auto scrollbar-none snap-x snap-mandatory scroll-smooth pb-4">
				<?php foreach ($machines_list as $mach): ?>
					<?php
					$mach_img_url = '';
					if (isset($mach['image']) && !empty($mach['image'])) {
						$mach_img_url = $mach['image']['url'];
					} elseif (isset($mach['image_fallback'])) {
						$mach_img_url = get_template_directory_uri() . $mach['image_fallback'];
					}
					$mach_img_alt = isset($mach['image']) && !empty($mach['image']['alt']) ? $mach['image']['alt'] : $mach['title'];
					?>
					<div class="w-full lg:w-[calc(50%-24px)] flex-shrink-0 snap-center bg-surface-container border border-outline-variant/30 group overflow-hidden hover:border-[#ef7201]/50 hover:shadow-lg transition-all duration-300">
						<div class="h-80 overflow-hidden relative">
							<?php if ($mach_img_url): ?>
								<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-transform duration-500 group-hover:scale-105" src="<?= esc_url($mach_img_url); ?>" alt="<?= esc_attr($mach_img_alt); ?>">
							<?php endif; ?>
							<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
							<div class="absolute bottom-6 left-6">
								<span class="bg-[#d90429] px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-white">
									<?= esc_html($mach['tag']); ?>
								</span>
								<h3 class="text-white font-headline-md text-headline-md mt-2"><?= esc_html($mach['title']); ?></h3>
							</div>
						</div>
						<div class="p-8 text-left">
							<p class="text-tertiary font-body-md mb-6 leading-relaxed">
								<?= esc_html($mach['description']); ?>
							</p>
							<?php if (!empty($mach['specs'])): ?>
								<div class="flex flex-wrap gap-3">
									<?php foreach ($mach['specs'] as $spec): ?>
										<span class="px-3 py-1 bg-surface-container-high border border-outline-variant/30 text-[11px] font-bold uppercase tracking-tighter text-tertiary">
											<?= esc_html($spec['spec']); ?>
										</span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Navigation Controls -->
			<div class="flex justify-center gap-4 mt-12">
				<button id="prev-development" type="button" class="w-12 h-12 border border-neutral-700 flex items-center justify-center text-white hover:bg-[#d90429] hover:border-transparent transition-all cursor-pointer" aria-label="Previous machine">
					<span class="material-symbols-outlined">chevron_left</span>
				</button>
				<button id="next-development" type="button" class="w-12 h-12 border border-neutral-700 flex items-center justify-center text-white hover:bg-[#d90429] hover:border-transparent transition-all cursor-pointer" aria-label="Next machine">
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>

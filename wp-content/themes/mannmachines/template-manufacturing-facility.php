<?php
/**
 * Template Name: Manufacturing Facility
 *
 * @package MannMachines
 */

get_header();

// Setup Hero fields (from page's ACF custom fields if configured, with fallbacks matching the design)
$acf_hero_title = get_field('hero_title');
$title = !empty($acf_hero_title) ? $acf_hero_title : 'Manufacturing Facility';

$acf_hero_desc = get_field('hero_description');
$description = !empty($acf_hero_desc) ? $acf_hero_desc : 'State-of-the-Art Precision Machinery & Infrastructure Upgrades.';

$acf_hero_bg = get_field('hero_background');
if (!empty($acf_hero_bg)) {
	$bg_image_url = is_array($acf_hero_bg) ? $acf_hero_bg['url'] : $acf_hero_bg;
	$bg_image_alt = is_array($acf_hero_bg) && !empty($acf_hero_bg['alt']) ? $acf_hero_bg['alt'] : $title;
} else {
	$bg_image_url = get_template_directory_uri() . '/assets/images/hero.jpg';
	$bg_image_alt = 'Inner Hero Background';
}

// Setup static/dynamic machines list
$machines = [];

if (have_rows('machines')) {
	while (have_rows('machines')) {
		the_row();
		$type = get_sub_field('type');
		
		$machine_item = [
			'type' => $type,
		];
		
		if ($type === 'machine') {
			$machine_item['title'] = get_sub_field('title');
			$machine_item['subtitle'] = get_sub_field('subtitle');
			
			$img = get_sub_field('image');
			$machine_item['image'] = is_array($img) ? $img['url'] : $img;
			
			$specs = [];
			if (have_rows('specs')) {
				while (have_rows('specs')) {
					the_row();
					$specs[] = get_sub_field('spec');
				}
			}
			$machine_item['specs'] = $specs;
			
		} elseif ($type === 'detailed_machine') {
			$machine_item['title'] = get_sub_field('title');
			$machine_item['description'] = get_sub_field('description');
			
			$img = get_sub_field('image');
			$machine_item['image'] = is_array($img) ? $img['url'] : $img;
			
			$specs = [];
			if (have_rows('specs')) {
				while (have_rows('specs')) {
					the_row();
					$specs[] = get_sub_field('spec');
				}
			}
			$machine_item['specs'] = $specs;
			
		} elseif ($type === 'double_machine') {
			$machine_item['title'] = get_sub_field('title');
			
			$img = get_sub_field('image');
			$machine_item['image'] = is_array($img) ? $img['url'] : $img;
			
			$machine_item['left_desc'] = get_sub_field('left_desc');
			
			$left_specs = [];
			if (have_rows('left_specs')) {
				while (have_rows('left_specs')) {
					the_row();
					$left_specs[] = get_sub_field('spec');
				}
			}
			$machine_item['left_specs'] = $left_specs;
			
			$machine_item['right_title'] = get_sub_field('right_title');
			$machine_item['right_desc'] = get_sub_field('right_desc');
			
			$right_specs = [];
			if (have_rows('right_specs')) {
				while (have_rows('right_specs')) {
					the_row();
					$right_specs[] = get_sub_field('spec');
				}
			}
			$machine_item['right_specs'] = $right_specs;
			
		} elseif ($type === 'lathes_list') {
			$sections = [];
			if (have_rows('lathes_sections')) {
				while (have_rows('lathes_sections')) {
					the_row();
					$sec_title = get_sub_field('title');
					$items = [];
					if (have_rows('items')) {
						while (have_rows('items')) {
							the_row();
							$items[] = get_sub_field('item');
						}
					}
					$sections[] = [
						'title' => $sec_title,
						'items' => $items
					];
				}
			}
			$machine_item['sections'] = $sections;
			
		} elseif ($type === 'boring_mill') {
			$machine_item['title'] = get_sub_field('title');
			
			$img = get_sub_field('image');
			$machine_item['image'] = is_array($img) ? $img['url'] : $img;
			
			$machine_item['desc'] = get_sub_field('description');
			
			$specs = [];
			if (have_rows('specs')) {
				while (have_rows('specs')) {
					the_row();
					$specs[] = get_sub_field('spec');
				}
			}
			$machine_item['specs'] = $specs;
			
		} elseif ($type === 'surface_grinder') {
			$machine_item['title'] = get_sub_field('title');
			
			$img = get_sub_field('image');
			$machine_item['image'] = is_array($img) ? $img['url'] : $img;
			
			$specs = [];
			if (have_rows('specs')) {
				while (have_rows('specs')) {
					the_row();
					$specs[] = get_sub_field('spec');
				}
			}
			$machine_item['specs'] = $specs;
		}
		
		$machines[] = $machine_item;
	}
}

if (empty($machines)) {
	$machines = [
		[
			'type'     => 'machine',
			'title'    => 'AG600LH Wire EDM',
			'subtitle' => 'Travel X/Y/Z mm(in) X-Axis',
			'image'    => get_template_directory_uri() . '/assets/images/wire_edm_gallery.png',
			'specs'    => [
				'X Axis: 600(23.62)',
				'Z Axis: 500(19.69)',
				'Y Axis: 400(15.75)'
			]
		],
		[
			'type'     => 'machine',
			'title'    => 'VM76R',
			'subtitle' => '',
			'image'    => get_template_directory_uri() . '/assets/images/vm76r_gallery.png',
			'specs'    => [
				'X Axis: 1540(60.63)',
				'Z Axis: 660(25.98)',
				'Y Axis: 760(29.92)'
			]
		],
		[
			'type'     => 'machine',
			'title'    => 'OKUMA MILLAC 852V',
			'subtitle' => '',
			'image'    => get_template_directory_uri() . '/assets/images/okuma_millac_852v.png',
			'specs'    => [
				'X Axis: 600(23.62)',
				'Z Axis: 500(19.69)',
				'Y Axis: 400(15.75)'
			]
		],
		[
			'type'     => 'machine',
			'title'    => 'OKUMA MILLAC 1052V',
			'subtitle' => '',
			'image'    => get_template_directory_uri() . '/assets/images/okuma_millac_1052v.png',
			'specs'    => [
				'X: 120"',
				'Z: 35"',
				'Y: 40"'
			]
		],
		[
			'type'     => 'machine',
			'title'    => 'OKUMA MCR-A 5C',
			'subtitle' => '',
			'image'    => get_template_directory_uri() . '/assets/images/okuma_mcr_a_5c.png',
			'specs'    => [
				'Capacity of 20,000 pounds.',
				'[mm(in)]: (118.35), 5,200 (204.72)',
				'Table Travel (X): 3,200 (125.98), 4,200'
			]
		],
		[
			'type'        => 'detailed_machine',
			'title'       => 'Okuma Millac 1000vh',
			'description' => 'This 5-axis multi-plane machining center combines high speed with high rigidity.',
			'image'       => get_template_directory_uri() . '/assets/images/okuma_millac_1000vh.png',
			'specs'       => [
				'Table Dimensions mm(in): 1,000x1,000 (39.37x39.37)',
				'Travel X/Y/Z mm(in): X-Axis: 1,650 (64.96)',
				'Z-Axis: 1,000 (39.37) (B-axis: 147.0V)',
				'Y-Axis: 1,300 (51.18)'
			]
		],
		[
			'type'        => 'double_machine',
			'title'       => 'Okuma CAPTAIN L470 M',
			'image'       => get_template_directory_uri() . '/assets/images/okuma_captain_l470m.png',
			'left_desc'   => 'OKUMA Horizontal Turning Centre is equipped with live tooling, Spindle speed is up to 3000 rpm and Number of tools is 12 stations and motor power is 22 kw.',
			'left_specs'  => [
				'Cutting Diameter: 16.500"',
				'Cutting Length: 49.1-470 M'
			],
			'right_title' => 'DARBERT MANUAL MILLING',
			'right_desc'  => 'Coupled with user-friendly design and energy-saving technology.',
			'right_specs' => [
				'25" X Axis',
				'X 15" Y Axis',
				'X 16" Z Axis'
			]
		],
		[
			'type'     => 'lathes_list',
			'sections' => [
				[
					'title' => 'POTISJEADA MANUAL LATHE',
					'items' => [
						'POTISJEADA - PA 30',
						'DIA 24" (Cutting Dia) X 100" (cutting length)'
					]
				],
				[
					'title' => 'OKUMA MANUAL LATH',
					'items' => [
						'Okuma',
						'DIA 20" (Cutting Dia) X 48" (cutting length)'
					]
				],
				[
					'title' => 'Potisje MANUAL LATHE',
					'items' => [
						'Potisje PA 1000cc',
						'DIA 27" (Cutting Dia) X 120" long Weight 8 ton capacity'
					]
				],
				[
					'title' => 'MANUAL LATHE',
					'items' => [
						'TOS S32 X 30"'
					]
				]
			]
		],
		[
			'type'  => 'boring_mill',
			'title' => 'TOS VARNSDORF TABLE TYPE HORIZONTAL BORING MILL',
			'image' => get_template_directory_uri() . '/assets/images/tos_varnsdorf_boring_mill.png',
			'desc'  => 'OKUMA Horizontal Turning Centre is equipped with live tooling, Spindle speed is up to 3000 rpm and Number of tools is 12 stations and motor power is 22 kw.',
			'specs' => [
				'TOS W100A Floor Type Horizontal Boring Mill',
				'1 meter table capacity'
			]
		],
		[
			'type'  => 'surface_grinder',
			'title' => 'CHEVALIER SURFACE GRINDER FSG-1224ADII',
			'image' => get_template_directory_uri() . '/assets/images/chevalier_surface_grinder.png',
			'specs' => [
				'Max grinding width crosswise 12"',
				'Max distance table surface to spindle centerline 20"'
			]
		]
	];
}
?>

<main id="primary" class="site-main">
	<!-- Hero Section -->
	<section class="relative h-[50vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-24 overflow-hidden bg-background">
		<div class="absolute inset-0 z-0">
			<img class="w-full h-full object-cover opacity-40 mix-blend-luminosity" src="<?= esc_url($bg_image_url); ?>" alt="<?= esc_attr($bg_image_alt); ?>" />
			<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
		</div>
		<div class="relative z-20 max-w-4xl w-full">
			<nav class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-4">
				<a class="hover:text-primary transition-colors no-underline text-on-surface" href="<?= esc_url(home_url('/')); ?>">Home</a>
				<span>&gt;</span>
				<a class="hover:text-primary transition-colors no-underline text-on-surface" href="<?= esc_url(home_url('/about-us/')); ?>">About</a>
				<span>&gt;</span>
				<span class="text-primary">Manufacturing Facility</span>
			</nav>
			<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
				<span class="text-[#ef7201]"><?= esc_html($title); ?></span>
			</h1>
			<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6" style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
				<?= esc_html($description); ?>
			</p>
		</div>
	</section>

	<!-- Photo Gallery Section -->
	<section class="bg-neutral-50 py-section-padding px-margin-mobile md:px-margin-desktop text-black">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
				<?php foreach ($machines as $machine): ?>

					<?php if ($machine['type'] === 'machine'): ?>
						<!-- Standard Machine Card -->
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide"><?= esc_html($machine['title']); ?></h3>
								<?php if (!empty($machine['subtitle'])): ?>
									<p class="text-xs md:text-sm text-white/90 font-medium tracking-normal mt-0.5"><?= esc_html($machine['subtitle']); ?></p>
								<?php endif; ?>
							</div>
							<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
								<img src="<?= esc_url($machine['image']); ?>" alt="<?= esc_attr($machine['title']); ?>" class="max-h-full max-w-full object-contain">
							</div>
							<div class="border-t border-neutral-100 bg-[#fbfbfb] p-6 mt-auto">
								<div class="grid grid-cols-2 gap-y-3 gap-x-6 text-sm text-neutral-800 font-semibold">
									<?php foreach ($machine['specs'] as $spec): ?>
										<div class="flex items-center gap-2">
											<svg class="w-4 h-4 text-[#d90429] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
												<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
											</svg>
											<span><?= esc_html($spec); ?></span>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

					<?php elseif ($machine['type'] === 'detailed_machine'): ?>
						<!-- Detailed Machine Card -->
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide"><?= esc_html($machine['title']); ?></h3>
							</div>
							<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
								<img src="<?= esc_url($machine['image']); ?>" alt="<?= esc_attr($machine['title']); ?>" class="max-h-full max-w-full object-contain">
							</div>
							<div class="border-t border-neutral-100 bg-[#fbfbfb] p-6 mt-auto">
								<p class="text-xs text-neutral-600 leading-relaxed mb-4">
									<?= esc_html($machine['description']); ?>
								</p>
								<div class="grid grid-cols-1 md:grid-cols-2 gap-y-3 gap-x-6 text-sm text-neutral-800 font-semibold">
									<div class="flex items-start gap-2">
										<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
											<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
										</svg>
										<span><?= esc_html($machine['specs'][0]); ?></span>
									</div>
									<div class="flex flex-col gap-2">
										<?php for ($i = 1; $i < count($machine['specs']); $i++): ?>
											<div class="flex items-start gap-2">
												<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
													<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
												</svg>
												<span><?= esc_html($machine['specs'][$i]); ?></span>
											</div>
										<?php endfor; ?>
									</div>
								</div>
							</div>
						</div>

					<?php elseif ($machine['type'] === 'double_machine'): ?>
						<!-- Double Machine Card (Okuma Captain & Darbert Manual Milling) -->
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide"><?= esc_html($machine['title']); ?></h3>
							</div>
							<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
								<img src="<?= esc_url($machine['image']); ?>" alt="<?= esc_attr($machine['title']); ?>" class="max-h-full max-w-full object-contain">
							</div>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 border-t border-neutral-100 bg-[#fbfbfb]">
								<!-- Column 1 -->
								<div>
									<p class="text-xs text-neutral-600 leading-relaxed mb-4">
										<?= esc_html($machine['left_desc']); ?>
									</p>
									<div class="flex flex-col gap-2 text-sm text-neutral-800 font-semibold">
										<?php foreach ($machine['left_specs'] as $spec): ?>
											<div class="flex items-center gap-2">
												<svg class="w-4 h-4 text-[#d90429] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
													<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
												</svg>
												<span><?= esc_html($spec); ?></span>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
								<!-- Column 2 -->
								<div class="border-l border-neutral-200 pl-6">
									<h4 class="text-sm font-bold text-[#d90429] uppercase tracking-wider mb-3"><?= esc_html($machine['right_title']); ?></h4>
									<div class="flex flex-col gap-2 text-sm text-neutral-800 font-semibold mb-4">
										<?php foreach ($machine['right_specs'] as $spec): ?>
											<div class="flex items-center gap-2">
												<svg class="w-4 h-4 text-[#d90429] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
													<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
												</svg>
												<span><?= esc_html($spec); ?></span>
											</div>
										<?php endforeach; ?>
									</div>
									<p class="text-xs text-neutral-600 leading-relaxed">
										<?= esc_html($machine['right_desc']); ?>
									</p>
								</div>
							</div>
						</div>

					<?php elseif ($machine['type'] === 'lathes_list'): ?>
						<!-- Lathes List Card -->
						<div class="bg-white border border-neutral-200 p-8 flex flex-col justify-start h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="space-y-6">
								<?php foreach ($machine['sections'] as $section): ?>
									<div>
										<h4 class="text-sm font-bold text-[#d90429] uppercase tracking-wider mb-2"><?= esc_html($section['title']); ?></h4>
										<ul class="space-y-1.5 text-sm font-medium text-neutral-800 list-none p-0 m-0">
											<?php foreach ($section['items'] as $item): ?>
												<li class="flex items-start gap-2">
													<span class="text-[#d90429] mt-1.5 w-1.5 h-1.5 bg-[#d90429] rounded-full flex-shrink-0"></span>
													<span><?= esc_html($item); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endforeach; ?>
							</div>
						</div>

					<?php elseif ($machine['type'] === 'boring_mill'): ?>
						<!-- Boring Mill Card -->
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide text-center"><?= esc_html($machine['title']); ?></h3>
							</div>
							<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
								<img src="<?= esc_url($machine['image']); ?>" alt="<?= esc_attr($machine['title']); ?>" class="max-h-full max-w-full object-contain">
							</div>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 border-t border-neutral-100 bg-[#fbfbfb]">
								<div>
									<p class="text-xs text-neutral-600 leading-relaxed">
										<?= esc_html($machine['desc']); ?>
									</p>
								</div>
								<div class="border-l border-neutral-200 pl-6 flex flex-col gap-2 text-sm text-neutral-800 font-semibold">
									<?php foreach ($machine['specs'] as $spec): ?>
										<div class="flex items-start gap-2">
											<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
												<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
											</svg>
											<span><?= esc_html($spec); ?></span>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

					<?php elseif ($machine['type'] === 'surface_grinder'): ?>
						<!-- Surface Grinder Card -->
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide text-center"><?= esc_html($machine['title']); ?></h3>
							</div>
							<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
								<img src="<?= esc_url($machine['image']); ?>" alt="<?= esc_attr($machine['title']); ?>" class="max-h-full max-w-full object-contain">
							</div>
							<div class="border-t border-neutral-100 bg-[#fbfbfb] p-6 mt-auto">
								<div class="flex flex-col gap-2 text-sm text-neutral-800 font-semibold">
									<?php foreach ($machine['specs'] as $spec): ?>
										<div class="flex items-center gap-2">
											<svg class="w-4 h-4 text-[#d90429] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
												<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
											</svg>
											<span><?= esc_html($spec); ?></span>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

					<?php endif; ?>

				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();

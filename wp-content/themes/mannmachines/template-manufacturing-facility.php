<?php
/**
 * Template Name: Manufacturing Facility
 *
 * @package MannMachines
 */

get_header('two');

// 1. Fetch Hero Fields
$acf_hero_title         = get_field('hero_title');
$hero_title             = !empty($acf_hero_title) ? $acf_hero_title : '';
$acf_hero_colored_title = get_field('hero_colored_title');
$hero_colored_title     = !empty($acf_hero_colored_title) ? $acf_hero_colored_title : 'Manufacturing Facility';
$acf_hero_description   = get_field('hero_description');
$hero_description       = !empty($acf_hero_description) ? $acf_hero_description : 'State-of-the-Art Precision Machinery & Infrastructure Upgrades.';

$hero_bg_field = get_field('hero_background');
if (!empty($hero_bg_field)) {
	$hero_bg_url = is_array($hero_bg_field) ? $hero_bg_field['url'] : $hero_bg_field;
	$hero_bg_alt = is_array($hero_bg_field) && !empty($hero_bg_field['alt']) ? $hero_bg_field['alt'] : 'Manufacturing Facility Hero';
} else {
	$hero_bg_url = get_template_directory_uri() . '/assets/images/hero.jpg';
	$hero_bg_alt = 'Manufacturing Facility Hero';
}

// 2. Fetch Gallery Cards / Blocks
$gallery_items = get_field('manufacturing_gallery');

if (empty($gallery_items) || !is_array($gallery_items)) {
	// Fallback data matching the HTML layout exactly
	$gallery_items = [
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'AG600LH Wire EDM',
			'subtitle'      => 'Travel X/Y/Z mm(in) X-Axis',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/wire_edm_gallery.png',
				'alt' => 'AG600LH Wire EDM'
			],
			'specs'         => [
				['spec_text' => 'X Axis: 600(23.62)'],
				['spec_text' => 'Z Axis: 500(19.69)'],
				['spec_text' => 'Y Axis: 400(15.75)']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'VM76R',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/vm76r_gallery.png',
				'alt' => 'VM76R'
			],
			'specs'         => [
				['spec_text' => 'X Axis: 1540(60.63)'],
				['spec_text' => 'Z Axis: 660(25.98)'],
				['spec_text' => 'Y Axis: 760(29.92)']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'OKUMA MILLAC 852V',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/okuma_millac_852v.png',
				'alt' => 'OKUMA MILLAC 852V'
			],
			'specs'         => [
				['spec_text' => 'X Axis: 600(23.62)'],
				['spec_text' => 'Z Axis: 500(19.69)'],
				['spec_text' => 'Y Axis: 400(15.75)']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'OKUMA MILLAC 1052V',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/okuma_millac_1052v.png',
				'alt' => 'OKUMA MILLAC 1052V'
			],
			'specs'         => [
				['spec_text' => 'X: 120"'],
				['spec_text' => 'Z: 35"'],
				['spec_text' => 'Y: 40"']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'OKUMA MCR-A 5C',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/okuma_mcr_a_5c.png',
				'alt' => 'OKUMA MCR-A 5C'
			],
			'specs'         => [
				['spec_text' => 'Capacity of 20,000 pounds.'],
				['spec_text' => '[mm(in)]: (118.35), 5,200 (204.72)'],
				['spec_text' => 'Table Travel (X): 3,200 (125.98), 4,200']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'Okuma Millac 1000vh',
			'description'   => 'This 5-axis multi-plane machining center combines high speed with high rigidity.',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/okuma_millac_1000vh.png',
				'alt' => 'Okuma Millac 1000vh'
			],
			'specs'         => [
				['spec_text' => 'Table Dimensions mm(in): 1,000x1,000 (39.37x39.37)'],
				['spec_text' => 'Travel X/Y/Z mm(in): X-Axis: 1,650 (64.96)'],
				['spec_text' => 'Z-Axis: 1,000 (39.37) (B-axis: 147.0V)'],
				['spec_text' => 'Y-Axis: 1,300 (51.18)']
			]
		],
		[
			'acf_fc_layout' => 'two_column_card',
			'title'         => 'Okuma CAPTAIN L470 M',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/okuma_captain_l470m.png',
				'alt' => 'Okuma CAPTAIN L470 M'
			],
			'col1_desc'     => 'OKUMA Horizontal Turning Centre is equipped with live tooling, Spindle speed is up to 3000 rpm and Number of tools is 12 stations and motor power is 22 kw.',
			'col1_specs'    => [
				['spec_text' => 'Cutting Diameter: 16.500"'],
				['spec_text' => 'Cutting Length: 49.1-470 M']
			],
			'col2_title'    => 'DARBERT MANUAL MILLING',
			'col2_specs'    => [
				['spec_text' => '25" X Axis'],
				['spec_text' => 'X 15" Y Axis'],
				['spec_text' => 'X 16" Z Axis']
			],
			'col2_desc'     => 'Coupled with user-friendly design and energy-saving technology.'
		],
		[
			'acf_fc_layout' => 'text_list_card',
			'sections'      => [
				[
					'section_title' => 'POTISJEADA MANUAL LATHE',
					'items'         => [
						['item_text' => 'POTISJEADA - PA 30'],
						['item_text' => 'DIA 24" (Cutting Dia) X 100" (cutting length)']
					]
				],
				[
					'section_title' => 'OKUMA MANUAL LATH',
					'items'         => [
						['item_text' => 'Okuma'],
						['item_text' => 'DIA 20" (Cutting Dia) X 48" (cutting length)']
					]
				],
				[
					'section_title' => 'Potisje MANUAL LATHE',
					'items'         => [
						['item_text' => 'Potisje PA 1000cc'],
						['item_text' => 'DIA 27" (Cutting Dia) X 120" long Weight 8 ton capacity']
					]
				],
				[
					'section_title' => 'MANUAL LATHE',
					'items'         => [
						['item_text' => 'TOS S32 X 30"']
					]
				]
			]
		],
		[
			'acf_fc_layout' => 'two_column_card',
			'title'         => 'TOS VARNSDORF TABLE TYPE HORIZONTAL BORING MILL',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/tos_varnsdorf_boring_mill.png',
				'alt' => 'TOS VARNSDORF TABLE TYPE HORIZONTAL BORING MILL'
			],
			'col1_desc'     => 'OKUMA Horizontal Turning Centre is equipped with live tooling, Spindle speed is up to 3000 rpm and Number of tools is 12 stations and motor power is 22 kw.',
			'col2_specs'    => [
				['spec_text' => 'TOS W100A Floor Type Horizontal Boring Mill'],
				['spec_text' => '1 meter table capacity']
			]
		],
		[
			'acf_fc_layout' => 'standard_card',
			'title'         => 'CHEVALIER SURFACE GRINDER FSG-1224ADII',
			'image'         => [
				'url' => get_template_directory_uri() . '/assets/images/chevalier_surface_grinder.png',
				'alt' => 'CHEVALIER SURFACE GRINDER FSG-1224ADII'
			],
			'specs'         => [
				['spec_text' => 'Max grinding width crosswise 12"'],
				['spec_text' => 'Max distance table surface to spindle centerline 20"']
			]
		]
	];
}
?>

<main id="primary" class="site-main">
	<!-- Hero Section -->
	<section id="mf-hero" class="relative h-[50vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-24 overflow-hidden bg-background">
		<div class="absolute inset-0 z-0">
			<img id="mf-hero-bg-img" class="w-full h-full object-cover opacity-40 mix-blend-luminosity transition-transform duration-300 ease-out" src="<?php echo esc_url($hero_bg_url); ?>" alt="<?php echo esc_attr($hero_bg_alt); ?>" />
			<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
		</div>
		<div class="relative z-20 max-w-4xl w-full">
			<nav class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-4">
				<a class="hover:text-primary transition-colors no-underline text-on-surface" href="<?php echo esc_url(home_url('/')); ?>">Home</a>
				<span>&gt;</span>
				<a class="hover:text-primary transition-colors no-underline text-on-surface" href="<?php echo esc_url(home_url('/about/')); ?>">About</a>
				<span>&gt;</span>
				<span class="text-primary cursor-default">Manufacturing Facility</span>
			</nav>
			<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
				<?php if (!empty($hero_title)): ?>
					<?php echo esc_html($hero_title); ?>
				<?php endif; ?>
				<span class="text-[#ef7201]"><?php echo esc_html($hero_colored_title); ?></span>
			</h1>
			<?php if (!empty($hero_description)): ?>
				<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6"
					style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
					<?php echo esc_html($hero_description); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<!-- Photo Gallery Section -->
	<section class="bg-neutral-50 py-section-padding px-margin-mobile md:px-margin-desktop text-black">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
				<?php foreach ($gallery_items as $item): ?>
					<?php
					$layout = isset($item['acf_fc_layout']) ? $item['acf_fc_layout'] : 'standard_card';
					?>

					<?php if ($layout === 'standard_card'): ?>
						<?php
						$img_url = '';
						$img_alt = '';
						if (!empty($item['image'])) {
							$img_url = is_array($item['image']) ? $item['image']['url'] : $item['image'];
							$img_alt = is_array($item['image']) && !empty($item['image']['alt']) ? $item['image']['alt'] : $item['title'];
						}
						?>
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide"><?php echo esc_html($item['title']); ?></h3>
								<?php if (!empty($item['subtitle'])): ?>
									<p class="text-xs md:text-sm text-white/90 font-medium tracking-normal mt-0.5"><?php echo esc_html($item['subtitle']); ?></p>
								<?php endif; ?>
							</div>
							<?php if (!empty($img_url)): ?>
								<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
									<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" class="max-h-full max-w-full object-contain">
								</div>
							<?php endif; ?>
							<?php
							$has_desc  = !empty($item['description']);
							$has_specs = !empty($item['specs']) && is_array($item['specs']);
							if ($has_desc || $has_specs):
								?>
								<div class="border-t border-neutral-100 bg-[#fbfbfb] p-6 mt-auto">
									<?php if ($has_desc): ?>
										<p class="text-xs text-neutral-600 leading-relaxed mb-4">
											<?php echo esc_html($item['description']); ?>
										</p>
									<?php endif; ?>
									<?php if ($has_specs): ?>
										<div class="grid grid-cols-1 sm:grid-cols-2 gap-y-3 gap-x-6 text-sm text-neutral-800 font-semibold">
											<?php foreach ($item['specs'] as $spec): ?>
												<?php if (!empty($spec['spec_text'])): ?>
													<div class="flex items-start gap-2">
														<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
															<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
														</svg>
														<span><?php echo esc_html($spec['spec_text']); ?></span>
													</div>
												<?php endif; ?>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

					<?php elseif ($layout === 'two_column_card'): ?>
						<?php
						$img_url = '';
						$img_alt = '';
						if (!empty($item['image'])) {
							$img_url = is_array($item['image']) ? $item['image']['url'] : $item['image'];
							$img_alt = is_array($item['image']) && !empty($item['image']['alt']) ? $item['image']['alt'] : $item['title'];
						}
						$has_col1_desc  = !empty($item['col1_desc']);
						$has_col1_specs = !empty($item['col1_specs']) && is_array($item['col1_specs']);
						$has_col2_title = !empty($item['col2_title']);
						$has_col2_specs = !empty($item['col2_specs']) && is_array($item['col2_specs']);
						$has_col2_desc  = !empty($item['col2_desc']);
						?>
						<div class="bg-white border border-neutral-200 flex flex-col h-full shadow-sm hover:shadow-md transition-shadow duration-300">
							<div class="bg-[#d90429] py-5 px-6 flex flex-col justify-center items-center text-center h-[96px]">
								<h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-wide"><?php echo esc_html($item['title']); ?></h3>
							</div>
							<?php if (!empty($img_url)): ?>
								<div class="bg-white flex items-center justify-center p-8 flex-grow h-[320px] md:h-[400px]">
									<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" class="max-h-full max-w-full object-contain">
								</div>
							<?php endif; ?>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 border-t border-neutral-100 bg-[#fbfbfb]">
								<!-- Column 1 -->
								<div>
									<?php if ($has_col1_desc): ?>
										<p class="text-xs text-neutral-600 leading-relaxed <?php echo $has_col1_specs ? 'mb-4' : ''; ?>">
											<?php echo esc_html($item['col1_desc']); ?>
										</p>
									<?php endif; ?>
									<?php if ($has_col1_specs): ?>
										<div class="flex flex-col gap-2 text-sm text-neutral-800 font-semibold">
											<?php foreach ($item['col1_specs'] as $spec): ?>
												<?php if (!empty($spec['spec_text'])): ?>
													<div class="flex items-start gap-2">
														<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
															<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
														</svg>
														<span><?php echo esc_html($spec['spec_text']); ?></span>
													</div>
												<?php endif; ?>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
								<!-- Column 2 -->
								<div class="border-l border-neutral-200 pl-6 flex flex-col justify-start">
									<?php if ($has_col2_title): ?>
										<h4 class="text-sm font-bold text-[#d90429] uppercase tracking-wider mb-3"><?php echo esc_html($item['col2_title']); ?></h4>
									<?php endif; ?>
									<?php if ($has_col2_specs): ?>
										<div class="flex flex-col gap-2 text-sm text-neutral-800 font-semibold <?php echo $has_col2_desc ? 'mb-4' : ''; ?>">
											<?php foreach ($item['col2_specs'] as $spec): ?>
												<?php if (!empty($spec['spec_text'])): ?>
													<div class="flex items-start gap-2">
														<svg class="w-4 h-4 text-[#d90429] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
															<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
														</svg>
														<span><?php echo esc_html($spec['spec_text']); ?></span>
													</div>
												<?php endif; ?>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
									<?php if ($has_col2_desc): ?>
										<p class="text-xs text-neutral-600 leading-relaxed">
											<?php echo esc_html($item['col2_desc']); ?>
										</p>
									<?php endif; ?>
								</div>
							</div>
						</div>

					<?php elseif ($layout === 'text_list_card'): ?>
						<?php if (!empty($item['sections']) && is_array($item['sections'])): ?>
							<div class="bg-white border border-neutral-200 p-8 flex flex-col justify-start h-full shadow-sm hover:shadow-md transition-shadow duration-300">
								<div class="space-y-6">
									<?php foreach ($item['sections'] as $section): ?>
										<?php
										$has_items = !empty($section['items']) && is_array($section['items']);
										?>
										<div>
											<h4 class="text-sm font-bold text-[#d90429] uppercase tracking-wider mb-2"><?php echo esc_html($section['section_title']); ?></h4>
											<?php if ($has_items): ?>
												<ul class="space-y-1.5 text-sm font-medium text-neutral-800">
													<?php foreach ($section['items'] as $li): ?>
														<?php if (!empty($li['item_text'])): ?>
															<li class="flex items-start gap-2">
																<span class="text-[#d90429] mt-1.5 w-1.5 h-1.5 bg-[#d90429] rounded-full flex-shrink-0"></span>
																<span><?php echo esc_html($li['item_text']); ?></span>
															</li>
														<?php endif; ?>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<script>
	document.addEventListener("DOMContentLoaded", function () {
		// Parallax effect on mousemove for hero image
		const heroBgImg = document.getElementById('mf-hero-bg-img');
		const heroSection = document.getElementById('mf-hero');

		if (heroBgImg && heroSection) {
			heroSection.addEventListener('mousemove', (e) => {
				const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
				const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
				heroBgImg.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
			});
		}
	});
</script>

<?php
get_footer();

<?php
/**
 * Template Name: Industry Detail
 *
 * @package MannMachines
 */

get_header();

// 1. Setup Hero Fields (No fallbacks, except Page Title for standard WP behavior)
$acf_hero_title = get_field('hero_title');
$hero_title = !empty($acf_hero_title) ? $acf_hero_title : get_the_title();

$hero_desc = get_field('hero_description');

$acf_hero_bg = get_field('hero_background');
$hero_bg_url = '';
$hero_bg_alt = '';
if (!empty($acf_hero_bg)) {
	$hero_bg_url = is_array($acf_hero_bg) ? $acf_hero_bg['url'] : $acf_hero_bg;
	$hero_bg_alt = is_array($acf_hero_bg) && !empty($acf_hero_bg['alt']) ? $acf_hero_bg['alt'] : $hero_title;
}

// 2. Setup Main Content Section Fields
$section_title = get_field('section_title');
$industry_subtitle = get_field('industry_subtitle');

$acf_inset_img = get_field('industry_inset_image');
$inset_img_url = '';
$inset_img_alt = '';
if (!empty($acf_inset_img)) {
	$inset_img_url = is_array($acf_inset_img) ? $acf_inset_img['url'] : $acf_inset_img;
	$inset_img_alt = is_array($acf_inset_img) && !empty($acf_inset_img['alt']) ? $acf_inset_img['alt'] : 'Industry Detail Inset';
}

$inset_caption = get_field('industry_inset_caption');

// Setup paragraphs list
$paragraphs = [];
$acf_paragraphs = get_field('industry_paragraphs');

if (!empty($acf_paragraphs) && is_array($acf_paragraphs)) {
	foreach ($acf_paragraphs as $row) {
		if (!empty($row['paragraph'])) {
			$paragraphs[] = $row['paragraph'];
		}
	}
}

// 3. Setup Global Latest Developments Section Fields from Options
$acf_devs_title = get_field('global_developments_title', 'option');
$devs_title = !empty($acf_devs_title) ? $acf_devs_title : 'LATEST DEVELOPMENTS';

$devs_subtitle = get_field('global_developments_subtitle', 'option');

$developments_list = [];
$acf_devs_list = get_field('global_developments_list', 'option');

if (!empty($acf_devs_list) && is_array($acf_devs_list)) {
	foreach ($acf_devs_list as $row) {
		$img = $row['image'];
		$img_url = is_array($img) ? $img['url'] : $img;
		$img_alt = is_array($img) && !empty($img['alt']) ? $img['alt'] : 'Development Machine';

		if (!empty($row['description'])) {
			$developments_list[] = [
				'image_url' => $img_url,
				'image_alt' => $img_alt,
				'description' => $row['description']
			];
		}
	}
}

// 4. Setup Global Industries Grid from Options
$global_industries_title = get_field('global_industries_title', 'option');
$global_industries_subtitle = get_field('global_industries_subtitle', 'option');
$global_industries_list = get_field('global_industries_list', 'option');

// 5. Setup Toggle Fields for Global Sections
$show_developments = get_field('show_developments');
if ($show_developments === null) {
	$show_developments = true;
}

$show_industries = get_field('show_industries');
if ($show_industries === null) {
	$show_industries = true;
}
?>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section
		class="relative h-[50vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-24 overflow-hidden bg-background">
		<?php if (!empty($hero_bg_url)): ?>
			<div class="absolute inset-0 z-0">
				<img class="w-full h-full object-cover opacity-40 mix-blend-luminosity" src="<?= esc_url($hero_bg_url); ?>"
					alt="<?= esc_attr($hero_bg_alt); ?>" />
				<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
			</div>
		<?php endif; ?>
		<div class="relative z-20 max-w-4xl w-full">
			<nav
				class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-4">
				<a class="hover:text-primary transition-colors no-underline text-on-surface"
					href="<?= esc_url(home_url('/')); ?>">Home</a>
				<span>&gt;</span>
				<a class="hover:text-primary transition-colors no-underline text-on-surface"
					href="<?= esc_url(home_url('/#industries')); ?>">Industries</a>
				<span>&gt;</span>
				<span class="text-primary"><?= esc_html(get_the_title()); ?></span>
			</nav>
			<?php if (!empty($hero_title)): ?>
				<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
					<span class="text-[#ef7201]"><?= esc_html($hero_title); ?></span>
				</h1>
			<?php endif; ?>
			<?php if (!empty($hero_desc)): ?>
				<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6"
					style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
					<?= esc_html($hero_desc); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<!-- Main Details Section -->
	<?php
	$has_main_content = !empty($industry_subtitle) || !empty($paragraphs) || !empty($inset_img_url);
	if ($has_main_content):
		?>
		<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="flex items-stretch gap-6 mb-8">
					<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
					<div>
						<h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight">
							<?= esc_html($section_title); ?>
						</h2>
						<?php if (!empty($industry_subtitle)): ?>
							<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
								<?= esc_html($industry_subtitle); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
				<div>
					<?php if (!empty($paragraphs)): ?>
						<!-- Paragraph 1 -->
						<?php $first_paragraph = array_shift($paragraphs); ?>
						<p class="font-body-lg text-body-lg text-surface-container-highest mb-6 leading-relaxed">
							<?= wp_kses_post($first_paragraph); ?>
						</p>

						<!-- Inset Image with Text Wrap -->
						<?php if ($inset_img_url): ?>
							<div class="float-left md:mr-8 md:mb-6 mr-4 mb-4 w-[180px] sm:w-[260px] md:w-[320px] max-w-full">
								<img class="w-full border border-solid border-neutral-200 grayscale hover:grayscale-0 transition-all duration-500"
									src="<?= esc_url($inset_img_url); ?>" alt="<?= esc_attr($inset_img_alt); ?>" />
								<?php if ($inset_caption): ?>
									<p class="font-label-caps text-[10px] mt-2 text-neutral-500 uppercase tracking-widest text-center">
										<?= esc_html($inset_caption); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<!-- Remaining Paragraphs -->
						<?php
						$total_remaining = count($paragraphs);
						if ($total_remaining > 0):
							foreach ($paragraphs as $index => $para):
								$para_class = 'font-body-lg text-body-lg text-surface-container-highest mb-6 leading-relaxed';
								// Apply clear-both to the very last paragraph so floats don't overflow the container
								if ($index === $total_remaining - 1) {
									$para_class .= ' clear-both';
								}
								?>
								<p class="<?= esc_attr($para_class); ?>">
									<?= wp_kses_post($para); ?>
								</p>
								<?php
							endforeach;
						else:
							// If only 1 paragraph and has inset image, clear floats
							?>
							<div class="clear-both"></div>
						<?php endif; ?>
					<?php else: ?>
						<!-- Inset Image if no paragraphs -->
						<?php if ($inset_img_url): ?>
							<div class="mb-6">
								<img class="max-w-md w-full border border-solid border-neutral-200 grayscale hover:grayscale-0 transition-all duration-500"
									src="<?= esc_url($inset_img_url); ?>" alt="<?= esc_attr($inset_img_alt); ?>" />
								<?php if ($inset_caption): ?>
									<p class="font-label-caps text-[10px] mt-2 text-neutral-500 uppercase tracking-widest">
										<?= esc_html($inset_caption); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Precision Machinery Section (Slider) -->
	<?php if ($show_developments && !empty($developments_list)): ?>
		<section
			class="bg-surface-container-lowest text-white py-section-padding px-margin-mobile md:px-margin-desktop grid-pattern">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="flex items-stretch gap-6 mb-12">
					<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
					<div>
						<h2 class="font-headline-md text-headline-md uppercase text-white leading-tight">
							<?= esc_html($devs_title); ?>
						</h2>
						<?php if (!empty($devs_subtitle)): ?>
							<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
								<?= esc_html($devs_subtitle); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>

				<div id="developments-container"
					class="flex gap-12 mb-12 overflow-x-auto scrollbar-none snap-x snap-mandatory scroll-smooth">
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

	<!-- Industry Grid (Industry Range) -->
	<?php if ($show_industries && !empty($global_industries_list) && is_array($global_industries_list)): ?>
		<section id="services-range" class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="mb-stack-lg flex justify-between items-end">
					<div>
						<?php if (!empty($global_industries_subtitle)): ?>
							<span
								class="font-label-caps text-label-caps text-[#ef7201] block mb-2"><?= esc_html($global_industries_subtitle); ?></span>
						<?php endif; ?>
						<h2 class="font-headline-lg text-headline-lg uppercase text-white">
							<?= esc_html(!empty($global_industries_title) ? $global_industries_title : 'INDUSTRY'); ?>
						</h2>
					</div>
					<div class="hidden md:block w-1/3 h-[2px] bg-outline-variant mb-4"></div>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
					<?php foreach ($global_industries_list as $ind): ?>
						<?php
						$link_url = '#';
						if (!empty($ind['link'])) {
							$link_url = $ind['link'];
						}
						?>
						<a href="<?= esc_url($link_url); ?>"
							class="bg-surface-container border border-outline-variant p-4 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300 flex flex-col justify-between h-full min-h-[240px] no-underline">
							<div>
								<?php if (!empty($ind['icon'])): ?>
									<span
										class="material-symbols-outlined text-primary-container text-3xl mb-3 group-hover:text-white block"><?= esc_html($ind['icon']); ?></span>
								<?php endif; ?>
								<h3
									class="font-headline-md text-sm lg:text-xs xl:text-sm 2xl:text-base uppercase mb-4 tracking-normal text-white group-hover:text-white">
									<?= esc_html($ind['title']); ?>
								</h3>
								<?php if (!empty($ind['description'])): ?>
									<p
										class="font-body-md text-sm lg:text-[10px] xl:text-xs text-tertiary group-hover:text-white leading-snug">
										<?= esc_html($ind['description']); ?>
									</p>
								<?php endif; ?>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();

<?php
/**
 * Template part for displaying the industries served section layout using Tailwind
 *
 * @package MannMachines
 */

$title      = get_sub_field('title');
$industries = get_sub_field('industries_list');
?>

<section class="bg-surface-container-lowest py-section-padding px-margin-mobile md:px-margin-desktop border-bottom">
	<?php if ($title): ?>
		<h2 class="font-headline-lg text-headline-lg uppercase mb-stack-lg text-center text-white"><?= esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if (!empty($industries)): 
		$count = count($industries);
		$is_slider = $count > 4;
		
		// If more than 4 items, render as horizontal slider, otherwise standard grid
		$container_class = $is_slider 
			? 'flex gap-gutter overflow-x-auto scrollbar-none snap-x snap-mandatory scroll-smooth pb-4' 
			: 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter';
		
		// Item width calculation: 100% on mobile, 50% (minus half gap) on sm, 33.33% (minus partial gap) on md, 25% (minus partial gap) on lg
		$item_class = $is_slider 
			? 'w-full sm:w-[calc(50%-16px)] md:w-[calc(33.33%-21.33px)] lg:w-[calc(25%-24px)] flex-shrink-0 snap-start' 
			: 'w-full';
	?>
		<div class="max-w-[1280px] mx-auto w-full relative">
			<?php if ($is_slider): ?>
				<!-- Navigation Controls -->
				<button id="prev-industry" type="button" class="absolute top-1/2 left-2 md:-left-12 -translate-y-1/2 z-10 w-12 h-12 flex items-center justify-center text-white/80 hover:text-[#d90429] hover:scale-110 transition-all cursor-pointer" aria-label="Previous card">
					<span class="material-symbols-outlined text-4xl">chevron_left</span>
				</button>
				<button id="next-industry" type="button" class="absolute top-1/2 right-2 md:-right-12 -translate-y-1/2 z-10 w-12 h-12 flex items-center justify-center text-white/80 hover:text-[#d90429] hover:scale-110 transition-all cursor-pointer" aria-label="Next card">
					<span class="material-symbols-outlined text-4xl">chevron_right</span>
				</button>
			<?php endif; ?>

			<div id="industries-container" class="<?= esc_attr($container_class); ?>">
				<?php foreach ($industries as $item): ?>
					<?php 
					$card_tag = 'div';
					$card_href = '';
					
					if (!empty($item['link'])) {
						$card_tag = 'a';
						if (is_array($item['link'])) {
							$card_href = ' href="' . esc_url($item['link']['url']) . '"' . (!empty($item['link']['target']) ? ' target="' . esc_attr($item['link']['target']) . '"' : '');
						} else {
							$card_href = ' href="' . esc_url($item['link']) . '"';
						}
					}
					?>
					<<?= $card_tag . $card_href; ?> class="<?= esc_attr($item_class); ?> relative h-[500px] overflow-hidden group block text-decoration-none">
						<?php if (!empty($item['image'])): ?>
							<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700"
								src="<?= esc_url($item['image']['url']); ?>" 
								alt="<?= esc_attr(!empty($item['image']['alt']) ? $item['image']['alt'] : $item['title']); ?>" />
						<?php endif; ?>
						
						<div class="absolute inset-0 bg-black/40 group-hover:bg-black/10 transition-colors"></div>
						
						<div class="absolute bottom-0 left-0 p-8 w-full translate-y-8 group-hover:translate-y-0 transition-transform">
							<div class="w-12 h-1 orange-red-gradient rounded-full mb-4"></div>
							<h3 class="font-headline-md text-headline-md uppercase text-white mb-2"><?= esc_html($item['title']); ?></h3>
							<?php if (!empty($item['description'])): ?>
								<p class="font-body-md text-body-md text-white/0 group-hover:text-white/100 transition-opacity">
									<?= esc_html($item['description']); ?>
								</p>
							<?php endif; ?>
						</div>
					</<?= $card_tag; ?>>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>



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

	<?php if (!empty($industries)): ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
			<?php foreach ($industries as $item): ?>
				<?php 
				$card_tag  = !empty($item['link']) ? 'a' : 'div';
				$card_href = !empty($item['link']) ? ' href="' . esc_url($item['link']['url']) . '"' : '';
				?>
				<<?= $card_tag . $card_href; ?> class="relative h-[500px] overflow-hidden group block text-decoration-none">
					<?php if (!empty($item['image'])): ?>
						<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700"
							src="<?= esc_url($item['image']['url']); ?>" 
							alt="<?= esc_attr($item['image']['alt'] ? $item['image']['alt'] : $item['title']); ?>" />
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
	<?php endif; ?>
</section>

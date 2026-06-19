<?php
/**
 * Template part for Service Split Image List layout (e.g. Standard / Specialty Seals)
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'dark';
$image_position = get_sub_field('image_position') ?: 'left';

$image_field = get_sub_field('image');
$image_url = '';
$image_alt = 'Showcase Image';
if (!empty($image_field)) {
	$image_url = is_array($image_field) ? $image_field['url'] : $image_field;
	$image_alt = is_array($image_field) && !empty($image_field['alt']) ? $image_field['alt'] : 'Showcase Image';
}

$title = get_sub_field('title');
$description = get_sub_field('description');

$list = [];
$acf_list = get_sub_field('list');
$has_descriptions = false;
if (!empty($acf_list) && is_array($acf_list)) {
	foreach ($acf_list as $row) {
		if (!empty($row['title'])) {
			$item_desc = !empty($row['description']) ? $row['description'] : '';
			if (!empty($item_desc)) {
				$has_descriptions = true;
			}
			$list[] = [
				'title' => $row['title'],
				'description' => $item_desc,
				'icon' => !empty($row['icon']) ? $row['icon'] : 'verified'
			];
		}
	}
}

if (!empty($image_url) || !empty($title) || !empty($list)):
?>
<?php if ($style_mode === 'dark'): ?>
<section class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			
			<!-- Image Column -->
			<?php if (!empty($image_url)): ?>
				<div class="lg:col-span-5 <?= ($image_position === 'right') ? 'order-1 lg:order-2' : 'order-1'; ?> border border-outline-variant/30 p-3 bg-surface-container rounded-2xl relative group overflow-hidden shadow-2xl">
					<?php if ($image_position === 'left'): ?>
						<div class="absolute top-0 left-0 w-1.5 h-full bg-[#ef7201]"></div>
					<?php else: ?>
						<div class="absolute top-0 right-0 w-1.5 h-full bg-[#d90429]"></div>
					<?php endif; ?>
					<img class="w-full object-cover rounded-xl grayscale group-hover:grayscale-0 transition-all duration-500" src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>" />
				</div>
			<?php endif; ?>
			
			<!-- List Content Column -->
			<div class="lg:col-span-7 <?= ($image_position === 'right') ? 'order-2 lg:order-1' : 'order-2'; ?>">
				<?php if (!empty($title)): ?>
					<h3 class="font-headline-md text-2xl text-white uppercase mb-6"><?= esc_html($title); ?></h3>
				<?php endif; ?>
				<?php if (!empty($description)): ?>
					<p class="font-body-md text-tertiary mb-6 leading-relaxed"><?= wp_kses_post($description); ?></p>
				<?php endif; ?>
				
				<?php if (!empty($list)): ?>
					<?php if ($has_descriptions): ?>
						<!-- Vertical List Layout -->
						<ul class="space-y-4">
							<?php foreach ($list as $item): ?>
								<li class="flex items-start gap-4">
									<span class="material-symbols-outlined text-[#ef7201] mt-0.5"><?= esc_html($item['icon']); ?></span>
									<div>
										<h4 class="font-bold text-white text-sm"><?= esc_html($item['title']); ?></h4>
										<?php if (!empty($item['description'])): ?>
											<p class="text-xs text-neutral-400 mt-1"><?= esc_html($item['description']); ?></p>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else: ?>
						<!-- Grid Layout (no descriptions) -->
						<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
							<?php foreach ($list as $item): ?>
								<div class="flex items-center gap-3 p-3 bg-surface-container/50 border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors group">
									<span class="material-symbols-outlined text-[#d90429] group-hover:scale-110 transition-transform"><?= esc_html($item['icon']); ?></span>
									<span class="text-sm font-semibold text-neutral-200"><?= esc_html($item['title']); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			
		</div>
	</div>
</section>
<?php else: // light mode ?>
<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			
			<!-- Image Column -->
			<?php if (!empty($image_url)): ?>
				<div class="lg:col-span-5 <?= ($image_position === 'right') ? 'order-1 lg:order-2' : 'order-1'; ?> border border-neutral-200 p-2 bg-[#f7f9fb] rounded-xl relative group overflow-hidden shadow-sm">
					<img class="w-full object-cover rounded-lg grayscale group-hover:grayscale-0 transition-all duration-500" src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>" />
				</div>
			<?php endif; ?>
			
			<!-- List Content Column -->
			<div class="lg:col-span-7 <?= ($image_position === 'right') ? 'order-2 lg:order-1' : 'order-2'; ?>">
				<?php if (!empty($title)): ?>
					<h3 class="font-headline-md text-2xl text-[#68000e] uppercase mb-6"><?= esc_html($title); ?></h3>
				<?php endif; ?>
				<?php if (!empty($description)): ?>
					<p class="font-body-md text-neutral-600 mb-6 leading-relaxed"><?= wp_kses_post($description); ?></p>
				<?php endif; ?>
				
				<?php if (!empty($list)): ?>
					<?php if ($has_descriptions): ?>
						<!-- Vertical List Layout -->
						<ul class="space-y-4">
							<?php foreach ($list as $item): ?>
								<li class="flex items-start gap-4">
									<span class="material-symbols-outlined text-[#d90429] mt-0.5"><?= esc_html($item['icon']); ?></span>
									<div>
										<h4 class="font-bold text-neutral-900 text-sm"><?= esc_html($item['title']); ?></h4>
										<?php if (!empty($item['description'])): ?>
											<p class="text-xs text-neutral-500 mt-1"><?= esc_html($item['description']); ?></p>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else: ?>
						<!-- Grid Layout (no descriptions) -->
						<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
							<?php foreach ($list as $item): ?>
								<div class="flex items-center gap-3 p-3 bg-[#f7f9fb] border border-neutral-200 rounded-xl hover:bg-neutral-100 transition-colors group">
									<span class="material-symbols-outlined text-[#d90429] group-hover:scale-110 transition-transform"><?= esc_html($item['icon']); ?></span>
									<span class="text-sm font-semibold text-neutral-800"><?= esc_html($item['title']); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			
		</div>
	</div>
</section>
<?php endif; ?>
<?php endif; ?>

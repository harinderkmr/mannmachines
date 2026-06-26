<?php
/**
 * Template part for Service Cards Grid Section layout (e.g. typical industry applications)
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$style_mode = get_sub_field('style_mode');
if (empty($style_mode)) {
	$style_mode = 'light';
}

$list = [];
$acf_list = get_sub_field('list');
if (!empty($acf_list) && is_array($acf_list)) {
	foreach ($acf_list as $row) {
		if (!empty($row['title']) || !empty($row['description'])) {
			$list[] = [
				'title' => $row['title'],
				'description' => $row['description'],
				'icon' => !empty($row['icon']) ? $row['icon'] : 'precision_manufacturing'
			];
		}
	}
}

if (!empty($list)):
	?>
	<?php if ($style_mode === 'light'): ?>
		<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop pt-0">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="p-6 mb-8 bg-[#f7f9fb] border border-neutral-200 clear-both text-black">
					<?php if (!empty($title)): ?>
						<h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?></h3>
					<?php endif; ?>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-6 font-body-md text-surface-container-highest">
						<?php foreach ($list as $index => $app): ?>
							<?php
							$col_span_class = '';
							if ($index === count($list) - 1 && count($list) % 2 !== 0) {
								$col_span_class = ' md:col-span-2';
							}
							?>
							<div class="<?= $col_span_class; ?>">
								<?php if (!empty($app['title'])): ?>
									<h4 class="font-semibold text-black uppercase tracking-wide mb-1 text-sm">
										<?= esc_html($app['title']); ?>
									</h4>
								<?php endif; ?>
								<?php if (!empty($app['description'])): ?>
									<p class="leading-relaxed text-sm text-neutral-600"><?= esc_html($app['description']); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
	<?php else: // dark mode ?>
		<section class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop">
			<div class="max-w-[1280px] mx-auto w-full">
				<!-- Section Header -->
				<div class="mb-stack-lg flex justify-between items-end">
					<div>
						<span class="font-label-caps text-label-caps text-[#ef7201] block mb-2">OPERATING ENVIRONMENTS</span>
						<?php if (!empty($title)): ?>
							<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg uppercase m-0 text-white">
								<?= esc_html($title); ?>
							</h2>
						<?php endif; ?>
					</div>
					<div class="hidden md:block w-1/3 h-[2px] bg-outline-variant mb-4"></div>
				</div>

				<!-- Categories Grid -->
				<?php
				// Dynamic columns based on list count
				$grid_cols_class = 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-5';
				if (count($list) === 3) {
					$grid_cols_class = 'grid-cols-1 sm:grid-cols-3';
				} elseif (count($list) === 4) {
					$grid_cols_class = 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4';
				}
				?>
				<div class="grid <?= $grid_cols_class; ?> gap-4">
					<?php foreach ($list as $app): ?>
						<div
							class="bg-surface-container border border-outline-variant p-6 sm:p-8 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300 flex flex-col justify-between h-full min-h-[260px]">
							<div>
								<span
									class="material-symbols-outlined text-primary-container text-4xl mb-6 group-hover:text-white block"><?= esc_html($app['icon']); ?></span>
								<h3 class="font-headline-md text-xl uppercase mb-3 text-white group-hover:text-white">
									<?= esc_html($app['title']); ?>
								</h3>
								<p class="font-body-md text-sm text-tertiary group-hover:text-white/90">
									<?= esc_html($app['description']); ?>
								</p>
							</div>
							<div class="flex justify-end opacity-0 group-hover:opacity-100 transition-opacity mt-auto">
								<span class="material-symbols-outlined text-white text-2xl">arrow_outward</span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
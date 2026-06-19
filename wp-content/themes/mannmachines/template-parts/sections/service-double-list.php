<?php
/**
 * Template part for Service Double List Card layout
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode');
if (empty($style_mode)) {
	$style_mode = 'dark'; // Defaults to dark since the original was dark
}

$col_left_title = get_sub_field('col_left_title');
$col_left_list = [];
$acf_col_left = get_sub_field('col_left_list');
if (!empty($acf_col_left) && is_array($acf_col_left)) {
	foreach ($acf_col_left as $row) {
		if (!empty($row['item'])) {
			$col_left_list[] = $row['item'];
		}
	}
}

$col_right_title = get_sub_field('col_right_title');
$col_right_list = [];
$acf_col_right = get_sub_field('col_right_list');
if (!empty($acf_col_right) && is_array($acf_col_right)) {
	foreach ($acf_col_right as $row) {
		if (!empty($row['item'])) {
			$col_right_list[] = $row['item'];
		}
	}
}

if (!empty($col_left_list) || !empty($col_right_list)):
?>
<?php if ($style_mode === 'light'): ?>
<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop pt-0">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="p-6 bg-[#f7f9fb] border border-neutral-200 clear-both text-black grid grid-cols-1 xl:grid-cols-2 gap-10 lg:gap-12">
			<!-- Left Column -->
			<?php if (!empty($col_left_list)): ?>
				<div>
					<div class="flex items-center gap-3 mb-6 pb-4 border-b border-neutral-200">
						<span class="material-symbols-outlined text-[#68000e] text-xl">precision_manufacturing</span>
						<?php if (!empty($col_left_title)): ?>
							<h3 class="font-headline-md text-headline-md text-[#68000e] uppercase text-base md:text-lg font-bold"><?= esc_html($col_left_title); ?></h3>
						<?php endif; ?>
					</div>
					<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body-md text-surface-container-highest">
						<?php foreach ($col_left_list as $index => $item): ?>
							<?php
							$col_span_class = '';
							if ($index === count($col_left_list) - 1 && count($col_left_list) % 2 !== 0) {
								$col_span_class = ' md:col-span-2';
							}
							?>
							<div class="flex items-start gap-3<?= $col_span_class; ?>">
								<span class="material-symbols-outlined text-[#d90429] mt-0.5">check_circle</span>
								<span><?= esc_html($item); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<!-- Right Column -->
			<?php if (!empty($col_right_list)): ?>
				<div>
					<div class="flex items-center gap-3 mb-6 pb-4 border-b border-neutral-200">
						<span class="material-symbols-outlined text-[#68000e] text-xl">tune</span>
						<?php if (!empty($col_right_title)): ?>
							<h3 class="font-headline-md text-headline-md text-[#68000e] uppercase text-base md:text-lg font-bold"><?= esc_html($col_right_title); ?></h3>
						<?php endif; ?>
					</div>
					<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body-md text-surface-container-highest">
						<?php foreach ($col_right_list as $index => $item): ?>
							<?php
							$col_span_class = '';
							if ($index === count($col_right_list) - 1 && count($col_right_list) % 2 !== 0) {
								$col_span_class = ' md:col-span-2';
							}
							?>
							<div class="flex items-start gap-3<?= $col_span_class; ?>">
								<span class="material-symbols-outlined text-[#d90429] mt-0.5">check_circle</span>
								<span><?= esc_html($item); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php else: // dark mode ?>
<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop pt-0">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="relative overflow-hidden bg-[#0f0f10] border border-neutral-800 rounded-2xl shadow-2xl clear-both text-white font-body-md">
			<!-- Top Accent Gradient Bar -->
			<div class="h-1.5 w-full bg-gradient-to-r from-[#d90429] to-[#ef7201]"></div>
			
			<div class="p-8 md:p-10 grid grid-cols-1 xl:grid-cols-2 gap-10 lg:gap-12">
				<!-- Left Column -->
				<?php if (!empty($col_left_list)): ?>
					<div>
						<!-- Header with styled icon badge -->
						<div class="flex items-center gap-3 mb-6 pb-4 border-b border-neutral-800/80">
							<div class="p-2.5 bg-neutral-900 rounded-xl border border-neutral-800 flex items-center justify-center">
								<span class="material-symbols-outlined text-[#ef7201] text-xl block">precision_manufacturing</span>
							</div>
							<?php if (!empty($col_left_title)): ?>
								<h3 class="font-headline-md text-base md:text-lg uppercase tracking-wider text-white font-extrabold"><?= esc_html($col_left_title); ?></h3>
							<?php endif; ?>
						</div>
						
						<!-- 2-column Grid -->
						<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 font-body-md">
							<?php foreach ($col_left_list as $index => $item): ?>
								<?php
								$col_span_class = '';
								if ($index === count($col_left_list) - 1 && count($col_left_list) % 2 !== 0) {
									$col_span_class = ' md:col-span-2';
								}
								?>
								<div class="flex items-center gap-3 p-3 bg-neutral-900/40 border border-neutral-800/50 rounded-xl hover:bg-neutral-900/90 hover:border-[#ef7201]/30 hover:shadow-[0_0_15px_rgba(239,114,1,0.05)] transition-all duration-300 group<?= $col_span_class; ?>">
									<span class="flex items-center justify-center w-6 h-6 rounded-full bg-neutral-800 group-hover:bg-[#d90429] transition-all duration-300">
										<span class="material-symbols-outlined text-[10px] font-bold text-[#ef7201] group-hover:text-white transition-colors duration-300">check</span>
									</span>
									<span class="text-sm text-neutral-300 group-hover:text-white transition-colors duration-300"><?= esc_html($item); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
				
				<!-- Right Column -->
				<?php if (!empty($col_right_list)): ?>
					<div>
						<!-- Header with styled icon badge -->
						<div class="flex items-center gap-3 mb-6 pb-4 border-b border-neutral-800/80">
							<div class="p-2.5 bg-neutral-900 rounded-xl border border-neutral-800 flex items-center justify-center">
								<span class="material-symbols-outlined text-[#ef7201] text-xl block">tune</span>
							</div>
							<?php if (!empty($col_right_title)): ?>
								<h3 class="font-headline-md text-base md:text-lg uppercase tracking-wider text-white font-extrabold"><?= esc_html($col_right_title); ?></h3>
							<?php endif; ?>
						</div>
						
						<!-- 2-column Grid -->
						<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 font-body-md">
							<?php foreach ($col_right_list as $index => $item): ?>
								<?php
								$col_span_class = '';
								if ($index === count($col_right_list) - 1 && count($col_right_list) % 2 !== 0) {
									$col_span_class = ' md:col-span-2';
								}
								?>
								<div class="flex items-center gap-3 p-3 bg-neutral-900/40 border border-neutral-800/50 rounded-xl hover:bg-neutral-900/90 hover:border-[#ef7201]/30 hover:shadow-[0_0_15px_rgba(239,114,1,0.05)] transition-all duration-300 group<?= $col_span_class; ?>">
									<span class="flex items-center justify-center w-6 h-6 rounded-full bg-neutral-800 group-hover:bg-[#d90429] transition-all duration-300">
										<span class="material-symbols-outlined text-[10px] font-bold text-[#ef7201] group-hover:text-white transition-colors duration-300">check</span>
									</span>
									<span class="text-sm text-neutral-300 group-hover:text-white transition-colors duration-300"><?= esc_html($item); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
<?php endif; ?>

<?php
/**
 * Template part for Service Checklist Section layout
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
		if (!empty($row['item'])) {
			$list[] = $row['item'];
		}
	}
}

if (!empty($list)):
	?>
	<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop pt-0">
		<div class="max-w-[1280px] mx-auto w-full">
			<?php if ($style_mode === 'light'): ?>
				<div class="p-6 mb-8 bg-[#f7f9fb] border border-neutral-200 clear-both text-black">
					<?php if (!empty($title)): ?>
						<h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?></h3>
					<?php endif; ?>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-4 font-body-md text-surface-container-highest">
						<?php foreach ($list as $index => $item): ?>
							<?php
							$col_span_class = '';
							if ($index === count($list) - 1 && count($list) % 2 !== 0) {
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
			<?php else: // dark mode ?>
				<div
					class="relative overflow-hidden bg-[#0f0f10] border border-neutral-800 rounded-2xl shadow-2xl clear-both text-white font-body-md">
					<!-- Top Accent Gradient Bar -->
					<div class="h-1.5 w-full bg-gradient-to-r from-[#d90429] to-[#ef7201]"></div>

					<div class="p-8 md:p-10">
						<!-- Header with styled icon badge -->
						<div class="flex items-center gap-3 mb-6 pb-4 border-b border-neutral-800/80">
							<div
								class="p-2.5 bg-neutral-900 rounded-xl border border-neutral-800 flex items-center justify-center">
								<span class="material-symbols-outlined text-[#ef7201] text-xl block">rule</span>
							</div>
							<?php if (!empty($title)): ?>
								<h3
									class="font-headline-md text-base md:text-lg uppercase tracking-wider text-white font-extrabold">
									<?= esc_html($title); ?>
								</h3>
							<?php endif; ?>
						</div>

						<!-- 2-column Grid of Custom Chips -->
						<div class="grid grid-cols-1 md:grid-cols-2 gap-4 font-body-md">
							<?php foreach ($list as $index => $item): ?>
								<div
									class="flex items-center gap-3 p-3 bg-neutral-900/40 border border-neutral-800/50 rounded-xl hover:bg-neutral-900/90 hover:border-[#ef7201]/30 hover:shadow-[0_0_15px_rgba(239,114,1,0.05)] transition-all duration-300 group">
									<span
										class="flex items-center justify-center w-6 h-6 rounded-full bg-neutral-800 group-hover:bg-[#d90429] transition-all duration-300 flex-shrink-0">
										<span
											class="material-symbols-outlined text-[10px] font-bold text-[#ef7201] group-hover:text-white transition-colors duration-300">check</span>
									</span>
									<span
										class="text-sm text-neutral-300 group-hover:text-white transition-colors duration-300"><?= esc_html($item); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
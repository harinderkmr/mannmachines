<?php
/**
 * Template part for Machine Spec Dashboard layout (e.g. TUXCO disassembly machine)
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'dark';
$subtitle = get_sub_field('subtitle') ?: 'Heavy-Duty Infrastructure';
$title = get_sub_field('title') ?: 'TUXCO HO560 L9213';
$description = get_sub_field('description');
$accent_text = get_sub_field('accent_text');

$padding_top = get_sub_field('padding_top') ?: 'default';
$padding_bottom = get_sub_field('padding_bottom') ?: 'default';

// Map padding classes
$padding_class = '';
switch ($padding_top) {
	case 'none':
		$padding_class .= ' pt-0';
		break;
	case 'small':
		$padding_class .= ' pt-[60px]';
		break;
	case 'medium':
		$padding_class .= ' pt-20';
		break;
	case 'large':
		$padding_class .= ' pt-40';
		break;
	default:
		$padding_class .= ' pt-section-padding';
		break;
}

switch ($padding_bottom) {
	case 'none':
		$padding_class .= ' pb-0';
		break;
	case 'small':
		$padding_class .= ' pb-[60px]';
		break;
	case 'medium':
		$padding_class .= ' pb-20';
		break;
	case 'large':
		$padding_class .= ' pb-40';
		break;
	default:
		$padding_class .= ' pb-section-padding';
		break;
}

$metrics = [];
$acf_metrics = get_sub_field('metrics');
if (!empty($acf_metrics) && is_array($acf_metrics)) {
	foreach ($acf_metrics as $row) {
		if (!empty($row['label']) || !empty($row['value'])) {
			$metrics[] = [
				'icon' => !empty($row['icon']) ? $row['icon'] : 'settings',
				'label' => $row['label'],
				'value' => $row['value'],
				'sub_label' => !empty($row['sub_label']) ? $row['sub_label'] : ''
			];
		}
	}
}

if (!empty($title) || !empty($description) || !empty($metrics)):
?>
<?php if ($style_mode === 'dark'): ?>
<section class="bg-surface px-margin-mobile md:px-margin-desktop grid-pattern border-t border-outline-variant/30 <?= esc_attr(trim($padding_class)); ?>">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<!-- Left: Description and visual accents -->
			<div class="lg:col-span-7 space-y-6">
				<?php if (!empty($subtitle)): ?>
					<div class="flex items-center gap-4">
						<span class="h-[2px] w-8 bg-[#ef7201]"></span>
						<span class="font-label-caps text-label-caps text-[#ef7201] tracking-widest uppercase"><?= esc_html($subtitle); ?></span>
					</div>
				<?php endif; ?>
				<?php if (!empty($title)): ?>
					<h2 class="font-headline-lg text-headline-lg-mobile lg:text-[40px] uppercase text-white leading-tight"><?= esc_html($title); ?></h2>
				<?php endif; ?>
				<?php if (!empty($description)): ?>
					<p class="font-body-lg text-body-lg text-tertiary leading-relaxed">
						<?= wp_kses_post($description); ?>
					</p>
				<?php endif; ?>
				<?php if (!empty($accent_text)): ?>
					<div class="p-4 bg-surface-container/60 border border-outline-variant/30 rounded-xl border-l-4 border-l-[#d90429]">
						<p class="text-sm font-body-md text-on-surface-variant italic leading-relaxed">"<?= esc_html($accent_text); ?>"</p>
					</div>
				<?php endif; ?>
			</div>
			
			<!-- Right: Diagnostics dashboard metrics -->
			<?php if (!empty($metrics)): ?>
				<div class="lg:col-span-5 bg-surface-container border border-outline-variant/30 p-8 rounded-2xl relative shadow-2xl overflow-hidden">
					<div class="absolute right-0 top-0 w-24 h-24 bg-[#ef7201]/5 rounded-full blur-2xl"></div>
					<div class="font-label-caps text-[10px] text-neutral-500 mb-6 uppercase tracking-[0.2em] border-b border-outline-variant/20 pb-3 flex justify-between">
						<span>Machinery Diagnostics</span>
						<span class="text-[#ef7201] animate-pulse">● System Active</span>
					</div>
					
					<div class="space-y-4">
						<?php foreach ($metrics as $metric): ?>
							<div class="p-4 bg-[#131313]/60 border border-outline-variant/40 rounded-xl flex items-center justify-between group hover:border-[#ef7201]/30 transition-colors">
								<div class="flex items-center gap-3">
									<?php if (!empty($metric['icon'])): ?>
										<span class="material-symbols-outlined text-[#ef7201] text-2xl"><?= esc_html($metric['icon']); ?></span>
									<?php endif; ?>
									<span class="text-sm text-neutral-300 font-semibold"><?= esc_html($metric['label']); ?></span>
								</div>
								<div class="text-right">
									<span class="font-headline-md text-xl text-white font-black"><?= esc_html($metric['value']); ?></span>
									<?php if (!empty($metric['sub_label'])): ?>
										<span class="block text-[9px] text-neutral-500 uppercase tracking-wider"><?= esc_html($metric['sub_label']); ?></span>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php else: // light mode ?>
<section class="bg-white text-black px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
			<!-- Left: Description and visual accents -->
			<div class="lg:col-span-6 space-y-6">
				<?php if (!empty($subtitle)): ?>
					<div class="flex items-center gap-4">
						<span class="h-[2px] w-8 bg-[#ef7201]"></span>
						<span class="font-label-caps text-label-caps text-[#ef7201] tracking-widest uppercase"><?= esc_html($subtitle); ?></span>
					</div>
				<?php endif; ?>
				<?php if (!empty($title)): ?>
					<h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight"><?= esc_html($title); ?></h2>
				<?php endif; ?>
				<?php if (!empty($description)): ?>
					<p class="font-body-lg text-body-lg text-neutral-700 leading-relaxed">
						<?= wp_kses_post($description); ?>
					</p>
				<?php endif; ?>
				<?php if (!empty($accent_text)): ?>
					<div class="p-4 bg-[#f7f9fb] border border-neutral-200 rounded-xl border-l-4 border-l-[#d90429]">
						<p class="text-sm font-body-md text-neutral-600 italic leading-relaxed">"<?= esc_html($accent_text); ?>"</p>
					</div>
				<?php endif; ?>
			</div>
			
			<!-- Right: Clean technical table -->
			<?php if (!empty($metrics)): ?>
				<div class="lg:col-span-6 bg-[#f7f9fb] border border-neutral-200 rounded-xl overflow-hidden shadow-sm">
					<table class="w-full text-left border-collapse font-body-md">
						<thead>
							<tr class="bg-neutral-100 border-b border-neutral-200 text-[#68000e] font-bold text-sm">
								<th class="p-4">Specification Parameter</th>
								<th class="p-4 text-right">Capacity / Output</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($metrics as $metric): ?>
								<tr class="border-b border-neutral-200 last:border-0 hover:bg-neutral-50 transition-colors">
									<td class="p-4 flex items-center gap-3">
										<?php if (!empty($metric['icon'])): ?>
											<span class="material-symbols-outlined text-[#ef7201] text-xl"><?= esc_html($metric['icon']); ?></span>
										<?php endif; ?>
										<span class="font-semibold text-neutral-800 text-sm"><?= esc_html($metric['label']); ?></span>
									</td>
									<td class="p-4 text-right">
										<span class="font-bold text-neutral-900 text-base block"><?= esc_html($metric['value']); ?></span>
										<?php if (!empty($metric['sub_label'])): ?>
											<span class="text-[10px] text-neutral-500 font-semibold block uppercase tracking-wider"><?= esc_html($metric['sub_label']); ?></span>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php endif; ?>

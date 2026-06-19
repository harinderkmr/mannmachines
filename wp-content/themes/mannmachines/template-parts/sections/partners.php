<?php
/**
 * Template part for displaying the partners section layout using Tailwind
 *
 * @package MannMachines
 */

$subtitle    = get_sub_field('subtitle');
$title       = get_sub_field('title');
$description = get_sub_field('description');
$logos       = get_sub_field('logos');
$stats       = get_sub_field('stats');

$logo_items = [];

if (!empty($logos)) {
	foreach ($logos as $logo) {
		$logo_type = isset($logo['logo_type']) ? $logo['logo_type'] : 'image';
		if ($logo_type === 'code' && !empty($logo['code'])) {
			$logo_items[] = $logo['code'];
		} elseif ($logo_type === 'image' && !empty($logo['image'])) {
			$logo_items[] = '<img src="' . esc_url($logo['image']['url']) . '" alt="' . esc_attr($logo['image']['alt'] ? $logo['image']['alt'] : 'Partner logo') . '" class="h-12 object-contain" />';
		}
	}
}

// Fallback to original 10 logos if no logos are configured in the page section
if (empty($logo_items)) {
	$logo_items = [
		// Logo 1: Parker
		'<div class="bg-black px-3 py-1.5 flex items-center justify-center">
			<svg class="h-6 w-20" viewBox="0 0 100 28" fill="none" xmlns="http://www.w3.org/2000/svg">
				<text x="32" y="20" fill="#ffffff" font-family="\'Helvetica Neue\', Arial, sans-serif" font-weight="bold" font-size="17" letter-spacing="-0.5px">arker</text>
				<path d="M8 5h10c2.5 0 4.5 2 4.5 4.5S20.5 14 18 14h-6v9H8V5zm4 6h6c0.8 0 1.5-0.7 1.5-1.5S18.8 8 18 8h-6v3z" fill="#ffffff" />
				<path d="M14.5 9.5l3.5-1.5-3.5-1.5v3z" fill="#000000" />
			</svg>
		</div>',
		// Logo 2: Rexroth
		'<div class="text-center">
			<div class="text-[16px] font-black text-black tracking-tight leading-none font-headline-md">Rexroth</div>
			<div class="text-[8px] font-bold text-neutral-500 uppercase tracking-widest mt-0.5 font-label-caps">Bosch Group</div>
		</div>',
		// Logo 3: Eaton
		'<svg class="h-6 w-20" viewBox="0 0 100 28" fill="none" xmlns="http://www.w3.org/2000/svg">
			<text x="2" y="21" fill="#131313" font-family="\'Impact\', Arial Black, sans-serif" font-size="24" font-weight="900" letter-spacing="1px">EAT</text>
			<circle cx="68" cy="14" r="8" stroke="#131313" stroke-width="4.5" fill="none" />
			<path d="M68 6l8 16" stroke="#ffffff" stroke-width="2.5" />
			<text x="82" y="21" fill="#131313" font-family="\'Impact\', Arial Black, sans-serif" font-size="24" font-weight="900">N</text>
		</svg>',
		// Logo 4: Danfoss
		'<span class="text-black font-extrabold text-[20px] tracking-tight italic" style="font-family: \'Times New Roman\', Times, serif;">Danfoss</span>',
		// Logo 5: Hydac
		'<div class="bg-black rounded-full px-4 py-1.5">
			<span class="text-white font-headline-md font-black text-[11px] tracking-[0.15em] leading-none">HYDAC</span>
		</div>',
		// Logo 6: Kawasaki
		'<div class="flex items-center gap-1">
			<div class="flex flex-col gap-[2px] w-4">
				<div class="h-[3px] bg-black w-full"></div>
				<div class="h-[3px] bg-black w-2/3"></div>
			</div>
			<span class="text-black font-headline-md font-black text-[13px] tracking-tighter">Kawasaki</span>
		</div>',
		// Logo 7: Yuken
		'<span class="text-black font-headline-md font-extrabold text-[16px] tracking-[0.05em] uppercase italic">Yuken</span>',
		// Logo 8: Nachi
		'<span class="text-black font-headline-md font-black text-[18px] tracking-[0.05em]">NACHi</span>',
		// Logo 9: Stauff
		'<div class="border border-black px-3 py-1 flex items-center gap-1">
			<span class="text-black font-headline-md font-black text-[12px] tracking-widest">STAUFF</span>
			<span class="text-[6px] self-start font-bold">®</span>
		</div>',
		// Logo 10: Donaldson
		'<div class="flex items-center gap-1">
			<svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<circle cx="12" cy="12" r="10" stroke="black" stroke-width="3" />
				<circle cx="12" cy="12" r="5" fill="black" />
			</svg>
			<div class="text-left leading-none">
				<div class="text-black font-headline-md font-bold text-[11px] tracking-tight">Donaldson</div>
				<div class="text-neutral-500 font-label-caps text-[5px] uppercase tracking-widest mt-0.5">Filtration</div>
			</div>
		</div>'
	];
}
?>

<section class="bg-[#f9f9f9] text-black py-16 px-margin-mobile md:px-margin-desktop border-b border-outline-variant/20">
	<div class="max-w-[1440px] mx-auto">
		<!-- Header -->
		<div class="mb-10 text-center">
			<?php if ($subtitle): ?>
				<span class="font-label-caps text-label-caps text-primary-container block mb-4 uppercase tracking-widest text-center"><?= esc_html($subtitle); ?></span>
			<?php endif; ?>
			
			<?php if ($title): ?>
				<h2 class="font-headline-lg text-headline-lg uppercase mb-4 leading-tight text-center"><?= esc_html($title); ?></h2>
			<?php endif; ?>
			
			<div class="w-16 h-1 orange-red-gradient rounded-full mx-auto mb-6"></div>
			
			<?php if ($description): ?>
				<p class="font-body-lg text-body-lg text-surface-container-highest max-w-3xl mx-auto text-center"><?= esc_html($description); ?></p>
			<?php endif; ?>
		</div>

		<!-- Auto-scrolling Logos -->
		<?php if (!empty($logo_items)): ?>
			<div class="marquee">
				<!-- Group 1 -->
				<div class="marquee-content gap-4 pr-4">
					<?php foreach ($logo_items as $logo_html): ?>
						<div class="bg-white border border-neutral-200 flex-shrink-0 flex items-center justify-center p-3 h-20 w-40 hover:shadow-md transition-all duration-300">
							<?= $logo_html; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<!-- Group 2 (Duplicate for loop) -->
				<div class="marquee-content gap-4 pr-4" aria-hidden="true">
					<?php foreach ($logo_items as $logo_html): ?>
						<div class="bg-white border border-neutral-200 flex-shrink-0 flex items-center justify-center p-3 h-20 w-40 hover:shadow-md transition-all duration-300">
							<?= $logo_html; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- Bottom Stats Row -->
		<?php if (!empty($stats)): ?>
			<div class="border-t border-neutral-200 mt-10 pt-8">
				<div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 items-center">
					<?php foreach ($stats as $index => $stat): ?>
						<div class="relative flex items-center justify-center gap-4 px-4">
							<?php if (!empty($stat['icon'])): ?>
								<span class="material-symbols-outlined text-[#ef7201] text-4xl"><?= esc_html($stat['icon']); ?></span>
							<?php endif; ?>
							<div class="text-left">
								<div class="text-black font-stat-lg text-[24px] font-black leading-none"><?= esc_html($stat['number']); ?></div>
								<div class="text-neutral-500 font-label-caps text-[10px] tracking-wider uppercase mt-1"><?= esc_html($stat['label']); ?></div>
							</div>
							<?php if ($index < count($stats) - 1): ?>
								<!-- Border separator display -->
								<div class="absolute right-0 top-1/2 -translate-y-1/2 h-8 w-[3px] orange-red-gradient rounded-full <?= ($index === 1) ? 'hidden md:block' : 'block'; ?>"></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

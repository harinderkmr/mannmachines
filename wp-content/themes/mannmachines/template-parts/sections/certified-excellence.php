<?php
/**
 * Template part for displaying the Certified for Excellence section layout
 *
 * @package MannMachines
 */

$title    = get_sub_field('title');
$subtitle = get_sub_field('subtitle');

$cert_1_name  = get_sub_field('cert_1_name');
$cert_1_sub   = get_sub_field('cert_1_sub');
$cert_1_desc  = get_sub_field('cert_1_desc');
$cert_1_image = get_sub_field('cert_1_image');

$cert_2_name  = get_sub_field('cert_2_name');
$cert_2_sub   = get_sub_field('cert_2_sub');
$cert_2_desc  = get_sub_field('cert_2_desc');
$cert_2_image = get_sub_field('cert_2_image');

$why_title   = get_sub_field('why_title');
$why_reasons = get_sub_field('why_reasons');

// Fallbacks
if (empty($title)) {
	$title = 'Certified for Excellence';
}
if (empty($subtitle)) {
	$subtitle = 'Quality Standards & Technical Compliance';
}

if (empty($cert_1_name)) {
	$cert_1_name = 'AS9100D';
}
if (empty($cert_1_sub)) {
	$cert_1_sub = 'Quality Management';
}
if (empty($cert_1_desc)) {
	$cert_1_desc = 'Aerospace Industry Standard';
}
$cert_1_img_url = !empty($cert_1_image) ? $cert_1_image['url'] : get_template_directory_uri() . '/assets/images/iso-mann-hudraulics.jpg';

if (empty($cert_2_name)) {
	$cert_2_name = 'CGP';
}
if (empty($cert_2_sub)) {
	$cert_2_sub = 'Controlled Goods Program';
}
if (empty($cert_2_desc)) {
	$cert_2_desc = 'Technical Compliance';
}
$cert_2_img_url = !empty($cert_2_image) ? $cert_2_image['url'] : get_template_directory_uri() . '/assets/images/certificate-of-controlled-goods.jpg';

if (empty($why_title)) {
	$why_title = 'Why Industry Leaders Choose Mann?';
}
if (empty($why_reasons)) {
	$why_reasons = [
		['reason' => '20+ Years Experience'],
		['reason' => 'Trusted Supplier Status'],
		['reason' => '100% Satisfaction Guarantee'],
		['reason' => 'Personalized Solutions'],
		['reason' => 'Global Logistics Support'],
		['reason' => 'AS9100D Certified Quality']
	];
}
?>

<section id="certified-excellence" class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop font-body-md">
	<div class="max-w-[1280px] mx-auto w-full">
		<div class="flex items-stretch gap-6 mb-12">
			<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
			<div>
				<h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight">
					<?= esc_html($title); ?>
				</h2>
				<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
					<?= esc_html($subtitle); ?>
				</p>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<!-- Certification Card 1 -->
			<button id="btn-cert-as9100" type="button" class="w-full p-12 bg-[#f7f9fb] flex flex-col justify-center items-center text-center border border-neutral-200 group transition-all hover:border-[#ef7201]/50 hover:shadow-md active:scale-[0.98] duration-300 cursor-pointer" data-img-url="<?= esc_url($cert_1_img_url); ?>" data-cert-title="<?= esc_attr($cert_1_name); ?> Certification" data-cert-subtitle="<?= esc_attr($cert_1_sub); ?>">
				<div class="mb-6 px-6 py-2 bg-[#d90429]/10 border border-[#d90429]/30 text-[#d90429] font-bold text-2xl font-display-lg tracking-widest transition-all group-hover:bg-[#d90429]/20">
					<?= esc_html($cert_1_name); ?>
				</div>
				<h4 class="font-headline-md text-headline-md text-[#68000e] mb-4"><?= esc_html($cert_1_sub); ?></h4>
				<p class="font-label-caps text-label-caps text-surface-variant block uppercase mb-4"><?= esc_html($cert_1_desc); ?></p>
				<span class="inline-flex items-center gap-1 text-xs font-bold text-[#ef7201] uppercase tracking-wider group-hover:translate-x-1 transition-transform">
					View Certificate
					<span class="material-symbols-outlined text-sm">arrow_forward</span>
				</span>
			</button>

			<!-- Certification Card 2 -->
			<button id="btn-cert-cgp" type="button" class="w-full p-12 bg-[#f7f9fb] flex flex-col justify-center items-center text-center border border-neutral-200 group transition-all hover:border-[#ef7201]/50 hover:shadow-md active:scale-[0.98] duration-300 cursor-pointer" data-img-url="<?= esc_url($cert_2_img_url); ?>" data-cert-title="<?= esc_attr($cert_2_name); ?> Certification" data-cert-subtitle="<?= esc_attr($cert_2_sub); ?>">
				<div class="mb-6 px-6 py-2 bg-[#ef7201]/10 border border-[#ef7201]/30 text-[#ef7201] font-bold text-2xl font-display-lg tracking-widest transition-all group-hover:bg-[#ef7201]/20">
					<?= esc_html($cert_2_name); ?>
				</div>
				<h4 class="font-headline-md text-headline-md text-[#68000e] mb-4"><?= esc_html($cert_2_sub); ?></h4>
				<p class="font-label-caps text-label-caps text-surface-variant block uppercase mb-4"><?= esc_html($cert_2_desc); ?></p>
				<span class="inline-flex items-center gap-1 text-xs font-bold text-[#ef7201] uppercase tracking-wider group-hover:translate-x-1 transition-transform">
					View Certificate
					<span class="material-symbols-outlined text-sm">arrow_forward</span>
				</span>
			</button>

			<!-- Why Choose Mann checklist -->
			<div class="md:col-span-2 p-12 bg-[#f7f9fb] border border-neutral-200 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden group hover:border-[#ef7201]/50 hover:shadow-md transition-all duration-300">
				<div class="absolute left-0 top-0 w-1 h-full orange-red-gradient"></div>
				<div class="w-full">
					<h3 class="font-headline-md text-headline-md mb-6 text-[#68000e] uppercase"><?= esc_html($why_title); ?></h3>
					<?php if (!empty($why_reasons)): ?>
						<div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
							<?php foreach ($why_reasons as $reason): ?>
								<div class="flex items-center gap-3">
									<span class="material-symbols-outlined text-[#d90429] text-sm">check_circle</span>
									<span class="font-body-md text-surface-container-highest"><?= esc_html($reason['reason']); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Lightbox Modal Markup (Shared layout) -->
<div id="certifications-modal" class="fixed inset-0 z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300" role="dialog" aria-modal="true" aria-labelledby="modal-title">
	<!-- Modal Backdrop -->
	<div id="modal-backdrop" class="absolute inset-0 bg-black/85 backdrop-blur-md"></div>
	
	<!-- Modal Content Container -->
	<div id="modal-container" class="relative bg-surface-container border border-outline-variant/30 rounded-2xl w-full max-w-4xl mx-4 md:mx-6 h-[85vh] flex flex-col shadow-2xl overflow-hidden transform scale-95 transition-all duration-300 z-10">
		
		<!-- Modal Header -->
		<div class="flex items-center justify-between p-6 border-b border-outline-variant/20 gap-4">
			<div>
				<h3 id="modal-title" class="font-headline-md text-headline-md text-white uppercase tracking-wider flex items-center gap-2 text-lg md:text-xl">
					<span class="material-symbols-outlined text-[#ef7201] text-2xl md:text-3xl">verified</span>
					Official Certification
				</h3>
				<p id="modal-subtitle" class="text-tertiary text-xs md:text-sm mt-1">Mann Hydraulics Quality Assurance & Compliance Documentation</p>
			</div>
			
			<!-- Close Button -->
			<button id="close-modal-btn" class="flex items-center justify-center p-2 rounded-full bg-surface-container-high hover:bg-neutral-800 text-on-surface hover:text-white transition-all duration-200 cursor-pointer" aria-label="Close modal">
				<span class="material-symbols-outlined text-2xl">close</span>
			</button>
		</div>

		<!-- Document Viewer Body -->
		<div class="flex-1 overflow-y-auto p-6 flex flex-col items-center justify-center bg-surface-container-lowest">
			<div class="w-full h-full flex flex-col items-center justify-center gap-4">
				<div class="relative group max-h-[45vh] sm:max-h-[52vh] overflow-hidden border border-outline-variant/20 rounded-lg shadow-lg bg-neutral-950 flex items-center justify-center">
					<img id="modal-cert-img" src="" alt="Certification" class="max-h-[45vh] sm:max-h-[52vh] w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]">
				</div>
				<div class="flex gap-4 mt-2">
					<a id="modal-open-link" href="" target="_blank" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-high hover:bg-neutral-800 border border-outline-variant/30 text-xs md:text-sm font-semibold text-white no-underline transition-all">
						<span class="material-symbols-outlined text-lg">open_in_new</span>
						Open in New Tab
					</a>
					<a id="modal-download-link" href="" download class="flex items-center gap-2 px-4 py-2.5 rounded-lg orange-red-gradient text-white text-xs md:text-sm font-semibold no-underline transition-all hover:brightness-110">
						<span class="material-symbols-outlined text-lg">download</span>
						Download Document
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

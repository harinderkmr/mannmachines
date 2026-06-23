<?php
/**
 * Template part for displaying the quality & certifications section layout using Tailwind
 *
 * @package MannMachines
 */

$subtitle = get_sub_field('subtitle');
$title = get_sub_field('title');
$desc = get_sub_field('description');
$image = get_sub_field('image');
$cmm_val = get_sub_field('cmm_value');
$cmm_lbl = get_sub_field('cmm_label');
$features = get_sub_field('features');
$btn = get_sub_field('button');

// Modal ACF fields
$modal_title = get_sub_field('modal_title');
$modal_subtitle = get_sub_field('modal_subtitle');
$tab1_label = get_sub_field('tab_1_label');
$tab1_image = get_sub_field('tab_1_image');
$tab2_label = get_sub_field('tab_2_label');
$tab2_image = get_sub_field('tab_2_image');

// Fallbacks matching design
if (empty($subtitle)) {
	$subtitle = 'Certified Standards';
}
if (empty($title)) {
	$title = 'Inspection + Quality Assurance';
}
if (empty($desc)) {
	$desc = 'Our priority is providing superior Quality Control. As an AS9100D and CGP certified facility, we maintain rigorous documentation and inspection protocols to ensure every part meets exact specifications.';
}
if (empty($cmm_val)) {
	$cmm_val = '0.001mm';
}
if (empty($cmm_lbl)) {
	$cmm_lbl = 'CMM Precision Tolerance';
}
if (empty($features)) {
	$features = [
		[
			'icon' => 'verified',
			'title' => 'AS9100D Certified',
			'description' => 'Meeting international aerospace quality management standards.'
		],
		[
			'icon' => 'precision_manufacturing',
			'title' => 'CGP Certified',
			'description' => 'In-house Coordinate Measuring Machine inspection services.'
		]
	];
}

$image_url = !empty($image) ? $image['url'] : get_template_directory_uri() . '/assets/images/building.png';
$image_alt = !empty($image) && !empty($image['alt']) ? $image['alt'] : 'Inspection Quality Assurance';

$btn_title = 'View Certifications';
if (!empty($btn)) {
	if (is_array($btn)) {
		$btn_title = !empty($btn['title']) ? $btn['title'] : 'View Certifications';
	} else {
		$btn_title = $btn;
	}
}

// Modal Fallbacks
if (empty($modal_title)) {
	$modal_title = 'Official Certifications';
}
if (empty($modal_subtitle)) {
	$modal_subtitle = 'Mann Hydraulics Quality Assurance & Compliance Documentation';
}
if (empty($tab1_label)) {
	$tab1_label = 'ISO 9001 / AS9100D';
}
if (empty($tab2_label)) {
	$tab2_label = 'Controlled Goods (CGP)';
}

$tab1_image_url = !empty($tab1_image) ? $tab1_image['url'] : get_template_directory_uri() . '/assets/images/iso-mann-hudraulics.jpg';
$tab1_image_alt = !empty($tab1_image) && !empty($tab1_image['alt']) ? $tab1_image['alt'] : 'ISO 9001 / AS9100D Certification';

$tab2_image_url = !empty($tab2_image) ? $tab2_image['url'] : get_template_directory_uri() . '/assets/images/certificate-of-controlled-goods.jpg';
$tab2_image_alt = !empty($tab2_image) && !empty($tab2_image['alt']) ? $tab2_image['alt'] : 'Controlled Goods Program Certification';
?>

<section id="certifications"
	class="bg-background py-section-padding px-margin-mobile md:px-margin-desktop overflow-hidden">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg items-center">
		<!-- Left Side: Image and precision badge -->
		<div class="lg:col-span-6 relative p-8">
			<div class="absolute top-2 left-2 w-40 h-40 border-l-4 border-t-4 border-[#ef7201] z-10"></div>

			<img class="w-full h-auto object-cover relative z-20" src="<?= esc_url($image_url); ?>"
				alt="<?= esc_attr($image_alt); ?>" />

			<!-- CMM precision badge -->
			<?php if ($cmm_val): ?>
				<div class="absolute bottom-2 right-2 orange-red-gradient p-6 md:p-8 z-30">
					<span class="font-stat-lg text-stat-lg text-white block leading-none"><?= esc_html($cmm_val); ?></span>
					<?php if ($cmm_lbl): ?>
						<span
							class="font-label-caps text-label-caps text-white/70 block uppercase mt-2"><?= esc_html($cmm_lbl); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Right Side: Text details and features -->
		<div class="lg:col-span-6 text-white">
			<?php if ($subtitle): ?>
				<span
					class="font-label-caps text-label-caps text-primary-container block mb-4"><?= esc_html($subtitle); ?></span>
			<?php endif; ?>

			<?php if ($title): ?>
				<h2 class="font-headline-lg text-headline-lg uppercase mb-8 leading-tight"><?= esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if ($desc): ?>
				<p class="font-body-lg text-body-lg text-tertiary mb-10">
					<?= wp_kses_post($desc); ?>
				</p>
			<?php endif; ?>

			<!-- Features sub-grid -->
			<?php if (!empty($features)): ?>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12">
					<?php foreach ($features as $feat): ?>
						<div class="flex items-start gap-4">
							<?php if (!empty($feat['icon'])): ?>
								<span
									class="material-symbols-outlined text-primary-container text-3xl"><?= esc_html($feat['icon']); ?></span>
							<?php endif; ?>
							<div>
								<h4 class="font-headline-md text-headline-md uppercase mb-2"><?= esc_html($feat['title']); ?>
								</h4>
								<p class="text-tertiary text-sm"><?= esc_html($feat['description']); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Action Button -->
			<button id="view-certifications-btn"
				class="border-none orange-red-gradient text-white px-8 py-4 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hover:brightness-110">
				<?= esc_html($btn_title); ?>
			</button>
		</div>
	</div>
</section>

<!-- Certifications Modal -->
<div id="certifications-modal"
	class="fixed inset-0 z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300"
	role="dialog" aria-modal="true" aria-labelledby="modal-title">
	<!-- Modal Backdrop -->
	<div id="modal-backdrop" class="absolute inset-0 bg-black/85 backdrop-blur-md"></div>

	<!-- Modal Content Container -->
	<div id="modal-container"
		class="relative bg-surface-container border border-outline-variant/30 rounded-2xl w-full max-w-4xl mx-4 md:mx-6 h-[85vh] flex flex-col shadow-2xl overflow-hidden transform scale-95 transition-all duration-300 z-10 text-white">

		<!-- Modal Header -->
		<div class="flex items-center justify-between p-6 border-b border-outline-variant/20 gap-4">
			<div>
				<h3 id="modal-title"
					class="font-headline-md text-headline-md text-white uppercase tracking-wider flex items-center gap-2 text-lg md:text-xl">
					<span class="material-symbols-outlined text-[#ef7201] text-2xl md:text-3xl">verified</span>
					<?= esc_html($modal_title); ?>

									</h3>
				<p class="text-tertiary text-xs md:text-sm mt-1"><?= esc_html($modal_subtitle); ?></p>
			</div>

			<!-- Close Button -->
			<button id="close-modal-btn"
				class="flex items-center justify-center p-2 rounded-full bg-surface-container-high hover:bg-neutral-800 text-on-surface hover:text-white transition-all duration-200"
				aria-label="Close modal">
				<span class="material-symbols-outlined text-2xl">close</span>
			</button>
		</div>

		<!-- Segmented Control for Tabs -->
		<div class="flex justify-center p-4 bg-surface-container-low border-b border-outline-variant/10">
			<div
				class="bg-surface-container-high p-1 rounded-xl flex gap-1 border border-outline-variant/20 max-w-md w-full">
				<button id="tab-iso-btn"
						class="flex-1 text-center py-2 rounded-lg font-label-caps text-[10px] md:text-xs tracking-wider uppercase font-bold text-white transition-all orange-red-gradient shadow-sm">
						<?= esc_html($tab1_label); ?>
					</button>
				<button id="tab-cgp-btn"
					class="flex-1 text-center py-2 rounded-lg font-label-caps text-[10px] md:text-xs tracking-wider uppercase font-bold text-neutral-400 hover:text-white transition-all">
					<?= esc_html($tab2_label); ?>
				</button>
			</div>
		</div>

		<!-- Document Viewer Body -->
		<div class="flex-1 overflow-y-auto p-6 flex flex-col items-center justify-center bg-surface-container-lowest">
			<!-- ISO Certificate -->
			<div id="cert-iso-view" class="w-full h-full flex flex-col items-center justify-center gap-4">
				<div
					class="relative group max-h-[45vh] sm:max-h-[50vh] overflow-hidden border border-outline-variant/20 rounded-lg shadow-lg bg-neutral-950 flex items-center justify-center">
					<img src="<?= esc_url($tab1_image_url); ?>" alt="<?= esc_attr($tab1_image_alt); ?>"
						class="max-h-[45vh] sm:max-h-[50vh] w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]">
				</div>
				<div class="flex gap-4 mt-2">
					<a href="<?= esc_url($tab1_image_url); ?>" target="_blank"
						class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-high hover:bg-neutral-800 border border-outline-variant/30 text-xs md:text-sm font-semibold transition-all no-underline text-white">
						<span class="material-symbols-outlined text-lg">open_in_new</span>
						Open in New Tab
					</a>
					<a href="<?= esc_url($tab1_image_url); ?>" download
						class="flex items-center gap-2 px-4 py-2.5 rounded-lg orange-red-gradient text-white text-xs md:text-sm font-semibold transition-all hover:brightness-110 no-underline">
						<span class="material-symbols-outlined text-lg">download</span>
						Download Document
					</a>
				</div>
			</div>

			<!-- CGP Certificate (Hidden by default) -->
			<div id="cert-cgp-view" class="w-full h-full flex flex-col items-center justify-center gap-4 hidden">
				<div
					class="relative group max-h-[45vh] sm:max-h-[50vh] overflow-hidden border border-outline-variant/20 rounded-lg shadow-lg bg-neutral-950 flex items-center justify-center">
					<img src="<?= esc_url($tab2_image_url); ?>" alt="<?= esc_attr($tab2_image_alt); ?>"
						class="max-h-[45vh] sm:max-h-[50vh] w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]">
				</div>
				<div class="flex gap-4 mt-2">
					<a href="<?= esc_url($tab2_image_url); ?>" target="_blank"
						class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-high hover:bg-neutral-800 border border-outline-variant/30 text-xs md:text-sm font-semibold transition-all no-underline text-white">
						<span class="material-symbols-outlined text-lg">open_in_new</span>
						Open in New Tab
					</a>
					<a href="<?= esc_url($tab2_image_url); ?>" download
						class="flex items-center gap-2 px-4 py-2.5 rounded-lg orange-red-gradient text-white text-xs md:text-sm font-semibold transition-all hover:brightness-110 no-underline">
						<span class="material-symbols-outlined text-lg">download</span>
						Download Document
					</a>
				</div>
			</div>
		</div>

	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', () => {
		const certsModal = document.getElementById('certifications-modal');
		const modalContainer = document.getElementById('modal-container');
		const viewCertsBtn = document.getElementById('view-certifications-btn');
		const closeModalBtn = document.getElementById('close-modal-btn');
		const modalBackdrop = document.getElementById('modal-backdrop');
		const tabIsoBtn = document.getElementById('tab-iso-btn');
		const tabCgpBtn = document.getElementById('tab-cgp-btn');
		const certIsoView = document.getElementById('cert-iso-view');
		const certCgpView = document.getElementById('cert-cgp-view');

		function selectIso() {
			tabIsoBtn.classList.add('orange-red-gradient', 'text-white', 'shadow-sm');
			tabIsoBtn.classList.remove('text-neutral-400', 'hover:text-white');
			tabCgpBtn.classList.remove('orange-red-gradient', 'text-white', 'shadow-sm');
			tabCgpBtn.classList.add('text-neutral-400', 'hover:text-white');

			certIsoView.classList.remove('hidden');
			certCgpView.classList.add('hidden');
		}

		function selectCgp() {
			tabCgpBtn.classList.add('orange-red-gradient', 'text-white', 'shadow-sm');
			tabCgpBtn.classList.remove('text-neutral-400', 'hover:text-white');
			tabIsoBtn.classList.remove('orange-red-gradient', 'text-white', 'shadow-sm');
			tabIsoBtn.classList.add('text-neutral-400', 'hover:text-white');

			certCgpView.classList.remove('hidden');
			certIsoView.classList.add('hidden');
		}

		function openModal() {
			certsModal.classList.remove('opacity-0', 'pointer-events-none');
			certsModal.classList.add('opacity-100', 'pointer-events-auto');
			modalContainer.classList.remove('scale-95');
			modalContainer.classList.add('scale-100');
			document.body.classList.add('overflow-hidden');
			selectIso(); // Default to first tab
		}

		function closeModal() {
			certsModal.classList.add('opacity-0', 'pointer-events-none');
			certsModal.classList.remove('opacity-100', 'pointer-events-auto');
			modalContainer.classList.remove('scale-100');
			modalContainer.classList.add('scale-95');
			document.body.classList.remove('overflow-hidden');
		}

		if (viewCertsBtn) {
			viewCertsBtn.addEventListener('click', openModal);
		}
		if (closeModalBtn) {
			closeModalBtn.addEventListener('click', closeModal);
		}
		if (modalBackdrop) {
			modalBackdrop.addEventListener('click', closeModal);
		}
		if (tabIsoBtn) {
			tabIsoBtn.addEventListener('click', selectIso);
		}
		if (tabCgpBtn) {
			tabCgpBtn.addEventListener('click', selectCgp);
		}

		// Escape key to close modal
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && certsModal && !certsModal.classList.contains('pointer-events-none')) {
				closeModal();
			}
		});
	});
</script>
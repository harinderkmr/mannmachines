<?php
/**
 * Template Name: Contact Us
 *
 * @package MannMachines
 */

get_header('two');

// Fetch Hero Fields
$hero_badge = get_field('contact_hero_badge') ?: 'CONTACT MANN HYDRAULICS';
$hero_title = get_field('contact_hero_title') ?: 'GET IN TOUCH';
$hero_colored_title = get_field('contact_hero_colored_title') ?: 'WITH OUR TEAM';
$hero_description = get_field('contact_hero_description') ?: 'Whether you need hydraulic cylinder services, CNC machining, fabrication, custom manufacturing, or quality inspection, our team is ready to discuss your project requirements.';

$hero_bg_field = get_field('contact_hero_background');
if (!empty($hero_bg_field)) {
	$hero_bg_url = is_array($hero_bg_field) ? $hero_bg_field['url'] : $hero_bg_field;
	$hero_bg_alt = is_array($hero_bg_field) && !empty($hero_bg_field['alt']) ? $hero_bg_field['alt'] : 'Mann Hydraulics Workshop';
} else {
	$hero_bg_url = get_template_directory_uri() . '/assets/images/workshop.jpg';
	$hero_bg_alt = 'Mann Hydraulics Workshop';
}

// Fetch Contact Cards
$info_phone = get_field('contact_info_phone') ?: '905-488-MANN (6266)';
$info_phone_link = get_field('contact_info_phone_link') ?: 'tel:905-488-6266';
$info_email = get_field('contact_info_email') ?: 'sales@mannhydraulics.com';
$info_location = get_field('contact_info_location') ?: "245 Advanced Blvd,\nBrampton, Ontario L6T 4J2";

// Fetch Form Fields
$form_title = get_field('contact_form_title') ?: 'SEND A MESSAGE';
$form_subtitle = get_field('contact_form_subtitle') ?: 'Fill out the form below and we will get back to you shortly.';
$form_shortcode = get_field('contact_form_shortcode');

// Fetch Why Work With Us Fields
$why_title = get_field('contact_why_title') ?: 'Why Work With Mann Hydraulics';

$why_features = [];
if (have_rows('contact_why_features')) {
	while (have_rows('contact_why_features')) {
		the_row();
		$why_features[] = [
			'icon' => get_sub_field('icon') ?: 'check_circle',
			'title' => get_sub_field('title'),
			'description' => get_sub_field('description'),
		];
	}
} else {
	// Fallback to defaults matching the HTML design exactly
	$why_features = [
		[
			'icon' => 'check_circle',
			'title' => '40+ Years Experience',
			'description' => 'Four decades of industry-leading expertise.',
		],
		[
			'icon' => 'check_circle',
			'title' => 'Precision Manufacturing',
			'description' => 'High-tolerance machining and fabrication.',
		],
		[
			'icon' => 'check_circle',
			'title' => 'Certified Quality',
			'description' => 'Rigorous inspection and verification.',
		],
		[
			'icon' => 'check_circle',
			'title' => 'Fast Turnaround',
			'description' => 'Efficient project planning and delivery.',
		],
		[
			'icon' => 'check_circle',
			'title' => 'Custom Engineering',
			'description' => 'Tailored systems built to your specs.',
		],
		[
			'icon' => 'check_circle',
			'title' => 'North America Wide',
			'description' => 'Seamless service across US and Canada.',
		],
	];
}
?>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section
		class="relative min-h-[60vh] w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop pt-32 pb-20 overflow-hidden">
		<div class="absolute inset-0 z-0">
			<img id="contact-hero-img"
				class="w-full h-full object-cover opacity-30 mix-blend-luminosity transition-transform duration-300 ease-out"
				src="<?= esc_url($hero_bg_url); ?>" alt="<?= esc_attr($hero_bg_alt); ?>" />
			<div class="absolute inset-0 bg-gradient-to-r from-background via-background/90 to-transparent z-10"></div>
		</div>
		<div class="relative z-20 max-w-4xl w-full">
			<nav
				class="flex items-center gap-3 font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-6">
				<a class="hover:text-primary transition-colors text-on-surface no-underline"
					href="<?= esc_url(home_url('/')); ?>">Home</a>
				<span>&gt;</span>
				<span class="text-primary cursor-default">Contact Us</span>
			</nav>
			<span
				class="font-label-caps text-xs text-[#ef7201] tracking-widest uppercase font-bold block mb-3"><?= esc_html($hero_badge); ?></span>
			<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg uppercase leading-tight mb-6">
				<?= esc_html($hero_title); ?> <span class="text-[#ef7201]"><?= esc_html($hero_colored_title); ?></span>
			</h1>
			<p class="font-body-lg text-body-lg text-secondary max-w-2xl border-l-4 pl-6 mb-8"
				style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
				<?= esc_html($hero_description); ?>
			</p>
		</div>
	</section>

	<!-- Contact Information Section -->
	<section
		class="bg-[#1b1c1c] text-white py-16 px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
				<!-- Phone -->
				<div
					class="bg-surface-container border border-outline-variant/40 p-8 flex flex-col items-center text-center group hover:border-primary/50 transition-all duration-300">
					<div
						class="w-16 h-16 rounded-full bg-[#d90429]/10 border border-[#d90429]/30 flex items-center justify-center text-primary-container mb-6 group-hover:bg-[#d90429]/20 transition-all">
						<span class="material-symbols-outlined text-3xl text-primary">call</span>
					</div>
					<span class="font-label-caps text-xs text-primary tracking-widest uppercase mb-2">PHONE</span>
					<h3 class="font-headline-md text-lg uppercase mb-3 text-white">Call Our Team</h3>
					<a href="<?= esc_url($info_phone_link); ?>"
						class="font-body-lg text-secondary hover:text-white transition-colors no-underline"><?= esc_html($info_phone); ?></a>
				</div>

				<!-- Email -->
				<div
					class="bg-surface-container border border-outline-variant/40 p-8 flex flex-col items-center text-center group hover:border-primary/50 transition-all duration-300">
					<div
						class="w-16 h-16 rounded-full bg-[#ef7201]/10 border border-[#ef7201]/30 flex items-center justify-center text-[#ef7201] mb-6 group-hover:bg-[#ef7201]/20 transition-all">
						<span class="material-symbols-outlined text-3xl text-[#ef7201]">mail</span>
					</div>
					<span class="font-label-caps text-xs text-[#ef7201] tracking-widest uppercase mb-2">EMAIL</span>
					<h3 class="font-headline-md text-lg uppercase mb-3 text-white">Send an Inquiry</h3>
					<a href="mailto:<?= esc_attr($info_email); ?>"
						class="font-body-lg text-secondary hover:text-white transition-colors break-all no-underline"><?= esc_html($info_email); ?></a>
				</div>

				<!-- Location -->
				<div
					class="bg-surface-container border border-outline-variant/40 p-8 flex flex-col items-center text-center group hover:border-primary/50 transition-all duration-300">
					<div
						class="w-16 h-16 rounded-full bg-[#d90429]/10 border border-[#d90429]/30 flex items-center justify-center text-primary-container mb-6 group-hover:bg-[#d90429]/20 transition-all">
						<span class="material-symbols-outlined text-3xl text-primary">location_on</span>
					</div>
					<span class="font-label-caps text-xs text-primary tracking-widest uppercase mb-2">LOCATION</span>
					<h3 class="font-headline-md text-lg uppercase mb-3 text-white">Visit Our Facility</h3>
					<p class="font-body-md text-secondary leading-relaxed">
						<?= nl2br(esc_html($info_location)); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Main Contact Section -->
	<section id="contact-form" class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-stack-lg items-start">

				<!-- Left Column: Form -->
				<div class="bg-surface-container text-white p-8 md:p-12 border border-outline-variant shadow-2xl">
					<div class="flex items-stretch gap-4 mb-8">
						<div class="w-1.5 orange-red-gradient rounded-full"></div>
						<div>
							<h2 class="font-headline-md text-xl uppercase text-white"><?= esc_html($form_title); ?></h2>
							<p class="font-body-md text-secondary text-sm"><?= esc_html($form_subtitle); ?></p>
						</div>
					</div>

					<?php if (!empty($form_shortcode)): ?>
						<div class="wp-form-container">
							<?= do_shortcode($form_shortcode); ?>
						</div>
					<?php else: ?>
						<!-- Fallback form matching original HTML design exactly -->
						<form class="space-y-6" action="#" method="POST">
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
								<div>
									<label class="font-label-caps text-xs block mb-2 text-primary">Full Name *</label>
									<input required
										class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm transition-all"
										type="text" placeholder="John Doe" />
								</div>
								<div>
									<label class="font-label-caps text-xs block mb-2 text-primary">Company Name</label>
									<input
										class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm transition-all"
										type="text" placeholder="Your Company Ltd." />
								</div>
							</div>
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
								<div>
									<label class="font-label-caps text-xs block mb-2 text-primary">Email Address *</label>
									<input required
										class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm transition-all"
										type="email" placeholder="john@company.com" />
								</div>
								<div>
									<label class="font-label-caps text-xs block mb-2 text-primary">Phone Number</label>
									<input
										class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm transition-all"
										type="tel" placeholder="905-555-0199" />
								</div>
							</div>
							<div>
								<label class="font-label-caps text-xs block mb-2 text-primary">Service Required *</label>
								<div class="relative">
									<select required
										class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm appearance-none cursor-pointer transition-all">
										<option value="" disabled selected>Select a Service</option>
										<option value="hydraulic-cylinders">Hydraulic Cylinders</option>
										<option value="cnc-machining">CNC Machining</option>
										<option value="fabrication">Fabrication</option>
										<option value="custom-manufacturing">Custom Manufacturing</option>
										<option value="quality-inspection">Quality Inspection</option>
										<option value="other">Other</option>
									</select>
									<div
										class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-secondary">
										<span class="material-symbols-outlined text-lg">expand_more</span>
									</div>
								</div>
							</div>
							<div>
								<label class="font-label-caps text-xs block mb-2 text-primary">Project Details *</label>
								<textarea required
									class="w-full bg-surface-container-high border border-outline-variant/30 focus:border-primary focus:ring-0 text-white px-4 py-3 text-sm h-32 transition-all placeholder-secondary/50"
									placeholder="Please describe your project, technical specs, and timeline requirements..."></textarea>
							</div>
							<button type="submit"
								class="w-full orange-red-gradient text-white py-4 rounded-xl font-bold hover:brightness-110 transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 uppercase tracking-widest text-sm font-label-caps border-0">
								Submit Inquiry
							</button>
						</form>
					<?php endif; ?>
				</div>

				<!-- Right Column: Why Work Feature blocks -->
				<div class="space-y-8">
					<div>
						<div class="flex items-stretch gap-4 mb-6">
							<div class="w-1.5 orange-red-gradient rounded-full"></div>
							<h3 class="font-headline-md text-xl text-[#68000e] uppercase font-bold">
								<?= esc_html($why_title); ?></h3>
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<?php foreach ($why_features as $feature): ?>
								<div
									class="flex items-start gap-3 bg-[#f7f9fb] p-5 border border-neutral-200 hover:border-[#ef7201]/30 transition-all duration-300">
									<span
										class="material-symbols-outlined text-[#d90429] mt-0.5"><?= esc_html($feature['icon']); ?></span>
									<div>
										<h4 class="font-bold text-neutral-800 text-sm"><?= esc_html($feature['title']); ?>
										</h4>
										<p class="text-neutral-500 text-xs mt-1"><?= esc_html($feature['description']); ?>
										</p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

</main>

<script>
	document.addEventListener('DOMContentLoaded', () => {
		// Simple parallax for hero
		const heroImg = document.getElementById('contact-hero-img');
		if (heroImg) {
			window.addEventListener('mousemove', (e) => {
				const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
				const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
				heroImg.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
			});
		}
	});
</script>

<?php
get_footer();

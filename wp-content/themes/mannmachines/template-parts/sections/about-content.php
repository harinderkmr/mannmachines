<?php
/**
 * Template part for displaying the About Us Content section layout
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$content = get_sub_field('content');

$stat_1_number = get_sub_field('stat_1_number');
$stat_1_label = get_sub_field('stat_1_label');
$stat_2_number = get_sub_field('stat_2_number');
$stat_2_label = get_sub_field('stat_2_label');

$image = get_sub_field('image');
$image_url = !empty($image) ? $image['url'] : get_template_directory_uri() . '/assets/images/facility.jpg';
$image_alt = !empty($image) ? ($image['alt'] ? $image['alt'] : 'Mann Machines Facility') : 'Brampton Headquarters';

$paragraphs = [];
$acf_paragraphs = get_sub_field('paragraphs');
if (!empty($acf_paragraphs) && is_array($acf_paragraphs)) {
	foreach ($acf_paragraphs as $row) {
		if (!empty($row['paragraph'])) {
			$paragraphs[] = $row['paragraph'];
		}
	}
}
// if (empty($title)) {
// 	$title = 'ABOUT MANN MACHINES';
// }
// if (empty($subtitle)) {
// 	$subtitle = 'Engineered for Reliability.';
// }
// if (empty($stat_1_number)) {
// 	$stat_1_number = '22,000';
// }
// if (empty($stat_1_label)) {
// 	$stat_1_label = 'Square Feet';
// }
// if (empty($stat_2_number)) {
// 	$stat_2_number = '20 Ton';
// }
// if (empty($stat_2_label)) {
// 	$stat_2_label = 'Crane Capacity';
// }

// if (empty($content)) {
// 	$content = '<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">MANN MACHINES & HYDRAULICS LTD. is a state-of-the-art 22,000 square feet facility with 20 Ton overhead crane and with four additional Cranes with 1 Ton capacity. Mann Machines specializes in high quality precision machined parts for a number of industries. We specialize in aerospace/defense and nuclear and energy sectors. However, we machine parts for every industry. We are located in Brampton, Ontario close to many major markets. Our quality products are being used globally due to a very diverse customer base over the better part of two decades now. Mann Machine & Hydraulics is one stop solution provider. We may have parts already in stock or we will fabricate/manufacture those for you. We will deliver the complete job with professional quality service and savings.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Mann Hydraulics is an established manufacturer and repairer of every kind of hydraulic cylinders. We design, manufacture and test all types of custom/OEM equivalent hydraulic cylinders and components in house prior to customer delivery.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Mann Machines prides itself on its ability to perform in a high-pressure, time-sensitive environment. Our manufacturing schedule has allowed Mann Machines to promise, and to accomplish that promise – every time. Our machining and hydraulic experience allows us to work with customers at every stage of production, providing engineering and design expertise, assembly, machining, fabrication, and inspection to ensure a quality product as an end result.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Our policy of employing the most highly-skilled personnel available has resulted in unsurpassed excellence in supplying quality parts, and hydraulic services. Most of the employees have been with us for more than five years, and individually have ten to twenty years’ experience in engineering, estimating, and in machining operations skills.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Our main priority is to always provide a superior product or service to industries within Canada and United States. We achieve this by incorporating quality control checks and inspection at numerous stages of the manufacturing/repair services.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Mann Machines success in employee retention results from a company-wide appreciation of honesty and integrity. Mann Machine praises dedication and loyalty towards the company, and we are committed to creating and maintaining a positive yet challenging work environment. The company strives to enhance on-the-job professional self-satisfaction and to encourage positive teamwork and constantly improving performance. Mann Machine & Hydraulics modern facility houses over fifteen machines to efficiently manufacture precision parts in our temperature controlled environment. Our facility is equipped with a separate QC (quality control) with a large CMM and hundreds of measurement tools to make sure the job is done right, the first time! We also have an in house welding facility (TIG, MIG, oxy-acetylene capabilities).</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">Our commitment to our customers is on-time delivery of precision-machined parts that reflect the highest standards of workmanship possible.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">MANN MACHINES & HYDRAULICS LTD. Our services include design, engineering, fabrication, precision machining, assembly, and inspection. We are conveniently located in Brampton, Ontario and we serve every industry from aerospace, mining, steel, recycling, energy, injection molding, oil and gas and power transmission industries.</p>
// 	<p class="font-body-lg text-body-lg text-surface-container-highest mb-8">With leading edge technology, a commitment to quality and a continuous improvement program, our customers are assured that all parts are produced to meet the strictest of requirements.</p>';
// }
?>

<section id="about" class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop font-body-md">
	<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg items-start">
		<!-- Left: content block -->
		<div>
			<div class="flex items-stretch gap-6 mb-8">
				<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
				<div>
					<h2
						class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight md:whitespace-nowrap">
						<?= esc_html($title); ?>
					</h2>
					<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
						<?= esc_html($subtitle); ?>
					</p>
				</div>
			</div>

			<!-- Main content -->
			<?php if (!empty($paragraphs)): ?>
				<?php foreach ($paragraphs as $para): ?>
					<p class="font-body-lg text-body-lg text-surface-container-highest mb-6">
						<?= wp_kses_post($para); ?>
					</p>
				<?php endforeach; ?>
			<?php endif; ?>

			<!-- Stats Row -->
			<div class="grid grid-cols-2 gap-6 mt-8">
				<?php if ($stat_1_number || $stat_1_label): ?>
					<div
						class="p-6 bg-[#f7f9fb] border border-neutral-200 hover:border-[#ef7201]/50 hover:shadow-md transition-all duration-300 group">
						<?php if ($stat_1_number): ?>
							<span
								class="font-headline-lg text-headline-lg-mobile md:text-headline-lg orange-red-gradient !bg-clip-text text-transparent block mb-1 counter-value"
								data-target="<?= esc_attr($stat_1_number); ?>">
								<?= esc_html($stat_1_number); ?>
							</span>
						<?php endif; ?>
						<?php if ($stat_1_label): ?>
							<span class="font-label-caps text-label-caps text-surface-variant block uppercase">
								<?= esc_html($stat_1_label); ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ($stat_2_number || $stat_2_label): ?>
					<div
						class="p-6 bg-[#f7f9fb] border border-neutral-200 hover:border-[#ef7201]/50 hover:shadow-md transition-all duration-300 group">
						<?php if ($stat_2_number): ?>
							<span
								class="font-headline-lg text-headline-lg-mobile md:text-headline-lg orange-red-gradient !bg-clip-text text-transparent block mb-1 counter-value"
								data-target="<?= esc_attr($stat_2_number); ?>">
								<?= esc_html($stat_2_number); ?>
							</span>
						<?php endif; ?>
						<?php if ($stat_2_label): ?>
							<span class="font-label-caps text-label-caps text-surface-variant block uppercase">
								<?= esc_html($stat_2_label); ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Right sticky image with custom grayscale effect -->
		<div class="sticky top-32 w-full group">
			<div
				class="relative bg-surface-container h-[400px] md:h-[650px] overflow-hidden border border-neutral-200/50 shadow-xl">
				<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700"
					src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($image_alt); ?>" />
				<div class="absolute bottom-0 left-0 right-0 p-8 bg-gradient-to-t from-black to-transparent z-10">
					<p class="font-label-caps text-label-caps text-white/70 uppercase tracking-widest">Brampton, Ontario
						Headquarters</p>
				</div>
			</div>
		</div>
	</div>
</section>
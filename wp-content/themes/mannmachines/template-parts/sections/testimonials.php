<?php
/**
 * Template part for displaying the Testimonials Slider section layout
 *
 * @package MannMachines
 */

$title             = get_sub_field('title');
$subtitle          = get_sub_field('subtitle');
$testimonials_list = get_sub_field('testimonials_list');

if (empty($title)) {
	$title = 'Partnering for Success';
}
if (empty($subtitle)) {
	$subtitle = "Direct insights from the world's leading industrial innovators";
}

if (empty($testimonials_list)) {
	$testimonials_list = [
		[
			'quote'  => 'Mann Hydraulics redefined our hydraulic actuator lifecycle. Their precision in the redesign phases reduced our downtime by 34%.',
			'author' => 'Sarah Jenkins',
			'role'   => 'Operations Director, Aerolift Systems'
		],
		[
			'quote'  => 'Their CGP compliance made the procurement process seamless. The custom cylinders they delivered are the most robust we\'ve tested.',
			'author' => 'Robert Chen',
			'role'   => 'Lead Engineer, North Mining Corp'
		],
		[
			'quote'  => 'Absolute precision excellence. In the energy sector, failure isn\'t an option, and Mann Hydraulics delivers that peace of mind every time.',
			'author' => 'Marcus Vance',
			'role'   => 'VP Procurement, Global Energy Hub'
		],
		[
			'quote'  => 'The engineering team at Mann is world-class. Their custom manifold integrations helped us hit our tight regulatory deadlines ahead of schedule.',
			'author' => 'Liam O\'Connor',
			'role'   => 'Director of Engineering, Vertex Aerospace'
		],
		[
			'quote'  => 'We trust Mann for all our high-pressure cylinders. Under extreme temperatures, their components perform flawlessly without any degradation.',
			'author' => 'Hiroshi Tanaka',
			'role'   => 'Chief Tech Officer, Nippon Energy Corp'
		],
		[
			'quote'  => 'CGP certified and highly secure. Mann is our top defense contractor for major land system actuators.',
			'author' => 'Col. James Vance',
			'role'   => 'Defense Procurement Command'
		]
	];
}
?>

<section class="bg-[#f7f9fb] text-black py-section-padding px-margin-mobile md:px-margin-desktop border-t border-neutral-200/50 font-body-md">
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

		<?php if (!empty($testimonials_list)): ?>
			<div id="testimonial-container" class="flex gap-8 mb-12 overflow-x-auto scrollbar-none snap-x snap-mandatory scroll-smooth pb-4">
				<?php foreach ($testimonials_list as $test): ?>
					<div class="w-full md:w-[calc(33.333%-21.333px)] flex-shrink-0 snap-center p-10 bg-white border border-neutral-200 relative group hover:border-[#ef7201]/50 hover:shadow-md transition-all duration-300">
						<span class="material-symbols-outlined text-[#ef7201] text-4xl mb-6 block">format_quote</span>
						<p class="font-body-md text-surface-container-highest mb-8 leading-relaxed italic">
							"<?= esc_html($test['quote']); ?>"
						</p>
						<div>
							<div class="font-bold text-[#68000e]"><?= esc_html($test['author']); ?></div>
							<div class="font-label-caps text-label-caps text-[#d90429] uppercase tracking-widest mt-1">
								<?= esc_html($test['role']); ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Navigation Controls -->
			<div class="flex justify-center gap-4">
				<button id="prev-testimonial" type="button" class="w-12 h-12 border border-neutral-300 flex items-center justify-center text-neutral-800 hover:bg-[#d90429] hover:text-white hover:border-transparent transition-all cursor-pointer" aria-label="Previous testimonial">
					<span class="material-symbols-outlined">chevron_left</span>
				</button>
				<button id="next-testimonial" type="button" class="w-12 h-12 border border-neutral-300 flex items-center justify-center text-neutral-800 hover:bg-[#d90429] hover:text-white hover:border-transparent transition-all cursor-pointer" aria-label="Next testimonial">
					<span class="material-symbols-outlined">chevron_right</span>
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>

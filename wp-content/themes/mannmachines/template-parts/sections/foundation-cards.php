<?php
/**
 * Template part for displaying the Foundation Cards section layout
 *
 * @package MannMachines
 */

$subtitle = get_sub_field('subtitle');
$title    = get_sub_field('title');
$cards    = get_sub_field('cards');

if (empty($title)) {
	$title = 'OUR FOUNDATION';
}
if (empty($subtitle)) {
	$subtitle = 'MISSION, QUALITY & CUSTOMER COMMITMENT';
}

if (empty($cards)) {
	$cards = [
		[
			'icon'        => 'track_changes',
			'title'       => 'Our Mission Statement',
			'description' => 'MANN MACHINES & HYDRAULICS LTD. Is committed to be the supplier of choice for all current and future customers. We will strive to achieve perfection and stay committed to customer satisfaction. This will be done by our highly trained professional staff, quality products and services and the utmost integrity in all our business dealings.'
		],
		[
			'icon'        => 'verified_user',
			'title'       => 'Our Quality Policy',
			'description' => 'MANN MACHINES & HYDRAULICS LTD. Is committed to providing customers with innovative high-quality products and provide best services at the most economical levels to satisfy their needs. The two main components of our quality policy are a commitment to customer satisfaction and a never ending focus on continuous improvement. Maintaining a superior quality image is essential to our growth and profitability. Therefore, all departments are directly involved and management at all levels has the responsibility for quality.'
		],
		[
			'icon'        => 'schedule',
			'title'       => 'Customer Satisfaction',
			'description' => 'MANN MACHINES & HYDRAULICS LTD. commitment to customer satisfaction enables their success by providing them with business solutions that meet their requirements. We ensure value to the customer by providing them with an excellent cost to performance ratio, and reliable products that are easily integrated. The value to the customer is assured through excellent customer support. Our goal is 100% customer satisfaction. We ensure 100% on time delivery to our customers.'
		]
	];
}
?>

<section class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop font-body-md">
	<div class="mb-stack-lg flex justify-between items-end">
		<div>
			<?php if ($subtitle): ?>
				<span class="font-label-caps text-label-caps text-[#ef7201] block mb-2"><?= esc_html($subtitle); ?></span>
			<?php endif; ?>
			<?php if ($title): ?>
				<h2 class="font-headline-lg text-headline-lg uppercase m-0"><?= esc_html($title); ?></h2>
			<?php endif; ?>
		</div>
		<div class="hidden md:block w-1/3 h-[2px] bg-outline-variant mb-4"></div>
	</div>

	<?php if (!empty($cards)): ?>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			<?php foreach ($cards as $card): ?>
				<div class="bg-surface-container border border-outline-variant p-8 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300">
					<?php if (!empty($card['icon'])): ?>
						<span class="material-symbols-outlined text-primary-container text-4xl mb-6 group-hover:text-white block">
							<?= esc_html($card['icon']); ?>
						</span>
					<?php endif; ?>
					<h3 class="font-headline-md text-headline-md mb-4 group-hover:text-white uppercase">
						<?= esc_html($card['title']); ?>
					</h3>
					<p class="font-body-md text-body-md text-tertiary group-hover:text-white text-justify leading-relaxed">
						<?= esc_html($card['description']); ?>
					</p>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

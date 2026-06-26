<?php
/**
 * Template part for Global Services Grid Section layout
 *
 * @package MannMachines
 */

$title_override = get_sub_field('title_override');
$subtitle_override = get_sub_field('subtitle_override');

$title = !empty($title_override) ? $title_override : get_field('global_services_title', 'option');
if (empty($title)) {
	$title = 'SERVICES';
}

$subtitle = !empty($subtitle_override) ? $subtitle_override : get_field('global_services_subtitle', 'option');
if (empty($subtitle)) {
	$subtitle = 'Built for Industrial Performance';
}

$services = get_field('global_services_list', 'option');

if (!empty($services)):
	?>
	<section id="services-range" class="bg-surface py-section-padding px-margin-mobile md:px-margin-desktop">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="mb-stack-lg flex justify-between items-end">
				<div>
					<?php if (!empty($subtitle)): ?>
						<span
							class="font-label-caps text-label-caps text-[#ef7201] block mb-2"><?= esc_html($subtitle); ?></span>
					<?php endif; ?>
					<h2 class="font-headline-lg text-headline-lg uppercase text-white">
						<?= esc_html($title); ?>
					</h2>
				</div>
				<div class="hidden md:block w-1/3 h-[2px] bg-outline-variant mb-4"></div>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
				<?php foreach ($services as $service):
					$has_link = !empty($service['link']);
					$card_tag = $has_link ? 'a' : 'div';
					$card_attr = $has_link ? ' href="' . esc_url($service['link']) . '"' : '';
					$card_id = !empty($service['title']) ? 'service-' . sanitize_title($service['title']) : '';
					if (!empty($card_id)) {
						$card_attr .= ' id="' . esc_attr($card_id) . '"';
					}
					?>
					<<?= $card_tag . $card_attr; ?> class="bg-surface-container border border-outline-variant p-6
						hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group
						transition-all duration-300 flex flex-col justify-between h-full min-h-[300px] no-underline">
						<div>
							<?php if (!empty($service['icon'])): ?>
								<span
									class="material-symbols-outlined text-primary-container text-4xl mb-6 group-hover:text-white block">
									<?= esc_html($service['icon']); ?>
								</span>
							<?php endif; ?>
							<h3 class="font-headline-md text-sm lg:text-xs xl:text-sm 2xl:text-base uppercase mb-4 tracking-normal whitespace-nowrap text-white group-hover:text-white">
								<?= esc_html($service['title']); ?>
							</h3>
							<?php if (!empty($service['description'])): ?>
								<p class="font-body-md text-sm text-tertiary group-hover:text-white leading-relaxed">
									<?= esc_html($service['description']); ?>
								</p>
							<?php endif; ?>
						</div>
					</<?= $card_tag; ?>>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php
/**
 * Template part for Global Industries Grid Section layout
 *
 * @package MannMachines
 */

$title_override = get_sub_field('title_override');
$subtitle_override = get_sub_field('subtitle_override');

$title = !empty($title_override) ? $title_override : get_field('global_industries_title', 'option');
if (empty($title)) {
	$title = 'INDUSTRY';
}

$subtitle = !empty($subtitle_override) ? $subtitle_override : get_field('global_industries_subtitle', 'option');
if (empty($subtitle)) {
	$subtitle = 'Built for Industrial Performance';
}

$global_industries_list = get_field('global_industries_list', 'option');

if (!empty($global_industries_list) && is_array($global_industries_list)):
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
			<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
				<?php foreach ($global_industries_list as $ind): ?>
					<?php
					$link_url = '#';
					if (!empty($ind['link'])) {
						$link_url = $ind['link'];
					}
					?>
					<a href="<?= esc_url($link_url); ?>"
						class="bg-surface-container border border-outline-variant p-4 hover:bg-gradient-to-b hover:from-[#d90429] hover:to-[#ef7201] hover:border-transparent group transition-all duration-300 flex flex-col justify-between h-full min-h-[240px] no-underline">
						<div>
							<?php if (!empty($ind['icon'])): ?>
								<span
									class="material-symbols-outlined text-primary-container text-3xl mb-3 group-hover:text-white block"><?= esc_html($ind['icon']); ?></span>
							<?php endif; ?>
							<h3
								class="font-headline-md text-sm lg:text-xs xl:text-sm 2xl:text-base uppercase mb-4 tracking-normal text-white group-hover:text-white">
								<?= esc_html($ind['title']); ?>
							</h3>
							<?php if (!empty($ind['description'])): ?>
								<p
									class="font-body-md text-sm lg:text-[10px] xl:text-xs text-tertiary group-hover:text-white leading-snug">
									<?= esc_html($ind['description']); ?>
								</p>
							<?php endif; ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
/**
 * Template part for Single Image Block Section layout
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');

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

$paragraphs = [];
$acf_paragraphs = get_sub_field('paragraphs');
if (!empty($acf_paragraphs) && is_array($acf_paragraphs)) {
	foreach ($acf_paragraphs as $row) {
		if (!empty($row['paragraph'])) {
			$paragraphs[] = $row['paragraph'];
		}
	}
}

$inset = get_sub_field('inset_image');
$inset_url = is_array($inset) ? $inset['url'] : $inset;
$inset_alt = is_array($inset) && !empty($inset['alt']) ? $inset['alt'] : 'Inset Image';
$inset_caption = get_sub_field('image_caption');

$has_content = !empty($title) || !empty($subtitle) || !empty($paragraphs) || !empty($inset_url);
if ($has_content):
	?>
	<section class="bg-white text-black px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
		<div class="max-w-[1280px] mx-auto w-full">
			<div class="flex items-stretch gap-6 mb-8">
				<div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
				<div>
					<?php if (!empty($title)): ?>
						<h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight">
							<?= esc_html($title); ?>
						</h2>
					<?php endif; ?>
					<?php if (!empty($subtitle)): ?>
						<p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
							<?= esc_html($subtitle); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<div>
				<?php if (!empty($paragraphs)): ?>
					<?php $first_para = array_shift($paragraphs); ?>
					<p class="font-body-lg text-body-lg text-surface-container-highest mb-6 leading-relaxed">
						<?= wp_kses_post($first_para); ?>
					</p>
				<?php endif; ?>

				<!-- Inset Image with Text Wrap -->
				<?php if (!empty($inset_url)): ?>
					<div class="float-right md:ml-8 md:mb-6 ml-4 mb-4 w-[180px] sm:w-[260px] md:w-[320px] max-w-full">
						<img class="w-full border border-neutral-200 grayscale hover:grayscale-0 transition-all duration-500"
							src="<?= esc_url($inset_url); ?>" alt="<?= esc_attr($inset_alt); ?>" />
						<?php if (!empty($inset_caption)): ?>
							<p class="font-label-caps text-[10px] mt-2 text-neutral-500 uppercase tracking-widest text-center">
								<?= esc_html($inset_caption); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if (!empty($paragraphs)): ?>
					<?php foreach ($paragraphs as $para): ?>
						<p class="font-body-lg text-body-lg text-surface-container-highest mb-6 leading-relaxed">
							<?= wp_kses_post($para); ?>
						</p>
					<?php endforeach; ?>
				<?php endif; ?>
				<div class="clear-both"></div>
			</div>
		</div>
	</section>
<?php endif; ?>
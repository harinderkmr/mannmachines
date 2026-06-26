<?php
/**
 * Template part for Service Highlight Box layout (e.g. Seal kits statement highlight)
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'dark';
$text = get_sub_field('text');

$padding_top = get_sub_field('padding_top') ?: 'default';
$padding_bottom = get_sub_field('padding_bottom') ?: 'default';

// Map padding classes
$padding_class = '';
switch ($padding_top) {
	case 'none':
		$padding_class .= ' pt-0';
		break;
	case '3rem':
		$padding_class .= ' pt-[3rem]';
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
	case '3rem':
		$padding_class .= ' pb-[3rem]';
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

$left_border = get_sub_field('left_border') !== false;
$background_type = get_sub_field('background_type') ?: 'default'; // 'default', 'transparent', 'custom'
$background_color = get_sub_field('background_color');
$is_transparent = get_sub_field('transparent_bg') || get_sub_field('is_transparent') || ($background_type === 'transparent');

$bg_class = '';
$bg_style = '';

if ($is_transparent) {
	$bg_class = 'bg-transparent';
} elseif (!empty($background_color) || $background_type === 'custom') {
	$custom_color = $background_color ?: get_sub_field('custom_bg_color');
	if (!empty($custom_color)) {
		$bg_style = ' style="background-color: ' . esc_attr($custom_color) . ';"';
	} else {
		$bg_class = ($style_mode === 'dark') ? 'bg-surface-container' : 'bg-[#f7f9fb]';
	}
} else {
	$bg_class = ($style_mode === 'dark') ? 'bg-surface-container' : 'bg-[#f7f9fb]';
}

if (!empty($text)):
	?>
	<?php if ($style_mode === 'dark'): ?>
		<section class="bg-surface px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="p-8 border border-outline-variant/30 relative overflow-hidden group shadow-xl <?= esc_attr($bg_class); ?>"
					<?= $bg_style; ?>>
					<?php if ($left_border): ?>
						<div class="absolute left-0 top-0 w-1.5 h-full bg-gradient-to-b from-[#d90429] to-[#ef7201]"></div>
					<?php endif; ?>
					<p class="font-body-lg text-body-lg text-tertiary leading-relaxed">
						<?= wp_kses_post($text); ?>
					</p>
				</div>
			</div>
		</section>
	<?php else: // light mode ?>
		<section class="bg-white px-margin-mobile md:px-margin-desktop text-black <?= esc_attr(trim($padding_class)); ?>">
			<div class="max-w-[1280px] mx-auto w-full">
				<div class="p-8 border border-neutral-200 relative overflow-hidden group shadow-sm <?= esc_attr($bg_class); ?>"
					<?= $bg_style; ?>>
					<?php if ($left_border): ?>
						<div class="absolute left-0 top-0 w-1.5 h-full orange-red-gradient"></div>
					<?php endif; ?>
					<p class="font-body-lg text-body-lg text-surface-container-highest leading-relaxed">
						<?= wp_kses_post($text); ?>
					</p>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
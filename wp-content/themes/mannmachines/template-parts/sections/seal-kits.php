<?php
/**
 * Template part for Seal Kits & Parts Section layout
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$rows = get_sub_field('rows');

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
?>
<style>
    @media (min-width: 768px) {
        .sk-row-right-image .sk-img-col {
            order: 2 !important;
        }

        .sk-row-right-image .sk-content-col {
            order: 1 !important;
        }
    }
</style>
<section class="bg-white text-black px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
    <div class="max-w-[1280px] mx-auto w-full">
        <!-- Header -->
        <div class="flex items-stretch gap-6 mb-12">
            <div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
            <div>
                <h2 class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight">
                    <?= esc_html($title); ?>
                </h2>
                <?php if (!empty($subtitle)): ?>
                    <p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
                        <?= esc_html($subtitle); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($rows) && is_array($rows)): ?>
            <div class="space-y-12">
                <?php foreach ($rows as $row):
                    $row_title = $row['title'] ?? '';
                    $image = $row['image'] ?? null;
                    $layout_type = $row['layout_type'] ?: 'left_image';
                    $custom_color = $row['custom_icon_color'] ?? '';

                    // Determine alignment classes and default colors
                    $row_class = 'sk-row';
                    if ($layout_type === 'left_image') {
                        $default_color = '#d90429';
                    } else {
                        $row_class .= ' sk-row-right-image';
                        $default_color = '#ef7201';
                    }

                    $icon_color = !empty($custom_color) ? $custom_color : $default_color;
                    $points = $row['points'] ?? null;
                    ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center <?= esc_attr($row_class); ?>">
                        <!-- Image Column -->
                        <?php if (!empty($image) && is_array($image)): ?>
                            <div class="sk-img-col border border-neutral-200 p-2 bg-neutral-50 shadow-sm overflow-hidden rounded">
                                <img class="w-full grayscale hover:grayscale-0 transition-all duration-500"
                                    alt="<?= esc_attr($image['alt'] ?: ($image['title'] ?? $row_title)); ?>"
                                    src="<?= esc_url($image['url']); ?>" />
                            </div>
                        <?php else: ?>
                            <div class="sk-img-col"></div>
                        <?php endif; ?>

                        <!-- Content Column -->
                        <div class="sk-content-col">
                            <?php if (!empty($row_title)): ?>
                                <h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase">
                                    <?= esc_html($row_title); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if (!empty($points) && is_array($points)): ?>
                                <ul class="space-y-4 font-body-lg text-surface-container-highest">
                                    <?php foreach ($points as $pt):
                                        $icon = !empty($pt['icon']) ? $pt['icon'] : 'check_circle';
                                        $text = $pt['text'] ?? '';
                                        if (empty($text))
                                            continue;
                                        ?>
                                        <li class="flex items-center gap-3">
                                            <span class="material-symbols-outlined mt-0.5"
                                                style="color: <?= esc_attr($icon_color); ?>;">
                                                <?= esc_html($icon); ?>
                                            </span>
                                            <span><?= esc_html($text); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
/**
 * Template part for Icon Checklist Section layout
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'light';
$title = get_sub_field('title');
$left_border = get_sub_field('left_border') !== false;
$columns = get_sub_field('columns') ?: '1';
$items = get_sub_field('items');
$icon_color = get_sub_field('icon_color');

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

// Determine layout grid classes based on column option
$grid_class = 'space-y-3';
if ($columns === '2') {
    $grid_class = 'grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 space-y-0';
} elseif ($columns === '3') {
    $grid_class = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-3 space-y-0';
}

// Determine border class
$border_class = $left_border ? 'border-l-4 border-l-[#ef7201]' : '';

if (!empty($items) && is_array($items)):
    ?>
    <?php if ($style_mode === 'dark'): ?>
        <section
            class="bg-surface text-white px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30 <?= esc_attr(trim($padding_class)); ?>">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <div class="space-y-6">
                        <div
                            class="my-8 p-8 bg-surface-container border border-outline-variant/30 <?= esc_attr($border_class); ?>">
                            <?php if (!empty($title)): ?>
                                <h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?>
                                </h3>
                            <?php endif; ?>
                            <ul class="<?= esc_attr($grid_class); ?> font-body-lg text-white">
                                <?php
                                $icon_style = !empty($icon_color) ? ' style="color: ' . esc_attr($icon_color) . ';"' : '';
                                $icon_class = 'material-symbols-outlined mt-1 text-xl' . (empty($icon_color) ? ' text-[#ef7201]' : '');
                                foreach ($items as $row):
                                    $icon = !empty($row['icon']) ? $row['icon'] : 'check_circle';
                                    $text = $row['text'] ?? '';
                                    if (empty($text))
                                        continue;
                                    ?>
                                    <li class="flex items-start gap-3">
                                        <span class="<?= esc_attr($icon_class); ?>" <?= $icon_style; ?>><?= esc_html($icon); ?></span>
                                        <span><?= esc_html($text); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php else: // Light Mode ?>
        <section class="bg-white text-black px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <div class="my-0 p-6 bg-[#f7f9fb] border border-neutral-200  <?= esc_attr($border_class); ?>">
                        <?php if (!empty($title)): ?>
                            <h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?>
                            </h3>
                        <?php endif; ?>
                        <ul class="<?= esc_attr($grid_class); ?> font-body-lg text-surface-container-highest">
                            <?php
                            $icon_style = !empty($icon_color) ? ' style="color: ' . esc_attr($icon_color) . ';"' : '';
                            $icon_class = 'material-symbols-outlined mt-1 text-xl' . (empty($icon_color) ? ' text-[#d90429]' : '');
                            foreach ($items as $row):
                                $icon = !empty($row['icon']) ? $row['icon'] : 'check_circle';
                                $text = $row['text'] ?? '';
                                if (empty($text))
                                    continue;
                                ?>
                                <li class="flex items-center gap-3">
                                    <span class="<?= esc_attr($icon_class); ?>" <?= $icon_style; ?>><?= esc_html($icon); ?></span>
                                    <span><?= esc_html($text); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
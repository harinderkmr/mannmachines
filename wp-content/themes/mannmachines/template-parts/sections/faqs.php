<?php
/**
 * Template part for FAQs layout section
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'light';
$title = get_sub_field('title') ?: 'Application Areas';
$items = get_sub_field('items');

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

if (!empty($items) && is_array($items)):
    ?>
    <?php if ($style_mode === 'dark'): ?>
        <section
            class="bg-surface text-white px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30 <?= esc_attr(trim($padding_class)); ?>">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <!-- Categories Grid (Dark Mode) -->
                    <div
                        class="my-8 p-6 bg-surface-container border border-outline-variant/30 clear-both rounded-2xl text-white">
                        <?php if (!empty($title)): ?>
                            <h3 class="font-headline-md text-headline-md text-white mb-6 uppercase"><?= esc_html($title); ?></h3>
                        <?php endif; ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 font-body-md">
                            <?php foreach ($items as $idx => $row):
                                $item_title = $row['title'] ?? '';
                                $item_desc = $row['description'] ?? '';
                                if (empty($item_title) && empty($item_desc))
                                    continue;

                                // Handle potential double span for final odd item
                                $col_span_class = '';
                                if ($idx === count($items) - 1 && count($items) % 2 !== 0) {
                                    $col_span_class = ' md:col-span-2';
                                }
                                ?>
                                <div class="border-l-4 border-[#ef7201] pl-4<?= $col_span_class; ?>">
                                    <?php if (!empty($item_title)): ?>
                                        <h4 class="font-bold text-[#ef7201] text-lg mb-1"><?= esc_html($item_title); ?></h4>
                                    <?php endif; ?>
                                    <?php if (!empty($item_desc)): ?>
                                        <p class="leading-relaxed text-tertiary"><?= esc_html($item_desc); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php else: // Light Mode ?>
        <section class="bg-white text-black px-margin-mobile md:px-margin-desktop <?= esc_attr(trim($padding_class)); ?>">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <!-- Categories Grid (Light Mode) -->
                    <div class="my-8 p-6 mt-0 mb-0 bg-[#f7f9fb] border border-neutral-200 clear-both text-black">
                        <?php if (!empty($title)): ?>
                            <h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?>
                            </h3>
                        <?php endif; ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 font-body-md text-surface-container-highest">
                            <?php foreach ($items as $idx => $row):
                                $item_title = $row['title'] ?? '';
                                $item_desc = $row['description'] ?? '';
                                if (empty($item_title) && empty($item_desc))
                                    continue;

                                // Handle potential double span for final odd item
                                $col_span_class = '';
                                if ($idx === count($items) - 1 && count($items) % 2 !== 0) {
                                    $col_span_class = ' md:col-span-2';
                                }
                                ?>
                                <div class="border-l-4 border-[#ef7201] pl-4<?= $col_span_class; ?>">
                                    <?php if (!empty($item_title)): ?>
                                        <h4 class="font-bold text-[#68000e] text-lg mb-1"><?= esc_html($item_title); ?></h4>
                                    <?php endif; ?>
                                    <?php if (!empty($item_desc)): ?>
                                        <p class="leading-relaxed text-neutral-700"><?= esc_html($item_desc); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
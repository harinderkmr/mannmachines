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
            class="bg-surface text-white py-section-padding px-margin-mobile md:px-margin-desktop border-t border-outline-variant/30">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <div class="space-y-6">
                        <div
                            class="my-8 p-8 bg-surface-container border border-outline-variant/30 <?= esc_attr($border_class); ?>">
                            <?php if (!empty($title)): ?>
                                <h3 class="font-headline-md text-headline-md text-white mb-6 uppercase"><?= esc_html($title); ?>
                                </h3>
                            <?php endif; ?>
                            <ul class="<?= esc_attr($grid_class); ?> font-body-lg text-white">
                                <?php foreach ($items as $row):
                                    $icon = !empty($row['icon']) ? $row['icon'] : 'build';
                                    $text = $row['text'] ?? '';
                                    if (empty($text))
                                        continue;
                                    ?>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="material-symbols-outlined text-[#ef7201] mt-1 text-xl"><?= esc_html($icon); ?></span>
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
        <section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
            <div class="max-w-[1280px] mx-auto w-full">
                <div>
                    <div class="space-y-6">
                        <div class="my-8 p-8 bg-[#f7f9fb] border border-neutral-200  <?= esc_attr($border_class); ?>">
                            <?php if (!empty($title)): ?>
                                <h3 class="font-headline-md text-headline-md text-[#68000e] mb-6 uppercase"><?= esc_html($title); ?>
                                </h3>
                            <?php endif; ?>
                            <ul class="<?= esc_attr($grid_class); ?> font-body-lg text-surface-container-highest">
                                <?php foreach ($items as $row):
                                    $icon = !empty($row['icon']) ? $row['icon'] : 'build';
                                    $text = $row['text'] ?? '';
                                    if (empty($text))
                                        continue;
                                    ?>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="material-symbols-outlined text-[#ef7201] mt-1 text-xl"><?= esc_html($icon); ?></span>
                                        <span><?= esc_html($text); ?></span>
                                    </li>
                                        <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
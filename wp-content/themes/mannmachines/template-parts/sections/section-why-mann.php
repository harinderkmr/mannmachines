<?php
/**
 * Template part for displaying the Why Mann section layout using Tailwind
 *
 * @package MannMachines
 */

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');

$desc1 = get_sub_field('description_1');
$desc2 = get_sub_field('description_2');

$stat1_number = get_sub_field('stat_1_number');
$stat1_label = get_sub_field('stat_1_label');

$stat2_number = get_sub_field('stat_2_number');
$stat2_label = get_sub_field('stat_2_label');

$image = get_sub_field('image');
?>

<section class="bg-white text-black py-section-padding px-margin-mobile md:px-margin-desktop">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg items-center">

        <!-- LEFT: Content & Stats -->
        <div>
            <!-- Section Header -->
            <div class="flex items-stretch gap-6 mb-8">
                <div class="w-2 orange-red-gradient rounded-full flex-shrink-0"></div>
                <div>
                    <?php if ($title): ?>
                        <h2
                            class="font-headline-md text-headline-md uppercase text-[#68000e] leading-tight md:whitespace-nowrap">
                            <?= esc_html($title); ?>
                        </h2>
                    <?php endif; ?>
                    <?php if ($subtitle): ?>
                        <p class="font-body-lg text-body-lg text-[#ef7201] font-semibold mt-2">
                            <?= esc_html($subtitle); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Description Paragraphs -->
            <?php if ($desc1): ?>
                <p class="font-body-lg text-body-lg text-surface-container-highest mb-6">
                    <?= wp_kses_post($desc1); ?>
                </p>
            <?php endif; ?>

            <?php if ($desc2): ?>
                <p class="font-body-lg text-body-lg text-surface-container-highest mb-8">
                    <?= wp_kses_post($desc2); ?>
                </p>
            <?php endif; ?>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 gap-6">
                <?php if ($stat1_number || $stat1_label): ?>
                    <div class="p-6 bg-[#f7f9fb] border border-neutral-200">
                        <?php if ($stat1_number): ?>
                            <span
                                class="font-headline-lg text-headline-lg orange-red-gradient !bg-clip-text text-transparent block mb-2 counter-value"
                                data-target="<?= esc_attr($stat1_number); ?>">
                                <?= esc_html($stat1_number); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($stat1_label): ?>
                            <span class="font-label-caps text-label-caps text-surface-variant block uppercase">
                                <?= esc_html($stat1_label); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($stat2_number || $stat2_label): ?>
                    <div class="p-6 bg-[#f7f9fb] border border-neutral-200">
                        <?php if ($stat2_number): ?>
                            <span
                                class="font-headline-lg text-headline-lg orange-red-gradient !bg-clip-text text-transparent block mb-2 counter-value"
                                data-target="<?= esc_attr($stat2_number); ?>">
                                <?= esc_html($stat2_number); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($stat2_label): ?>
                            <span class="font-label-caps text-label-caps text-surface-variant block uppercase">
                                <?= esc_html($stat2_label); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT: Image -->
        <?php if (!empty($image)): ?>
            <div class="relative h-[400px] md:h-[500px] overflow-hidden border border-neutral-200/50 shadow-xl">
                <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    src="<?= esc_url($image['url']); ?>"
                    alt="<?= esc_attr($image['alt'] ? $image['alt'] : ($title ? $title : 'Mann Hydraulics')); ?>">
            </div>
        <?php endif; ?>

    </div>
</section>
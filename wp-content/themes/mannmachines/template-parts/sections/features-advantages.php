<?php
/**
 * Template part for Features & Advantages Section layout
 *
 * @package MannMachines
 */

$style_mode = get_sub_field('style_mode') ?: 'dark';
$left_border = get_sub_field('left_border') !== false;

$left_icon = get_sub_field('left_icon') ?: 'widgets';
$left_title = get_sub_field('left_title') ?: 'Manifold Features';
$left_description = get_sub_field('left_description');
$left_features = get_sub_field('left_features');

$right_icon = get_sub_field('right_icon') ?: 'dashboard_customize';
$right_title = get_sub_field('right_title') ?: 'Advantages of Cartridge Manifolds';
$right_advantages = get_sub_field('right_advantages');

// Determine styles based on style_mode
if ($style_mode === 'dark') {
    $section_class = 'bg-surface-container-low border-t border-outline-variant/30';
    $card_class = 'bg-[#0f0f10] border border-neutral-800 text-white';
    $accent_bar_class = 'bg-gradient-to-r from-[#d90429] to-[#ef7201]';
    $heading_border_class = 'border-neutral-800/80';
    $icon_badge_class = 'bg-neutral-900 border-neutral-800';
    $desc_text_class = 'text-neutral-400';
    
    // Feature item classes (dark)
    $feat_item_class = 'bg-neutral-900/40 border-neutral-800/50 hover:bg-neutral-900/80 hover:border-[#ef7201]/30';
    $feat_text_class = 'text-neutral-300 group-hover:text-white';
    
    // Advantage item classes (dark)
    $adv_item_class = 'bg-neutral-900/30 border-neutral-800/60 hover:border-neutral-700/80';
    $adv_title_class = 'text-[#ef7201]';
    $adv_desc_class = 'text-neutral-400';
} else { // light mode
    $section_class = 'bg-[#f8fafc] border-t border-neutral-200';
    $card_class = 'bg-white border border-neutral-200 text-black shadow-xl';
    $accent_bar_class = 'bg-gradient-to-r from-[#68000e] to-[#ef7201]';
    $heading_border_class = 'border-neutral-200';
    $icon_badge_class = 'bg-neutral-100 border-neutral-200';
    $desc_text_class = 'text-neutral-600';
    
    // Feature item classes (light)
    $feat_item_class = 'bg-neutral-50 border-neutral-200 hover:bg-neutral-100/70 hover:border-[#ef7201]/30';
    $feat_text_class = 'text-neutral-700 group-hover:text-black';
    
    // Advantage item classes (light)
    $adv_item_class = 'bg-neutral-50 border-neutral-200 hover:border-neutral-300';
    $adv_title_class = 'text-[#68000e]';
    $adv_desc_class = 'text-neutral-600';
}
?>
<section class="<?= esc_attr($section_class); ?> py-section-padding px-margin-mobile md:px-margin-desktop">
    <div class="max-w-[1280px] mx-auto w-full">
        <div class="relative overflow-hidden rounded-2xl shadow-2xl clear-both font-body-md <?= esc_attr($card_class); ?>">
            <!-- Accent Top Bar -->
            <?php if ($left_border): ?>
                <div class="h-1.5 w-full <?= esc_attr($accent_bar_class); ?>"></div>
            <?php endif; ?>
            
            <div class="p-8 md:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Features -->
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b <?= esc_attr($heading_border_class); ?>">
                        <div class="p-2.5 rounded-xl border flex items-center justify-center <?= esc_attr($icon_badge_class); ?>">
                            <span class="material-symbols-outlined text-[#ef7201] text-xl block"><?= esc_html($left_icon); ?></span>
                        </div>
                        <h3 class="font-headline-md text-lg uppercase tracking-wider font-extrabold"><?= esc_html($left_title); ?></h3>
                    </div>
                    
                    <?php if (!empty($left_description)): ?>
                        <p class="font-body-md mb-6 leading-relaxed <?= esc_attr($desc_text_class); ?>"><?= wp_kses_post($left_description); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($left_features) && is_array($left_features)): ?>
                        <div class="flex flex-col gap-3">
                            <?php foreach ($left_features as $row): 
                                $feat_icon = !empty($row['icon']) ? $row['icon'] : 'verified_user';
                                $feat_text = $row['text'] ?? '';
                                if (empty($feat_text)) continue;
                            ?>
                                <div class="flex items-center gap-3 p-3.5 rounded-xl transition-all duration-300 group <?= esc_attr($feat_item_class); ?>">
                                    <span class="flex items-center justify-center w-7 h-7 rounded-full bg-neutral-800 group-hover:bg-[#d90429] transition-all">
                                        <span class="material-symbols-outlined text-xs font-bold text-[#ef7201] group-hover:text-white"><?= esc_html($feat_icon); ?></span>
                                    </span>
                                    <span class="text-sm font-semibold transition-colors duration-300 <?= esc_attr($feat_text_class); ?>"><?= esc_html($feat_text); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Right: Advantages -->
                <div class="lg:col-span-7">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b <?= esc_attr($heading_border_class); ?>">
                        <div class="p-2.5 rounded-xl border flex items-center justify-center <?= esc_attr($icon_badge_class); ?>">
                            <span class="material-symbols-outlined text-[#ef7201] text-xl block"><?= esc_html($right_icon); ?></span>
                        </div>
                        <h3 class="font-headline-md text-lg uppercase tracking-wider font-extrabold"><?= esc_html($right_title); ?></h3>
                    </div>
                    
                    <?php if (!empty($right_advantages) && is_array($right_advantages)): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php foreach ($right_advantages as $row): 
                                $adv_title = $row['title'] ?? '';
                                $adv_desc = $row['description'] ?? '';
                                if (empty($adv_title) && empty($adv_desc)) continue;
                            ?>
                                <div class="p-4 rounded-xl transition-colors <?= esc_attr($adv_item_class); ?>">
                                    <?php if (!empty($adv_title)): ?>
                                        <h4 class="font-bold text-sm mb-1 <?= esc_attr($adv_title_class); ?>"><?= esc_html($adv_title); ?></h4>
                                    <?php endif; ?>
                                    <?php if (!empty($adv_desc)): ?>
                                        <p class="text-xs leading-relaxed <?= esc_attr($adv_desc_class); ?>"><?= esc_html($adv_desc); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

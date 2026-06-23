<?php if (have_rows('stats_items')) : ?>
    <!-- Stats Strip Section -->
    <div class="w-full bg-surface-container border-y border-outline-variant/30 py-6 overflow-x-auto whitespace-nowrap scrollbar-none">
        <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop flex justify-between items-center gap-8 min-w-max text-on-surface">
            <?php 
            $count = 0;
            while (have_rows('stats_items')) : the_row(); 
                $icon = get_sub_field('icon');
                $label = get_sub_field('label');
                
                if ($count > 0) : ?>
                    <div class="h-5 w-[3px] orange-red-gradient rounded-full self-center"></div>
                <?php endif; ?>

                <div class="flex items-center gap-2">
                    <?php if ($icon) : ?>
                        <span class="material-symbols-outlined text-[#ef7201]" style="font-variation-settings: 'FILL' 1;">
                            <?= esc_html($icon); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($label) : ?>
                        <span class="font-label-caps text-label-caps uppercase tracking-widest">
                            <?= esc_html($label); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php 
                $count++;
            endwhile; 
            ?>
        </div>
    </div>
<?php endif; ?>
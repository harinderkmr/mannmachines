<?php
/**
 * Template part for displaying the Hero section layout using Tailwind
 *
 * @package MannMachines
 */

$bg = get_sub_field('hero_background');
$badge = get_sub_field('hero_badge');
$title = get_sub_field('hero_title');
$highlight = get_sub_field('hero_highlight');
$title2 = get_sub_field('hero_title2');
$description = get_sub_field('hero_description');
$primary = get_sub_field('primary_button');
$secondary = get_sub_field('secondary_button');
?>

<section
    class="relative h-screen w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop overflow-hidden font-body-md">
    <div class="absolute inset-0 z-0 bg-black">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/60 to-transparent z-10"></div>
        <?php if (!empty($bg)): ?>
            <img class="w-full h-full object-cover opacity-40 mix-blend-luminosity scale-110 transition-transform duration-200"
                id="hero-parallax-image" src="<?= esc_url($bg['url']); ?>"
                alt="<?= esc_attr($bg['alt'] ? $bg['alt'] : 'Mann Hydraulics Hero Background'); ?>" />
        <?php endif; ?>
    </div>

    <div class="relative z-20 max-w-4xl pt-20">
        <?php if ($badge): ?>
            <span class="inline-block orange-red-gradient text-white px-4 py-1 font-label-caps text-label-caps mb-6">
                <?= esc_html($badge); ?>
            </span>
        <?php endif; ?>

        <div class="hero-laser-reveal-h1 mb-6">
            <h1 class="font-display-lg text-headline-lg-mobile md:text-display-lg uppercase mb-0">
                <?= esc_html($title); ?>
                <?php if ($highlight): ?>
                    <span class="text-[#ef7201]"><?= esc_html($highlight); ?></span>
                <?php endif; ?>
                <?= esc_html($title2); ?>
            </h1>
        </div>

        <?php if ($description): ?>
            <div class="hero-laser-reveal-desc max-w-2xl mb-10">
                <p class="font-body-lg text-body-lg text-secondary border-l-4 pl-6"
                    style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1; margin-bottom: 0;">
                    <?= esc_html($description); ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="flex flex-wrap gap-4">
            <?php if ($primary): ?>
                <a href="<?= esc_url($primary['url']); ?>"
                    target="<?= esc_attr($primary['target'] ? $primary['target'] : '_self'); ?>"
                    class="btn-hero-org text-white px-8 !py-4 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 text-center no-underline inline-block !text-base leading-none">
                    <?= esc_html($primary['title']); ?>
                </a>
            <?php endif; ?>

            <?php if ($secondary): ?>
                <a href="<?= esc_url($secondary['url']); ?>"
                    target="<?= esc_attr($secondary['target'] ? $secondary['target'] : '_self'); ?>"
                    class="btn-secondary-glow">
                    <span><?= esc_html($secondary['title']); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const heroImg = document.getElementById('hero-parallax-image');
        if (heroImg) {
            window.addEventListener('mousemove', (e) => {
                const moveX = (e.clientX - window.innerWidth / 2) * 0.02;
                const moveY = (e.clientY - window.innerHeight / 2) * 0.02;
                heroImg.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            });
        }
    });
</script>
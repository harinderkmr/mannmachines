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
$video = get_sub_field('hero_video');

$video_url = '';
if (!empty($video)) {
    $video_url = is_array($video) ? $video['url'] : $video;
} else {
    $video_url = get_theme_file_uri('assets/images/sample-video.mp4');
}
?>

<!-- Video Hero Section -->
<section id="home"
    class="relative h-screen w-full flex items-center justify-start px-margin-mobile md:px-margin-desktop overflow-hidden">
    <div class="absolute inset-0 z-0 bg-black">
        <video id="hero-video-bg" autoplay muted loop playsinline class="w-full h-full object-cover"
            poster="<?php echo !empty($bg) ? esc_url($bg['url']) : ''; ?>">
            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4" />
            Your browser does not support the video tag.
        </video>
    </div>

    <div id="hero-text-content" class="relative z-20 max-w-4xl">
        <?php if ($badge): ?>
            <span class="inline-block orange-red-gradient text-white px-4 py-1 font-label-caps text-label-caps mb-6">
                <?= esc_html($badge); ?>
            </span>
        <?php endif; ?>

        <!-- <h1 class="font-display-lg text-[40px] md:text-display-lg uppercase leading-tight mb-6"> -->
        <h1 class="font-display-lg text-headline-lg-mobile md:text-display-lg uppercase mb-0">
            <?= esc_html($title); ?>
            <?php if ($highlight): ?>
                <span class="text-[#ef7201]"><?= esc_html($highlight); ?></span>
            <?php endif; ?>
            <?= esc_html($title2); ?>
        </h1>

        <?php if ($description): ?>
            <p class="font-body-lg text-body-lg text-secondary max-w-2xl mb-10 border-l-4 pl-6"
                style="border-image: linear-gradient(180deg, #d90429 0%, #ef7201 100%) 1;">
                <?= esc_html($description); ?>
            </p>
        <?php endif; ?>

        <?php if ($primary || $secondary): ?>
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
        <?php endif; ?>
    </div>
</section>

<style>
    #hero-text-content {
        transition: transform 1.5s cubic-bezier(0.77, 0, 0.175, 1), opacity 1.5s ease;
        will-change: transform, opacity;
    }

    .slide-left-hide {
        transform: translateX(-120%);
        opacity: 0;
        pointer-events: none;
    }

    #hero-video-bg {
        opacity: 0.4;
        filter: grayscale(100%) brightness(50%);
        transition: opacity 2.5s cubic-bezier(0.4, 0, 0.2, 1), filter 2.5s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: opacity, filter;
    }

    #hero-video-bg.video-reveal {
        opacity: 1 !important;
        filter: grayscale(0%) brightness(100%) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Simple parallax for hero
        const heroVideoElement = document.getElementById('hero-video-bg');
        if (heroVideoElement) {
            window.addEventListener('mousemove', (e) => {
                const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
                const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
                heroVideoElement.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            });
        }

        // Slide out hero text to left and reveal full-color video after 2.5 seconds
        setTimeout(() => {
            const heroText = document.getElementById('hero-text-content');
            if (heroText) {
                heroText.classList.add('slide-left-hide');
            }
            const heroVideo = document.getElementById('hero-video-bg');
            if (heroVideo) {
                heroVideo.classList.add('video-reveal');
            }
        }, 2500);
    });
</script>
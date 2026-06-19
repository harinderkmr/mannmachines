<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package MannMachines
 */

$description = get_field('footer_description', 'option');
$logo = get_field('footer_logo', 'option');
$social_links = get_field('social_links', 'option');
$map_image = get_field('footer_map_image', 'option');
$map_location = get_field('footer_map_location', 'option');
$map_link = get_field('footer_map_link', 'option');
$copyright = get_field('copyright', 'option');
?>

<footer class="site-footer bg-[#0e0e0e] text-[#c9c6c5] border-t-4 border-[#ef7201] py-16">
	<div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin-desktop">
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-12 mb-12">

			<!-- Column 1: Info and Socials -->
			<div class="lg:col-span-4 md:col-span-1">
				<div class="footer-brand mb-6">
					<?php if ($logo): ?>
						<img src="<?= esc_url($logo['url']); ?>" alt="<?= esc_attr($logo['alt']); ?>"
							class="footer-logo max-h-10 w-auto">
					<?php else: ?>
						<span
							class="footer-logo-text font-headline-lg text-2xl font-black uppercase tracking-tight text-on-surface">MANN
							HYDRAULICS</span>
					<?php endif; ?>
				</div>
				<?php if ($description): ?>
					<p class="footer-desc font-body-md text-body-md text-tertiary mb-6 max-w-sm">
						<?= esc_html($description); ?>
					</p>
				<?php endif; ?>

				<?php if (!empty($social_links)): ?>
					<div class="footer-socials flex gap-3">
						<?php foreach ($social_links as $item): ?>
							<?php if (!empty($item['link'])): ?>
								<a href="<?= esc_url($item['link']); ?>"
									class="social-icon-btn w-10 h-10 border border-outline-variant flex items-center justify-center text-[#c9c6c5] hover:text-white rounded transition-all duration-300"
									target="_blank" rel="noopener">
									<span
										class="material-symbols-outlined"><?= esc_html($item['icon'] ? $item['icon'] : 'share'); ?></span>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Column 2: Navigation Menu -->
			<div class="lg:col-span-3 md:col-span-1 lg:pl-8">
				<h4 class="footer-title mb-6">LINKS</h4>
				<?php
				if (has_nav_menu('footer')) {
					wp_nav_menu([
						'theme_location' => 'footer',
						'menu_class' => 'footer-links-list space-y-3 m-0 p-0 list-none',
						'container' => false
					]);
				} else {
					// Fallback static links if footer menu is not configured
					?>
					<ul class="footer-links-list space-y-3 m-0 p-0 list-none">
						<li><a href="#" class="text-[#c9c6c5] hover:text-[#ffb3af] transition-colors duration-300">Technical
								Specifications</a></li>
						<li><a href="#" class="text-[#c9c6c5] hover:text-[#ffb3af] transition-colors duration-300">Global
								Locations</a></li>
						<li><a href="#" class="text-[#c9c6c5] hover:text-[#ffb3af] transition-colors duration-300">Quality
								Certifications</a></li>
						<li><a href="#" class="text-[#c9c6c5] hover:text-[#ffb3af] transition-colors duration-300">Support
								Portal</a></li>
						<li><a href="#" class="text-[#c9c6c5] hover:text-[#ffb3af] transition-colors duration-300">Career
								Engineering</a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Column 3: Location Map -->
			<div class="lg:col-span-5 md:col-span-2">
				<?php if ($map_image): ?>
					<div class="footer-map-wrap relative rounded overflow-hidden border border-white/5 h-[220px]">
						<a href="<?= esc_url($map_link ? $map_link : '#'); ?>" target="_blank" rel="noopener"
							class="block w-full h-full">
							<img src="<?= esc_url($map_image['url']); ?>"
								alt="<?= esc_attr($map_image['alt'] ? $map_image['alt'] : 'Location Map'); ?>"
								class="footer-map-img w-full h-full object-cover opacity-60 grayscale filter">
							<div class="map-overlay-pin absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
								<span class="material-symbols-outlined text-danger text-4xl"
									style="font-variation-settings: 'FILL' 1;">location_on</span>
							</div>
						</a>
					</div>
				<?php else: ?>
					<!-- Fallback map visual -->
					<div
						class="footer-map-wrap relative bg-[#1f2020] rounded overflow-hidden flex items-center justify-center border border-white/5 h-[220px]">
						<div class="text-center">
							<span class="material-symbols-outlined text-danger text-5xl"
								style="font-variation-settings: 'FILL' 1;">location_on</span>
							<p class="text-[#c9c6c5]/60 mt-2 font-label-caps uppercase text-[11px] tracking-widest">
								<?= esc_html($map_location ? $map_location : 'Munich HQ'); ?>
							</p>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Copyright & Policy Links -->
		<div
			class="footer-bottom pt-6 border-t !border-outline-variant flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-semibold tracking-wider text-[#c9c6c5]/60">
			<div class="copyright-text text-center md:text-left mb-2 md:mb-0">
				<?= esc_html($copyright ? $copyright : '© 2024 MANN HYDRAULICS. ENGINEERED FOR PRECISION. ALL RIGHTS RESERVED.'); ?>
			</div>
			<div class="footer-bottom-links flex gap-6">
				<a href="#"
					class="footer-sub-link hover:text-[#ffb3af] transition-colors duration-300 text-decoration-none">PRIVACY
					POLICY</a>
				<a href="#"
					class="footer-sub-link hover:text-[#ffb3af] transition-colors duration-300 text-decoration-none">TERMS
					OF SERVICE</a>
			</div>
		</div>
	</div>
</footer>

<!-- Scroll to Top Button -->
<button id="scroll-to-top" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full orange-red-gradient text-white flex items-center justify-center shadow-lg cursor-pointer transform translate-y-4 opacity-0 pointer-events-none transition-all duration-300 hover:scale-110 active:scale-95 hover:shadow-primary-container/40 border-0" aria-label="Scroll to top">
	<span class="material-symbols-outlined text-2xl font-bold">arrow_upward</span>
</button>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>
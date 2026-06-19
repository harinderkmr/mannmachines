<?php


?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="stylesheet"
		href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:FILL,wght,GRAD,opsz@0..1,100..700,-50..200,20..48">


	<?php wp_head(); ?>
	<link
		href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
		rel="stylesheet" />
	<script id="tailwind-config">
		tailwind.config = {
			darkMode: "class",
			theme: {
				extend: {
					"colors": {
						"tertiary-fixed-dim": "#c8c6c5",
						"on-surface-variant": "#e7bcba",
						"surface-tint": "#ffb3af",
						"on-error-container": "#ffdad6",
						"inverse-surface": "#e5e2e1",
						"tertiary-fixed": "#e5e2e1",
						"on-tertiary-fixed": "#1c1b1b",
						"on-surface": "#e5e2e1",
						"on-primary": "#68000e",
						"outline": "#ae8885",
						"primary-fixed-dim": "#ffb3af",
						"surface-bright": "#393939",
						"primary": "#ffb3af",
						"on-background": "#e5e2e1",
						"error-container": "#93000a",
						"on-secondary-fixed": "#1c1b1b",
						"tertiary-container": "#6d6c6c",
						"background": "#131313",
						"on-tertiary-fixed-variant": "#474746",
						"on-secondary": "#313030",
						"surface-container": "#1f2020",
						"primary-container": "#d90429",
						"on-secondary-fixed-variant": "#474646",
						"on-primary-fixed": "#410005",
						"surface-container-high": "#2a2a2a",
						"on-tertiary": "#313030",
						"outline-variant": "#5d3f3d",
						"primary-fixed": "#ffdad7",
						"on-secondary-container": "#bab8b7",
						"secondary": "#c9c6c5",
						"surface-container-low": "#1b1c1c",
						"on-tertiary-container": "#f1eeee",
						"on-primary-fixed-variant": "#930018",
						"surface-container-lowest": "#0e0e0e",
						"tertiary": "#c8c6c5",
						"secondary-fixed": "#e5e2e1",
						"secondary-container": "#4a4949",
						"surface-container-highest": "#353535",
						"on-error": "#690005",
						"inverse-primary": "#bf0022",
						"surface": "#131313",
						"surface-variant": "#353535",
						"on-primary-container": "#ffeae8",
						"surface-dim": "#131313",
						"error": "#ffb4ab",
						"secondary-fixed-dim": "#c9c6c5",
						"inverse-on-surface": "#303030"
					},
					"borderRadius": {
						"DEFAULT": "0.125rem",
						"lg": "0.25rem",
						"xl": "0.5rem",
						"full": "9999px"
					},
					"spacing": {
						"margin-desktop": "80px",
						"section-padding": "120px",
						"stack-sm": "8px",
						"gutter": "32px",
						"stack-lg": "64px",
						"margin-mobile": "20px",
						"grid-columns": "12",
						"stack-md": "24px"
					},
					"fontFamily": {
						"body-md": ["Inter"],
						"label-caps": ["Inter"],
						"headline-lg": ["Montserrat"],
						"display-lg": ["Montserrat"],
						"headline-md": ["Montserrat"],
						"body-lg": ["Inter"],
						"headline-lg-mobile": ["Montserrat"],
						"stat-lg": ["Montserrat"]
					},
					"fontSize": {
						"body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
						"label-caps": ["12px", { "lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "700" }],
						"headline-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "0.02em", "fontWeight": "800" }],
						"display-lg": ["80px", { "lineHeight": "90px", "letterSpacing": "-0.02em", "fontWeight": "900" }],
						"headline-md": ["24px", { "lineHeight": "32px", "letterSpacing": "0.05em", "fontWeight": "700" }],
						"body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
						"headline-lg-mobile": ["32px", { "lineHeight": "38px", "letterSpacing": "0.02em", "fontWeight": "800" }],
						"stat-lg": ["64px", { "lineHeight": "64px", "fontWeight": "900" }]
					}
				},
			},
		};
	</script>
</head>

<body <?php body_class('bg-background text-on-background font-body-md selection:bg-primary-container selection:text-white'); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text"
			href="#primary"><?php esc_html_e('Skip to content', 'bloor_pain_clinic'); ?></a>

		<header
			class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md border-b border-outline-variant flex justify-between items-center px-margin-mobile md:px-margin-desktop py-6">

			<!-- LOGO -->
			<div class="logo-wrap h-10 flex items-center">
				<?php
				if (has_custom_logo()) {
					the_custom_logo();
				} else {
					?>
					<a href="<?= esc_url(home_url('/')); ?>"
						class="font-headline-md text-headline-md font-black text-on-surface uppercase tracking-tight no-underline">Mann
						Machines</a>
				<?php } ?>
			</div>

			<!-- DESKTOP NAV -->
			<nav class="hidden md:flex items-center">
				<?php
				wp_nav_menu([
					'theme_location' => 'primary',
					'menu_class' => 'bp-nav-list flex items-center m-0 p-0 list-none',
					'container' => false
				]);
				?>
			</nav>

			<!-- RIGHT AREA -->
			<div class="flex items-center gap-4">
				<a href="#"
					class="button-org text-white py-2.5 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20 hidden md:inline-block">
					Get a Quote
				</a>

				<!-- MOBILE TOGGLE -->
				<button class="bp-mobile-toggle md:hidden" type="button" aria-expanded="false"
					aria-controls="bpMobileMenu">
					<span></span>
					<span></span>
					<span></span>
				</button>
			</div>

			<!-- MOBILE MENU -->
			<div class="bp-mobile-menu md:hidden absolute top-full left-0 w-full" id="bpMobileMenu">
				<?php
				wp_nav_menu([
					'theme_location' => 'primary',
					'menu_class' => 'bp-mobile-nav-list m-0 p-0 list-none',
					'container' => false
				]);
				?>
				<div class="mt-6 pt-4 border-t border-outline-variant/30">
					<a href="#"
						class="button-org text-white block text-center py-3 rounded-xl font-bold transition-all duration-200 active:scale-95 shadow-lg shadow-primary-container/20">
						Get a Quote
					</a>
				</div>
			</div>

		</header>
		<script>
			document.addEventListener("DOMContentLoaded", function () {

				// Mobile Menu Toggle
				const toggleBtn = document.querySelector('.bp-mobile-toggle');
				const mobileMenu = document.getElementById('bpMobileMenu');
				if (toggleBtn && mobileMenu) {
					toggleBtn.addEventListener('click', function () {
						const isOpen = mobileMenu.classList.toggle('show');
						toggleBtn.classList.toggle('active');
						toggleBtn.setAttribute('aria-expanded', isOpen);
					});
				}

				const parents = document.querySelectorAll(".bp-mobile-nav-list .menu-item-has-children");

				parents.forEach(function (parentLi) {

					const link = parentLi.querySelector("a");
					const submenu = parentLi.querySelector(".sub-menu");

					if (!submenu || !link) return;

					// Find the existing arrow span created by the PHP filter
					const toggleBtn = link.querySelector(".material-symbols-outlined");
					if (!toggleBtn) return;

					toggleBtn.classList.add("submenu-toggle");

					toggleBtn.addEventListener("click", function (e) {
						e.preventDefault();
						e.stopPropagation();

						const isOpen = parentLi.classList.contains("open");

						if (isOpen) {
							parentLi.classList.remove("open");
							submenu.style.maxHeight = "0px";

							// Adjust parent submenus' heights if nested
							let parentMenu = parentLi.closest(".sub-menu");
							while (parentMenu) {
								if (parentMenu.style.maxHeight && parentMenu.style.maxHeight !== "none") {
									parentMenu.style.maxHeight = (parseFloat(parentMenu.style.maxHeight) - submenu.scrollHeight) + "px";
								}
								parentMenu = parentMenu.parentElement.closest(".sub-menu");
							}
						} else {
							parentLi.classList.add("open");
							submenu.style.maxHeight = submenu.scrollHeight + "px";

							// Adjust parent submenus' heights if nested
							let parentMenu = parentLi.closest(".sub-menu");
							while (parentMenu) {
								if (parentMenu.style.maxHeight && parentMenu.style.maxHeight !== "none") {
									parentMenu.style.maxHeight = (parseFloat(parentMenu.style.maxHeight) + submenu.scrollHeight) + "px";
								}
								parentMenu = parentMenu.parentElement.closest(".sub-menu");
							}
						}
					});

				});

			});

		</script>
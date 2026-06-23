document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.counter-value');

    const animateCounter = (counter) => {
        const targetAttr = counter.getAttribute('data-target');
        if (!targetAttr) return;

        // Extract the numbers and any symbols/characters (like +, %, etc.)
        const numericMatch = targetAttr.match(/(\d+(?:\.\d+)?)/);
        if (!numericMatch) return;

        const targetValue = parseFloat(numericMatch[0]);
        const prefix = targetAttr.substring(0, numericMatch.index);
        const suffix = targetAttr.substring(numericMatch.index + numericMatch[0].length);

        let startTimestamp = null;
        const duration = 2000; // Animation duration in milliseconds (2 seconds)

        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);

            // Ease-out quad deceleration curve for premium feedback
            const easedProgress = progress * (2 - progress);
            const currentValue = Math.floor(easedProgress * targetValue);

            counter.textContent = prefix + currentValue + suffix;

            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                counter.textContent = targetAttr; // Set final exact formatted string
            }
        };

        // Initialize counter to 0 before animation begins
        counter.textContent = prefix + "0" + suffix;
        window.requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target); // Trigger only once when visible
            }
        });
    }, { threshold: 0.1 });

    counters.forEach(counter => observer.observe(counter));

    // Testimonial Slider Scroll Logic
    const testimonialContainer = document.getElementById('testimonial-container');
    const testimonialPrevBtn = document.getElementById('prev-testimonial');
    const testimonialNextBtn = document.getElementById('next-testimonial');

    if (testimonialContainer && testimonialPrevBtn && testimonialNextBtn) {
        const scrollTestimonial = (direction) => {
            const firstCard = testimonialContainer.firstElementChild;
            if (firstCard) {
                const cardWidth = firstCard.getBoundingClientRect().width + 32; // card width + gap
                testimonialContainer.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
            }
        };

        testimonialPrevBtn.addEventListener('click', () => scrollTestimonial(-1));
        testimonialNextBtn.addEventListener('click', () => scrollTestimonial(1));
    }

    // Precision Machinery / Developments Slider Scroll & Auto-Scroll Logic
    const devContainer = document.getElementById('developments-container');
    const devPrevBtn = document.getElementById('prev-development');
    const devNextBtn = document.getElementById('next-development');

    if (devContainer && devPrevBtn && devNextBtn) {
        const getScrollWidth = () => {
            const firstCard = devContainer.firstElementChild;
            return firstCard ? firstCard.getBoundingClientRect().width + 48 : 0; // card width + gap
        };

        const scrollDev = (direction) => {
            const step = getScrollWidth();
            devContainer.scrollBy({ left: direction * step, behavior: 'smooth' });
        };

        devPrevBtn.addEventListener('click', () => {
            scrollDev(-1);
            resetAutoScroll();
        });
        devNextBtn.addEventListener('click', () => {
            scrollDev(1);
            resetAutoScroll();
        });

        // Auto Scroll Logic (every 4 seconds)
        let autoScrollInterval = setInterval(() => {
            const step = getScrollWidth();
            if (devContainer.scrollLeft + devContainer.clientWidth >= devContainer.scrollWidth - 10) {
                devContainer.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                devContainer.scrollBy({ left: step, behavior: 'smooth' });
            }
        }, 4000);

        const resetAutoScroll = () => {
            clearInterval(autoScrollInterval);
            autoScrollInterval = setInterval(() => {
                const step = getScrollWidth();
                if (devContainer.scrollLeft + devContainer.clientWidth >= devContainer.scrollWidth - 10) {
                    devContainer.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    devContainer.scrollBy({ left: step, behavior: 'smooth' });
                }
            }, 4000);
        };
    }

    // Certifications Lightbox Modal Logic
    const certsModal = document.getElementById('certifications-modal');
    const modalContainer = document.getElementById('modal-container');
    const btnCertAs9100 = document.getElementById('btn-cert-as9100');
    const btnCertCgp = document.getElementById('btn-cert-cgp');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const modalBackdrop = document.getElementById('modal-backdrop');
    
    const modalTitle = document.getElementById('modal-title');
    const modalSubtitle = document.getElementById('modal-subtitle');
    const modalCertImg = document.getElementById('modal-cert-img');
    const modalOpenLink = document.getElementById('modal-open-link');
    const modalDownloadLink = document.getElementById('modal-download-link');

    if (certsModal && modalContainer) {
        const openModal = (btn) => {
            if (!btn) return;
            const imgUrl = btn.getAttribute('data-img-url');
            const titleText = btn.getAttribute('data-cert-title');
            const subtitleText = btn.getAttribute('data-cert-subtitle');

            if (modalTitle) {
                modalTitle.innerHTML = `<span class="material-symbols-outlined text-[#ef7201] text-2xl md:text-3xl">verified</span> ` + titleText;
            }
            if (modalSubtitle) {
                modalSubtitle.textContent = subtitleText;
            }
            if (modalCertImg) {
                modalCertImg.src = imgUrl;
                modalCertImg.alt = titleText;
            }
            if (modalOpenLink) {
                modalOpenLink.href = imgUrl;
            }
            if (modalDownloadLink) {
                modalDownloadLink.href = imgUrl;
            }

            certsModal.classList.remove('opacity-0', 'pointer-events-none');
            certsModal.classList.add('opacity-100', 'pointer-events-auto');
            modalContainer.classList.remove('scale-95');
            modalContainer.classList.add('scale-100');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = () => {
            certsModal.classList.add('opacity-0', 'pointer-events-none');
            certsModal.classList.remove('opacity-100', 'pointer-events-auto');
            modalContainer.classList.remove('scale-100');
            modalContainer.classList.add('scale-95');
            document.body.classList.remove('overflow-hidden');
        };

        if (btnCertAs9100) {
            btnCertAs9100.addEventListener('click', () => openModal(btnCertAs9100));
        }
        if (btnCertCgp) {
            btnCertCgp.addEventListener('click', () => openModal(btnCertCgp));
        }
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeModal);
        }
        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', closeModal);
        }

        // Close on Escape keypress
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !certsModal.classList.contains('pointer-events-none')) {
                closeModal();
            }
        });
    }

    // Scroll to Top Button logic
    const scrollTopBtn = document.getElementById('scroll-to-top');
    if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                scrollTopBtn.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
            } else {
                scrollTopBtn.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                scrollTopBtn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
            }
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Industries Slider Scroll Logic
    const industriesContainer = document.getElementById('industries-container');
    const industriesPrevBtn = document.getElementById('prev-industry');
    const industriesNextBtn = document.getElementById('next-industry');

    if (industriesContainer && industriesPrevBtn && industriesNextBtn) {
        const getIndustriesScrollWidth = () => {
            const firstCard = industriesContainer.firstElementChild;
            return firstCard ? firstCard.getBoundingClientRect().width + 32 : 0; // card width + gap (gutter is 32px)
        };

        const updateButtonVisibility = () => {
            const scrollLeft = industriesContainer.scrollLeft;
            const scrollWidth = industriesContainer.scrollWidth;
            const clientWidth = industriesContainer.clientWidth;

            // Fade/disable prev button if at start
            if (scrollLeft <= 5) {
                industriesPrevBtn.classList.add('opacity-20', 'pointer-events-none');
                industriesPrevBtn.classList.remove('opacity-100', 'pointer-events-auto');
            } else {
                industriesPrevBtn.classList.remove('opacity-20', 'pointer-events-none');
                industriesPrevBtn.classList.add('opacity-100', 'pointer-events-auto');
            }

            // Fade/disable next button if at end
            if (scrollLeft + clientWidth >= scrollWidth - 5) {
                industriesNextBtn.classList.add('opacity-20', 'pointer-events-none');
                industriesNextBtn.classList.remove('opacity-100', 'pointer-events-auto');
            } else {
                industriesNextBtn.classList.remove('opacity-20', 'pointer-events-none');
                industriesNextBtn.classList.add('opacity-100', 'pointer-events-auto');
            }
        };

        const scrollIndustries = (direction) => {
            const step = getIndustriesScrollWidth();
            industriesContainer.scrollBy({ left: direction * step, behavior: 'smooth' });
        };

        industriesPrevBtn.addEventListener('click', () => {
            scrollIndustries(-1);
        });
        industriesNextBtn.addEventListener('click', () => {
            scrollIndustries(1);
        });

        // Listen for scroll events to update button states dynamically
        industriesContainer.addEventListener('scroll', updateButtonVisibility);

        // Initial check on load
        updateButtonVisibility();

        // Check on resize in case limits change
        window.addEventListener('resize', updateButtonVisibility);
    }
});


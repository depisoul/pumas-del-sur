/**
 * Pumas del Sur - JavaScript principal v2
 */

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       NAVBAR - SCROLL EFFECT
       ========================================= */
    const navbar = document.getElementById('navbar');

    if (navbar) {
        function handleNavScroll() {
            if (window.scrollY > 80) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
        }
        handleNavScroll();
        window.addEventListener('scroll', handleNavScroll);
    }

    /* =========================================
       MENÚ MÓVIL
       ========================================= */
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburger = document.getElementById('hamburger');
    let menuOpen = false;

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            menuOpen = !menuOpen;
            menuToggle.classList.toggle('active', menuOpen);
            mobileMenu.classList.toggle('menu-open', menuOpen);

            if (menuOpen) {
                mobileMenu.style.transform = 'translateX(0)';
                if (hamburger) {
                    hamburger.children[0].style.transform = 'rotate(45deg) translateY(6px)';
                    hamburger.children[1].style.opacity = '0';
                    hamburger.children[2].style.transform = 'rotate(-45deg) translateY(-6px)';
                    hamburger.children[2].style.width = '1.5rem';
                }
                document.body.style.overflow = 'hidden';
            } else {
                mobileMenu.style.transform = '';
                if (hamburger) {
                    hamburger.children[0].style.transform = '';
                    hamburger.children[1].style.opacity = '';
                    hamburger.children[2].style.transform = '';
                    hamburger.children[2].style.width = '';
                }
                document.body.style.overflow = '';
            }
        });

        // Cerrar al hacer click en un link del menú mobile
        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menuOpen = false;
                menuToggle.classList.remove('active');
                mobileMenu.classList.remove('menu-open');
                mobileMenu.style.transform = '';
                if (hamburger) {
                    hamburger.children[0].style.transform = '';
                    hamburger.children[1].style.opacity = '';
                    hamburger.children[2].style.transform = '';
                    hamburger.children[2].style.width = '';
                }
                document.body.style.overflow = '';
            });
        });
    }

    /* =========================================
       DONATE AMOUNT BUTTONS
       ========================================= */
    document.querySelectorAll('.donate-amount').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.donate-amount').forEach(function (b) {
                b.classList.remove('selected');
            });
            btn.classList.add('selected');
        });
    });

    /* =========================================
       SCROLL REVEAL
       ========================================= */
    var revealElements = document.querySelectorAll('.reveal');

    if (revealElements.length > 0 && 'IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(function (el) {
            revealObserver.observe(el);
        });
    }

    /* =========================================
       SMOOTH SCROLL
       ========================================= */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId === '#') return;
            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                var offsetTop = target.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top: offsetTop, behavior: 'smooth' });
            }
        });
    });

    /* =========================================
       CARRUSEL DE IMÁGENES
       ========================================= */
    var carousels = document.querySelectorAll('.carousel-wrapper');

    carousels.forEach(function (carousel) {
        var track = carousel.querySelector('.carousel-track');
        var slides = carousel.querySelectorAll('.carousel-slide');
        var prevBtn = carousel.querySelector('.carousel-btn--prev');
        var nextBtn = carousel.querySelector('.carousel-btn--next');
        var dotsContainer = carousel.querySelector('.carousel-dots');
        var counter = carousel.querySelector('.carousel-counter');

        if (!track || slides.length === 0) return;

        var current = 0;
        var total = slides.length;
        var autoplayTimer = null;

        function updateCarousel() {
            var slideWidth = slides[0].offsetWidth;
            var moveAmount = -(current * slideWidth);
            track.style.transform = 'translateX(' + moveAmount + 'px)';

            if (dotsContainer) {
                dotsContainer.querySelectorAll('.carousel-dot').forEach(function (dot, i) {
                    dot.classList.toggle('active', i === current);
                });
            }

            if (counter) {
                counter.textContent = (current + 1) + ' / ' + total;
            }
        }

        function nextSlide() {
            current = (current + 1) % total;
            updateCarousel();
            resetAutoplay();
        }

        function prevSlide() {
            current = (current - 1 + total) % total;
            updateCarousel();
            resetAutoplay();
        }

        function startAutoplay() {
            stopAutoplay();
            autoplayTimer = setInterval(nextSlide, 4000);
        }

        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        function resetAutoplay() { startAutoplay(); }

        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);

        if (dotsContainer) {
            dotsContainer.querySelectorAll('.carousel-dot').forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    current = i;
                    updateCarousel();
                    resetAutoplay();
                });
            });
        }

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);

        // Touch support
        var touchStartX = 0;

        carousel.addEventListener('touchstart', function (e) {
            touchStartX = e.touches[0].clientX;
            stopAutoplay();
        }, { passive: true });

        carousel.addEventListener('touchmove', function (e) {
            var diff = touchStartX - e.touches[0].clientX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) current = Math.min(current + 1, total - 1);
                else current = Math.max(current - 1, 0);
                updateCarousel();
                touchStartX = e.touches[0].clientX;
            }
        }, { passive: true });

        carousel.addEventListener('touchend', function () {
            startAutoplay();
        });

        updateCarousel();
        startAutoplay();
    });
});

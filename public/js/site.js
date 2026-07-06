// Navbar, mobile menu, sliders, gallery, newsletter, scroll reveals
(function () {
    var navbar = document.getElementById('site-navbar');
    var menuBtn = document.getElementById('mobile-menu-btn');
    var mobileMenu = document.getElementById('mobile-menu');
    var overlay = document.getElementById('mobile-nav-overlay');
    var openIcon = document.querySelector('.menu-open-icon');
    var closeIcon = document.querySelector('.menu-close-icon');
    var isHome = window.location.pathname === '/';
    var scrollTicking = false;

    function openMobileMenu() {
        if (!mobileMenu || !menuBtn) return;
        mobileMenu.classList.remove('hidden');
        if (overlay) overlay.classList.remove('hidden');
        document.body.classList.add('menu-open');
        menuBtn.setAttribute('aria-expanded', 'true');
        menuBtn.setAttribute('aria-label', 'Close menu');
        if (openIcon) openIcon.classList.add('hidden');
        if (closeIcon) closeIcon.classList.remove('hidden');
    }

    function closeMobileMenu() {
        if (!mobileMenu || !menuBtn) return;
        mobileMenu.classList.add('hidden');
        if (overlay) overlay.classList.add('hidden');
        document.body.classList.remove('menu-open');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.setAttribute('aria-label', 'Open menu');
        if (openIcon) openIcon.classList.remove('hidden');
        if (closeIcon) closeIcon.classList.add('hidden');
    }

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function () {
            if (mobileMenu.classList.contains('hidden')) {
                openMobileMenu();
            } else {
                closeMobileMenu();
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', closeMobileMenu);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && mobileMenu && !mobileMenu.classList.contains('hidden')) {
            closeMobileMenu();
        }
    });

    if (isHome && navbar) {
        function updateNavbar() {
            scrollTicking = false;
            var scrolled = window.scrollY > 40;
            navbar.classList.toggle('navbar-transparent', !scrolled);
            navbar.classList.toggle('navbar-glass-dark', scrolled);
        }

        window.addEventListener('scroll', function () {
            if (!scrollTicking) {
                scrollTicking = true;
                requestAnimationFrame(updateNavbar);
            }
        }, { passive: true });

        updateNavbar();
    }

    // Fade-in sections on scroll
    if ('IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 });

        document.querySelectorAll('.reveal-up, .site-section').forEach(function (el) {
            revealObserver.observe(el);
        });
    } else {
        document.querySelectorAll('.reveal-up, .site-section').forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    // Content sliders
    document.querySelectorAll('[data-slider]').forEach(function (slider) {
        var name = slider.getAttribute('data-slider');
        var slides = slider.querySelectorAll('[data-slide]');
        if (!slides.length) return;

        var current = 0;
        var dotsWrap = document.querySelector('[data-slider-dots="' + name + '"]');
        var dots = dotsWrap ? dotsWrap.querySelectorAll('[data-dot]') : [];
        var autoTimer;

        function show(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('hidden', i !== current);
            });
            dots.forEach(function (dot, i) {
                var activeClass = name === 'offers' ? 'offers-dot-active' : 'testimonials-dot-active';
                dot.classList.toggle(activeClass, i === current);
            });
        }

        function startAuto() {
            if (slides.length < 2) return;
            clearInterval(autoTimer);
            autoTimer = setInterval(function () {
                show(current + 1);
            }, 7000);
        }

        slider.querySelectorAll('[data-slider-prev]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                show(current - 1);
                startAuto();
            });
        });
        slider.querySelectorAll('[data-slider-next]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                show(current + 1);
                startAuto();
            });
        });
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                show(parseInt(dot.getAttribute('data-dot'), 10));
                startAuto();
            });
        });

        startAuto();
    });

    // Gallery filters (supports multiple on page)
    document.querySelectorAll('[data-gallery-filters]').forEach(function (galleryFilters) {
        var grid = galleryFilters.parentElement.querySelector('[data-gallery-grid]');
        if (!grid) return;

        var items = grid.querySelectorAll('.gallery-masonry-item');
        galleryFilters.querySelectorAll('.gallery-filter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var filter = btn.getAttribute('data-filter');
                galleryFilters.querySelectorAll('.gallery-filter-btn').forEach(function (b) {
                    b.classList.remove('gallery-filter-btn-active');
                });
                btn.classList.add('gallery-filter-btn-active');
                items.forEach(function (item) {
                    var cat = item.getAttribute('data-category') || '';
                    item.style.display = filter === 'All' || cat === filter ? '' : 'none';
                });
            });
        });
    });

    // Newsletter
    var newsletterForm = document.querySelector('[data-newsletter-form]');
    if (newsletterForm) {
        var successMsg = document.querySelector('.newsletter-success');
        var errorMsg = document.querySelector('.newsletter-error');

        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var input = newsletterForm.querySelector('input[type="email"]');
            var email = (input.value || '').trim();
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                if (errorMsg) {
                    errorMsg.textContent = 'Please enter a valid email address.';
                    errorMsg.classList.remove('hidden');
                }
                return;
            }
            if (errorMsg) errorMsg.classList.add('hidden');
            newsletterForm.classList.add('hidden');
            if (successMsg) successMsg.classList.remove('hidden');
            input.value = '';
        });
    }
})();

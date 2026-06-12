/**
 * Royelle Hotel — Main JS
 * Page intro, scroll reveal, gallery, counters, accordions
 */
(function () {
    'use strict';

    /* ─── Page Intro Overlay ─── */
    function initPageReveal() {
        var overlay = document.querySelector('.page-intro');
        if (!overlay) return;
        window.addEventListener('load', function () {
            setTimeout(function () {
                overlay.classList.add('page-intro--out');
                overlay.addEventListener('transitionend', function () { overlay.remove(); }, { once: true });
            }, 100);
        });
    }

    /* ─── Header Scroll Behaviour ─── */
    function initHeader() {
        var header = document.querySelector('.site-header');
        if (!header) return;
        var tick = false;
        window.addEventListener('scroll', function () {
            if (tick) return;
            tick = true;
            requestAnimationFrame(function () {
                header.classList.toggle('is-scrolled', window.scrollY > 80);
                tick = false;
            });
        }, { passive: true });
    }

    /* ─── Mobile Menu ─── */
    function initMobileMenu() {
        var toggle  = document.querySelector('.js-menu-toggle');
        var nav     = document.querySelector('.js-mobile-nav');
        var overlay = document.querySelector('.js-nav-overlay');
        if (!toggle || !nav) return;

        function close() {
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('nav-open');
            if (overlay) overlay.classList.remove('is-active');
        }

        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
            document.body.classList.toggle('nav-open', open);
            if (overlay) overlay.classList.toggle('is-active', open);
        });

        if (overlay) overlay.addEventListener('click', close);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    }

    /* ─── Scroll Reveal ─── */
    function initScrollReveal() {
        var els = document.querySelectorAll('[data-reveal]');
        if (!els.length) return;

        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('revealed'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el    = entry.target;
                var delay = parseInt(el.dataset.revealDelay || '0', 10);
                setTimeout(function () { el.classList.add('revealed'); }, delay);
                observer.unobserve(el);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        /* Stagger siblings inside [data-reveal-group] */
        document.querySelectorAll('[data-reveal-group]').forEach(function (group) {
            var children = group.querySelectorAll('[data-reveal]');
            children.forEach(function (el, i) {
                if (!el.dataset.revealDelay) el.dataset.revealDelay = String(i * 110);
            });
        });

        els.forEach(function (el) { observer.observe(el); });
    }

    /* ─── Animated Counters ─── */
    function initCounters() {
        var els = document.querySelectorAll('[data-count]');
        if (!els.length || !('IntersectionObserver' in window)) return;

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                runCounter(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.5 });

        els.forEach(function (el) { observer.observe(el); });
    }

    function runCounter(el) {
        var target   = parseFloat(el.dataset.count || '0');
        var suffix   = el.dataset.suffix  || '';
        var prefix   = el.dataset.prefix  || '';
        var decimals = parseInt(el.dataset.decimals || '0', 10);
        var duration = 2200;
        var start    = performance.now();

        function tick(now) {
            var elapsed  = now - start;
            var progress = Math.min(elapsed / duration, 1);
            var eased    = 1 - Math.pow(1 - progress, 4);
            var val      = (target * eased).toFixed(decimals);
            el.textContent = prefix + val + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }

    /* ─── Property Gallery ─── */
    function initGallery() {
        document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
            var thumbs  = gallery.querySelectorAll('.property-gallery__thumb');
            var mainImg = gallery.querySelector('[data-gallery-main]');
            var countEl = gallery.querySelector('.gallery-count');
            if (!thumbs.length || !mainImg) return;

            thumbs.forEach(function (thumb, i) {
                thumb.addEventListener('click', function () {
                    var img = thumb.querySelector('img');
                    if (!img) return;

                    mainImg.style.opacity   = '0';
                    mainImg.style.transform = 'scale(1.04)';

                    setTimeout(function () {
                        mainImg.src             = img.src;
                        mainImg.alt             = img.alt;
                        mainImg.style.opacity   = '1';
                        mainImg.style.transform = 'scale(1)';
                    }, 240);

                    thumbs.forEach(function (t) { t.classList.remove('is-active'); });
                    thumb.classList.add('is-active');

                    if (countEl) countEl.textContent = (i + 1) + ' / ' + thumbs.length;
                });
            });

            if (thumbs[0]) thumbs[0].classList.add('is-active');
            if (countEl && thumbs.length) countEl.textContent = '1 / ' + thumbs.length;
        });
    }

    /* ─── Accordions ─── */
    function initAccordions() {
        document.querySelectorAll('[data-accordion-trigger]').forEach(function (btn) {
            var item  = btn.closest('[data-accordion]');
            var panel = item && item.querySelector('[data-accordion-panel]');
            if (!panel) return;

            /* Start closed unless .is-open */
            if (!item.classList.contains('is-open')) {
                panel.style.maxHeight = '0';
                panel.style.overflow  = 'hidden';
            } else {
                panel.style.maxHeight = panel.scrollHeight + 'px';
            }
            panel.style.transition = 'max-height 0.35s ease';

            btn.addEventListener('click', function () {
                var open = item.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', String(open));
                panel.style.maxHeight = open ? panel.scrollHeight + 'px' : '0';
            });
        });

        /* Plugin accordion buttons */
        document.querySelectorAll('[data-sbm-accordion-button]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var panel = btn.nextElementSibling;
                if (!panel) return;
                var expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!expanded));
                if (expanded) panel.setAttribute('hidden', '');
                else panel.removeAttribute('hidden');
                var icon = btn.querySelector('.sbm-accordion__icon');
                if (icon) icon.textContent = expanded ? '+' : '−';
            });
        });
    }

    /* ─── Hero Parallax ─── */
    function initParallax() {
        var bg = document.querySelector('.hero-bg, .hero-media');
        if (!bg || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var tick = false;
        window.addEventListener('scroll', function () {
            if (tick) return;
            tick = true;
            requestAnimationFrame(function () {
                bg.style.transform = 'translateY(' + (window.scrollY * 0.38) + 'px)';
                tick = false;
            });
        }, { passive: true });
    }

    /* ─── Testimonials Carousel ─── */
    function initTestimonials() {
        var track = document.querySelector('.testimonials-track');
        if (!track) return;
        var items = Array.from(track.querySelectorAll('.testimonial-card'));
        if (items.length < 2) return;

        var dots     = document.querySelectorAll('.testi-dot');
        var prevBtn  = document.querySelector('.testi-prev');
        var nextBtn  = document.querySelector('.testi-next');
        var current  = 0;

        function goTo(n) {
            items[current].classList.remove('is-active');
            if (dots[current]) dots[current].classList.remove('is-active');
            current = (n + items.length) % items.length;
            items[current].classList.add('is-active');
            if (dots[current]) dots[current].classList.add('is-active');
        }

        items[0].classList.add('is-active');
        if (dots[0]) dots[0].classList.add('is-active');

        dots.forEach(function (dot, i) { dot.addEventListener('click', function () { goTo(i); }); });
        if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });

        var autoTimer = setInterval(function () { goTo(current + 1); }, 5500);
        track.addEventListener('mouseenter', function () { clearInterval(autoTimer); });
    }

    /* ─── Date Inputs — today as min ─── */
    function initDateInputs() {
        var today = new Date().toISOString().split('T')[0];
        document.querySelectorAll('input[type="date"]').forEach(function (inp) {
            if (!inp.min) inp.min = today;
        });
    }

    /* ─── Smooth Scroll for # links ─── */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var id  = a.getAttribute('href').slice(1);
                var tgt = id && document.getElementById(id);
                if (!tgt) return;
                e.preventDefault();
                window.scrollTo({ top: tgt.getBoundingClientRect().top + window.scrollY - 110, behavior: 'smooth' });
            });
        });
    }

    /* ─── Sticky Sidebar Height ─── */
    function initStickyHeight() {
        var inner = document.querySelector('.property-sidebar__inner');
        if (!inner) return;
        function update() { inner.style.maxHeight = (window.innerHeight - 120) + 'px'; }
        window.addEventListener('resize', update, { passive: true });
        update();
    }

    /* ─── Booking Modal Drawer ─── */
    function initBookingModal() {
        var modal   = document.getElementById('booking-modal');
        var overlay = document.querySelector('.js-booking-overlay');
        if (!modal) return;

        var openers = document.querySelectorAll('.js-open-booking');
        var closers = document.querySelectorAll('.js-close-booking');

        function open() {
            modal.classList.add('is-open');
            if (overlay) overlay.classList.add('is-active');
            document.body.classList.add('nav-open'); /* lock scroll */
            modal.setAttribute('aria-hidden', 'false');
            if (overlay) overlay.setAttribute('aria-hidden', 'false');
            /* Focus first input */
            setTimeout(function () {
                var first = modal.querySelector('input, select, textarea');
                if (first) first.focus();
            }, 460);
        }

        function close() {
            modal.classList.remove('is-open');
            if (overlay) overlay.classList.remove('is-active');
            document.body.classList.remove('nav-open');
            modal.setAttribute('aria-hidden', 'true');
            if (overlay) overlay.setAttribute('aria-hidden', 'true');
        }

        openers.forEach(function (btn) { btn.addEventListener('click', open); });
        closers.forEach(function (btn) { btn.addEventListener('click', close); });
        if (overlay) overlay.addEventListener('click', close);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
        });

        /* Also trigger via anchor #sbm-booking-form links */
        document.querySelectorAll('a[href="#sbm-booking-form"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                open();
            });
        });
    }

    /* ─── Hide floating bar when modal is open ─── */
    function initBookingBarVisibility() {
        var bar = document.querySelector('.property-book-bar');
        var modal = document.getElementById('booking-modal');
        if (!bar || !modal) return;

        var observer = new MutationObserver(function () {
            bar.style.opacity = modal.classList.contains('is-open') ? '0' : '1';
            bar.style.pointerEvents = modal.classList.contains('is-open') ? 'none' : '';
        });
        observer.observe(modal, { attributes: true, attributeFilter: ['class'] });
    }

    /* ─── Init All ─── */
    document.addEventListener('DOMContentLoaded', function () {
        initPageReveal();
        initHeader();
        initMobileMenu();
        initScrollReveal();
        initCounters();
        initGallery();
        initAccordions();
        initParallax();
        initTestimonials();
        initDateInputs();
        initSmoothScroll();
        initStickyHeight();
        initBookingModal();
        initBookingBarVisibility();
    });
}());

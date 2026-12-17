(function () {
    'use strict';

    var root = document.querySelector('[data-tm-banner]');
    if (!root) {
        return;
    }

    var slides = Array.prototype.slice.call(root.querySelectorAll('[data-tm-slide]'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-tm-banner-dot]'));
    var prevButton = root.querySelector('[data-tm-banner-prev]');
    var nextButton = root.querySelector('[data-tm-banner-next]');
    var intervalMs = parseInt(root.getAttribute('data-autoplay-ms'), 10) || 0;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var current = 0;
    var autoplayId = null;
    var paused = false;

    if (!slides.length) {
        return;
    }

    if (slides.length < 2) {
        root.classList.add('tm-banners--single');
    }

    function setSlideState(slide, active) {
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');

        if ('inert' in slide) {
            slide.inert = !active;
        }

        var focusable = slide.querySelectorAll('a, button');
        Array.prototype.forEach.call(focusable, function (element) {
            if (active) {
                element.removeAttribute('tabindex');
            } else {
                element.setAttribute('tabindex', '-1');
            }
        });
    }

    function updateIndicators() {
        dots.forEach(function (dot, index) {
            var active = index === current;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
            dot.setAttribute('aria-current', active ? 'true' : 'false');
        });
    }

    function stopAutoplay() {
        if (autoplayId !== null) {
            window.clearInterval(autoplayId);
            autoplayId = null;
        }
    }

    function startAutoplay() {
        stopAutoplay();
        if (intervalMs <= 0 || paused || reduceMotion || document.hidden || slides.length < 2) {
            return;
        }
        autoplayId = window.setInterval(function () {
            showSlide(current + 1, false);
        }, intervalMs);
    }

    function restartAutoplay() {
        stopAutoplay();
        startAutoplay();
    }

    function showSlide(index, userInitiated) {
        if (!slides.length) {
            return;
        }

        var count = slides.length;
        current = ((index % count) + count) % count;

        slides.forEach(function (slide, slideIndex) {
            setSlideState(slide, slideIndex === current);
        });
        updateIndicators();

        if (userInitiated) {
            restartAutoplay();
        }
    }

    function pauseAutoplay() {
        paused = true;
        stopAutoplay();
    }

    function resumeAutoplay() {
        paused = false;
        startAutoplay();
    }

    if (prevButton) {
        prevButton.addEventListener('click', function () {
            showSlide(current - 1, true);
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            showSlide(current + 1, true);
        });
    }

    dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            showSlide(index, true);
        });
    });

    root.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            showSlide(current - 1, true);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            showSlide(current + 1, true);
        } else if (event.key === 'Home') {
            event.preventDefault();
            showSlide(0, true);
        } else if (event.key === 'End') {
            event.preventDefault();
            showSlide(slides.length - 1, true);
        }
    });

    root.addEventListener('mouseenter', pauseAutoplay);
    root.addEventListener('mouseleave', resumeAutoplay);

    root.addEventListener('focusin', pauseAutoplay);
    root.addEventListener('focusout', function () {
        window.setTimeout(function () {
            if (!root.contains(document.activeElement)) {
                resumeAutoplay();
            }
        }, 0);
    });

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    });

    // Свайпы на мобильных устройствах
    var pointerStart = null;

    root.addEventListener('pointerdown', function (event) {
        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }
        if (event.target.closest && event.target.closest('a, button')) {
            return;
        }
        pointerStart = { x: event.clientX, y: event.clientY, id: event.pointerId };
    });

    root.addEventListener('pointerup', function (event) {
        if (!pointerStart || event.pointerId !== pointerStart.id) {
            return;
        }
        var dx = event.clientX - pointerStart.x;
        var dy = event.clientY - pointerStart.y;
        pointerStart = null;

        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.3) {
            showSlide(dx < 0 ? current + 1 : current - 1, true);
        }
    });

    root.addEventListener('pointercancel', function () {
        pointerStart = null;
    });

    showSlide(0, false);
    startAutoplay();
})();

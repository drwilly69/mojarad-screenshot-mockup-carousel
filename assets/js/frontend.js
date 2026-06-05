(function () {
    'use strict';

    function ready(callback) {
        if (document.readyState !== 'loading') {
            callback();
            return;
        }

        document.addEventListener('DOMContentLoaded', callback);
    }

    function clamp(value, min, max) {
        return Math.min(Math.max(value, min), max);
    }

    function waitForImage(img) {
        return new Promise(function (resolve) {
            if (!img) {
                resolve();
                return;
            }

            if (img.complete && img.naturalWidth > 0 && img.naturalHeight > 0) {
                resolve(img);
                return;
            }

            img.addEventListener('load', function () {
                resolve(img);
            }, { once: true });

            img.addEventListener('error', function () {
                resolve(img);
            }, { once: true });
        });
    }

    function loadImage(img) {
        if (!img) {
            return Promise.resolve();
        }

        const realSrc = img.getAttribute('data-src');

        if (!realSrc) {
            img.closest('.mojasmc-screen')?.classList.add('is-loaded');
            return waitForImage(img);
        }

        if (img.getAttribute('src') !== realSrc) {
            img.setAttribute('src', realSrc);
        }

        return waitForImage(img).then(function () {
            img.removeAttribute('data-src');
            img.classList.add('is-loaded');

            const screen = img.closest('.mojasmc-screen');

            if (screen) {
                screen.classList.add('is-loaded');
            }
        });
    }

    function initShowcase(root) {
        const slides = Array.from(root.querySelectorAll('.mojasmc-slide'));
        const dots = Array.from(root.querySelectorAll('.mojasmc-dot'));
        const nextBtn = root.querySelector('.mojasmc-next');
        const prevBtn = root.querySelector('.mojasmc-prev');

        if (!slides.length) {
            return;
        }

        let activeIndex = 0;
        let timer = null;
        let activeAnimations = [];
        let isPrepared = false;
        let isInView = false;
        let isStarted = false;
        let isPointerPaused = false;
        let preloadTimer = null;

        const autoplay = root.dataset.autoplay !== 'false';
        const pauseHover = root.dataset.pauseHover !== 'false';

        const scrollDurationSeconds = clamp(parseInt(root.dataset.scrollDuration || '16', 10), 3, 90);
        const startHoldPercent = clamp(parseInt(root.dataset.startHold || '4', 10), 0, 40);
        const endHoldPercent = clamp(parseInt(root.dataset.endHold || '6', 10), 0, 40);

        const scrollDuration = scrollDurationSeconds * 1000;
        const slideDuration = scrollDuration + 500;

        function clearTimer() {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
        }

        function clearPreloadTimer() {
            if (preloadTimer) {
                clearTimeout(preloadTimer);
                preloadTimer = null;
            }
        }

        function cancelAnimations(resetImages) {
            activeAnimations.forEach(function (animation) {
                try {
                    animation.cancel();
                } catch (e) {}
            });

            activeAnimations = [];

            if (resetImages) {
                root.querySelectorAll('.mojasmc-scroll-img').forEach(function (img) {
                    img.style.transform = 'translate3d(0, 0, 0)';
                });
            }
        }

        function pauseAnimations() {
            activeAnimations.forEach(function (animation) {
                try {
                    animation.pause();
                } catch (e) {}
            });
        }

        function resumeAnimations() {
            activeAnimations.forEach(function (animation) {
                try {
                    animation.play();
                } catch (e) {}
            });
        }

        function getScrollDistance(img, screen) {
            const screenWidth = screen.clientWidth;
            const screenHeight = screen.clientHeight;

            if (!screenWidth || !screenHeight || !img.naturalWidth || !img.naturalHeight) {
                return 0;
            }

            const renderedImageHeight = (img.naturalHeight / img.naturalWidth) * screenWidth;

            return Math.min(0, screenHeight - renderedImageHeight);
        }

        function getSlideImages(slide) {
            return Array.from(slide.querySelectorAll('.mojasmc-scroll-img'));
        }

        function loadSlideImages(index) {
            const slide = slides[index];

            if (!slide) {
                return Promise.resolve();
            }

            const images = getSlideImages(slide);

            return Promise.all(images.map(loadImage));
        }

        function preloadSlidesProgressively(startIndex) {
            clearPreloadTimer();

            if (!isInView) {
                return;
            }

            let offset = 1;

            function preloadNext() {
                if (!isInView) {
                    return;
                }

                if (offset >= slides.length) {
                    return;
                }

                const index = (startIndex + offset) % slides.length;

                loadSlideImages(index).then(function () {
                    offset++;
                    preloadTimer = setTimeout(preloadNext, 1200);
                });
            }

            preloadTimer = setTimeout(preloadNext, 1200);
        }

        function updateActiveClasses() {
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === activeIndex);
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === activeIndex);
            });
        }

        function startScrollForSlide(slide) {
            if (!isInView || !isStarted || isPointerPaused) {
                return;
            }

            cancelAnimations(false);

            loadSlideImages(activeIndex).then(function () {
                if (!isInView || !isStarted || isPointerPaused) {
                    return;
                }

                const screens = Array.from(slide.querySelectorAll('.mojasmc-screen'));

                activeAnimations = [];

                screens.forEach(function (screen) {
                    const img = screen.querySelector('.mojasmc-scroll-img');

                    if (!img) {
                        return;
                    }

                    img.style.transform = 'translate3d(0, 0, 0)';

                    const distance = getScrollDistance(img, screen);

                    if (distance === 0) {
                        return;
                    }

                    const startOffset = startHoldPercent / 100;
                    const endOffset = 1 - (endHoldPercent / 100);
                    const safeEndOffset = Math.max(startOffset + 0.1, endOffset);

                    const animation = img.animate(
                        [
                            {
                                transform: 'translate3d(0, 0, 0)',
                                offset: 0
                            },
                            {
                                transform: 'translate3d(0, 0, 0)',
                                offset: startOffset
                            },
                            {
                                transform: 'translate3d(0, ' + distance + 'px, 0)',
                                offset: safeEndOffset
                            },
                            {
                                transform: 'translate3d(0, ' + distance + 'px, 0)',
                                offset: 1
                            }
                        ],
                        {
                            duration: scrollDuration,
                            easing: 'cubic-bezier(0.55, 0, 0.2, 1)',
                            fill: 'forwards'
                        }
                    );

                    activeAnimations.push(animation);
                });

                scheduleNext();
            });
        }

        function setActive(index) {
            activeIndex = (index + slides.length) % slides.length;

            cancelAnimations(true);
            updateActiveClasses();

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    startScrollForSlide(slides[activeIndex]);
                    preloadSlidesProgressively(activeIndex);
                });
            });
        }

        function scheduleNext() {
            clearTimer();

            if (!isPrepared || !isInView || !isStarted || isPointerPaused) {
                return;
            }

            if (!autoplay || slides.length < 2 || root.classList.contains('is-paused')) {
                return;
            }

            timer = setTimeout(function () {
                goTo(activeIndex + 1);
            }, slideDuration);
        }

        function goTo(index) {
            if (!isPrepared || !isInView || !isStarted) {
                return;
            }

            setActive(index);
        }

        function next() {
            goTo(activeIndex + 1);
        }

        function prev() {
            goTo(activeIndex - 1);
        }

        function startShowcase() {
            if (!isPrepared || !isInView) {
                return;
            }

            if (!isStarted) {
                isStarted = true;
                root.classList.remove('mojasmc-is-idle');
                root.classList.add('mojasmc-is-active');

                loadSlideImages(activeIndex).then(function () {
                    setActive(activeIndex);
                });

                return;
            }

            root.classList.remove('is-paused');
            resumeAnimations();
            scheduleNext();
            preloadSlidesProgressively(activeIndex);
        }

        function pauseShowcase() {
            clearTimer();
            clearPreloadTimer();

            root.classList.add('is-paused');
            pauseAnimations();
        }

        function prepare() {
            if (isPrepared) {
                return;
            }

            isPrepared = true;
            updateActiveClasses();

            root.classList.add('mojasmc-is-prepared');
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                if (!isStarted && isInView) {
                    startShowcase();
                    return;
                }

                next();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                if (!isStarted && isInView) {
                    startShowcase();
                    return;
                }

                prev();
            });
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const index = parseInt(dot.dataset.index || '0', 10);

                if (!isPrepared || !isInView) {
                    return;
                }

                if (!isStarted) {
                    isStarted = true;
                }

                setActive(index);
            });
        });

        if (pauseHover) {
            root.addEventListener('mouseenter', function () {
                if (!isStarted || !isInView) {
                    return;
                }

                isPointerPaused = true;
                pauseShowcase();
            });

            root.addEventListener('mouseleave', function () {
                if (!isStarted || !isInView) {
                    return;
                }

                isPointerPaused = false;
                root.classList.remove('is-paused');
                resumeAnimations();
                scheduleNext();
                preloadSlidesProgressively(activeIndex);
            });
        }

        window.addEventListener('resize', function () {
            if (!isPrepared || !isInView || !isStarted) {
                return;
            }

            setActive(activeIndex);
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.target !== root) {
                            return;
                        }

                        if (entry.isIntersecting) {
                            isInView = true;
                            prepare();
                            startShowcase();
                        } else {
                            isInView = false;
                            pauseShowcase();
                        }
                    });
                },
                {
                    root: null,
                    rootMargin: '350px 0px 350px 0px',
                    threshold: 0.12
                }
            );

            observer.observe(root);
        } else {
            isInView = true;
            prepare();
            startShowcase();
        }
    }

    ready(function () {
        document.querySelectorAll('.mojasmc-showcase').forEach(initShowcase);
    });
})();
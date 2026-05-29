(function () {
    'use strict';

    function ready(callback) {
        if (document.readyState !== 'loading') {
            callback();
            return;
        }

        document.addEventListener('DOMContentLoaded', callback);
    }

    function waitForImage(img) {
        return new Promise(function (resolve) {
            if (!img) {
                resolve();
                return;
            }

            if (img.complete && img.naturalWidth > 0 && img.naturalHeight > 0) {
                resolve();
                return;
            }

            img.addEventListener('load', resolve, { once: true });
            img.addEventListener('error', resolve, { once: true });
        });
    }

    function clamp(value, min, max) {
        return Math.min(Math.max(value, min), max);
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

        function scheduleNext() {
            clearTimer();

            if (!isPrepared || !isInView || !isStarted) {
                return;
            }

            if (!autoplay || slides.length < 2 || root.classList.contains('is-paused')) {
                return;
            }

            timer = setTimeout(function () {
                goTo(activeIndex + 1);
            }, slideDuration);
        }

        function cancelAnimations() {
            activeAnimations.forEach(function (animation) {
                try {
                    animation.cancel();
                } catch (e) {}
            });

            activeAnimations = [];

            root.querySelectorAll('.mojasmc-scroll-img').forEach(function (img) {
                img.style.transform = 'translate3d(0, 0, 0)';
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

        function startScrollForSlide(slide) {
            if (!isInView || !isStarted) {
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
        }

        function updateActiveClasses() {
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === activeIndex);
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === activeIndex);
            });
        }

        function setActive(index) {
            activeIndex = (index + slides.length) % slides.length;

            cancelAnimations();
            updateActiveClasses();

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    startScrollForSlide(slides[activeIndex]);
                });
            });
        }

        function goTo(index) {
            if (!isPrepared || !isInView || !isStarted) {
                return;
            }

            setActive(index);
            scheduleNext();
        }

        function next() {
            goTo(activeIndex + 1);
        }

        function prev() {
            goTo(activeIndex - 1);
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

        function resetShowcase() {
            clearTimer();
            cancelAnimations();

            activeIndex = 0;
            isStarted = false;

            updateActiveClasses();

            root.classList.remove('is-paused');
        }

        function startShowcaseFromBeginning() {
            if (!isPrepared || !isInView) {
                return;
            }

            clearTimer();
            cancelAnimations();

            activeIndex = 0;
            isStarted = true;

            updateActiveClasses();

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    startScrollForSlide(slides[activeIndex]);
                    scheduleNext();
                });
            });
        }

        function prepare(callback) {
            const images = Array.from(root.querySelectorAll('.mojasmc-scroll-img'));
            const promises = images.map(waitForImage);

            Promise.all(promises).then(function () {
                isPrepared = true;
                updateActiveClasses();

                if (typeof callback === 'function') {
                    callback();
                }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                if (!isStarted && isInView) {
                    startShowcaseFromBeginning();
                    return;
                }

                next();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                if (!isStarted && isInView) {
                    startShowcaseFromBeginning();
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
                scheduleNext();
            });
        });

        if (pauseHover) {
            root.addEventListener('mouseenter', function () {
                if (!isStarted || !isInView) {
                    return;
                }

                root.classList.add('is-paused');
                clearTimer();
                pauseAnimations();
            });

            root.addEventListener('mouseleave', function () {
                if (!isStarted || !isInView) {
                    return;
                }

                root.classList.remove('is-paused');
                resumeAnimations();
                scheduleNext();
            });
        }

        window.addEventListener('resize', function () {
            if (!isPrepared || !isInView || !isStarted) {
                return;
            }

            setActive(activeIndex);
            scheduleNext();
        });

        prepare(function () {
            if (!('IntersectionObserver' in window)) {
                isInView = true;
                startShowcaseFromBeginning();
            }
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
                            startShowcaseFromBeginning();
                        } else {
                            isInView = false;
                            resetShowcase();
                        }
                    });
                },
                {
                    root: null,
                    rootMargin: '0px 0px -10% 0px',
                    threshold: 0.28
                }
            );

            observer.observe(root);
        }
    }

    ready(function () {
        document.querySelectorAll('.mojasmc-showcase').forEach(initShowcase);
    });
})();
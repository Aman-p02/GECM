/**
 * Home page scripts for carousels, sliders, and notice board.
 */
document.addEventListener("DOMContentLoaded", () => {
    // ==============================================================
    // 1. Unified Brisk Card-by-Card Snap Auto-Carousel (Dept & Alumni)
    // ==============================================================
    function setupSnapAutoCarousel({
        trackEl,
        wrapperEl,
        leftBtnEl,
        rightBtnEl,
        cardSelector,
        autoStepMs = 3000,
        transitionMs = 420
    }) {
        if (!trackEl) return;

        const originalCards = Array.from(trackEl.querySelectorAll(cardSelector));
        if (originalCards.length === 0) return;

        let isCloned = false;
        let firstClone = null;
        let loopSpan = 0;
        let autoTimer = null;
        let resumeTimer = null;
        let animFrameId = null;
        let mobileUpdateTimer = null;
        let isInViewport = true;
        let isHovered = false;
        let isFocused = false;
        let isTouching = false;
        let lastTouchTime = 0;
        let hadMobileActive = false;

        function getScrollStep() {
            const firstCard = trackEl.querySelector(cardSelector);
            if (!firstCard) return 312;
            const styles = window.getComputedStyle(trackEl);
            const gap = parseFloat(styles.columnGap || styles.gap || "24") || 24;
            return firstCard.getBoundingClientRect().width + gap;
        }

        function updateLoopSpan() {
            if (!isCloned || !firstClone || !originalCards[0]) {
                loopSpan = 0;
                return;
            }
            const span = firstClone.getBoundingClientRect().left - originalCards[0].getBoundingClientRect().left;
            if (span > 0) {
                loopSpan = span;
            }
        }

        function updateMobileActiveCard() {
            const isMobile = window.innerWidth <= 768;
            const cards = trackEl.querySelectorAll(cardSelector);
            if (!isMobile) {
                if (hadMobileActive) {
                    cards.forEach((c) => c.classList.remove("is-active"));
                    hadMobileActive = false;
                }
                return;
            }

            const rect = trackEl.getBoundingClientRect();
            const center = rect.left + rect.width / 2;
            let closest = null;
            let minDist = Infinity;

            cards.forEach((card) => {
                const cRect = card.getBoundingClientRect();
                const dist = Math.abs(center - (cRect.left + cRect.width / 2));
                if (dist < minDist) {
                    minDist = dist;
                    closest = card;
                }
            });

            cards.forEach((card) => {
                card.classList.toggle("is-active", card === closest);
            });
            hadMobileActive = true;
        }

        function scheduleMobileActiveUpdate(delayMs = 80) {
            if (window.innerWidth > 768) {
                if (hadMobileActive) updateMobileActiveCard();
                return;
            }
            if (mobileUpdateTimer) clearTimeout(mobileUpdateTimer);
            mobileUpdateTimer = setTimeout(() => {
                mobileUpdateTimer = null;
                updateMobileActiveCard();
            }, delayMs);
        }

        function ensureClones() {
            if (isCloned) return;
            const frag = document.createDocumentFragment();
            originalCards.forEach((card, idx) => {
                const clone = card.cloneNode(true);
                clone.setAttribute("aria-hidden", "true");
                clone.setAttribute("data-carousel-clone", "true");
                if (clone.hasAttribute("id")) clone.removeAttribute("id");
                if (clone.matches("a, button, [tabindex]")) {
                    clone.setAttribute("tabindex", "-1");
                }
                clone.querySelectorAll("a, button, [tabindex]").forEach((el) => {
                    el.setAttribute("tabindex", "-1");
                });
                clone.classList.remove("is-active");
                if (idx === 0) firstClone = clone;
                frag.appendChild(clone);
            });
            trackEl.appendChild(frag);
            isCloned = true;
        }

        function cancelActiveTween() {
            if (animFrameId !== null) {
                cancelAnimationFrame(animFrameId);
                animFrameId = null;
            }
            trackEl.classList.remove("is-animating-step");
        }

        function animateScrollTo(targetLeft, durationMs) {
            cancelActiveTween();
            const startLeft = trackEl.scrollLeft;
            const delta = targetLeft - startLeft;
            if (Math.abs(delta) < 1) {
                trackEl.scrollLeft = targetLeft;
                updateMobileActiveCard();
                return;
            }

            trackEl.classList.add("is-animating-step");
            const startTime = performance.now();

            function stepFrame(now) {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / durationMs);
                const eased = 1 - Math.pow(1 - progress, 3);
                trackEl.scrollLeft = startLeft + delta * eased;

                if (progress < 1) {
                    animFrameId = requestAnimationFrame(stepFrame);
                } else {
                    animFrameId = null;
                    trackEl.scrollLeft = targetLeft;
                    trackEl.classList.remove("is-animating-step");
                    updateMobileActiveCard();
                }
            }

            animFrameId = requestAnimationFrame(stepFrame);
        }

        function hasOverflow() {
            const singleWidth = (isCloned && loopSpan > 0) ? loopSpan : trackEl.scrollWidth;
            return singleWidth > trackEl.clientWidth + 5;
        }

        function syncOverflowState() {
            const overflows = hasOverflow();
            if (!overflows) {
                stopAutoTimer();
                cancelActiveTween();
                trackEl.classList.add("no-overflow");
                if (wrapperEl) wrapperEl.classList.remove("has-overflow");
                if (leftBtnEl) leftBtnEl.style.display = "none";
                if (rightBtnEl) rightBtnEl.style.display = "none";
            } else {
                trackEl.classList.remove("no-overflow");
                if (wrapperEl) wrapperEl.classList.add("has-overflow");
                if (leftBtnEl) leftBtnEl.style.display = "";
                if (rightBtnEl) rightBtnEl.style.display = "";
                ensureClones();
                updateLoopSpan();
            }
            updateMobileActiveCard();
            return overflows;
        }

        function stepOneCard(direction, customDurationMs = transitionMs) {
            if (!syncOverflowState()) return;
            updateLoopSpan();
            const step = getScrollStep();
            if (step <= 0) return;

            cancelActiveTween();
            trackEl.classList.add("is-animating-step");

            if (isCloned && loopSpan > 0) {
                if (direction > 0 && trackEl.scrollLeft >= loopSpan - 4) {
                    trackEl.scrollLeft = trackEl.scrollLeft % loopSpan;
                } else if (direction < 0 && trackEl.scrollLeft < step * 0.5) {
                    trackEl.scrollLeft += loopSpan;
                }
            }

            const currentIndex = Math.round(trackEl.scrollLeft / step);
            let targetLeft = (currentIndex + direction) * step;
            const maxScroll = Math.max(0, trackEl.scrollWidth - trackEl.clientWidth);
            targetLeft = Math.max(0, Math.min(targetLeft, maxScroll));

            animateScrollTo(targetLeft, customDurationMs);
        }

        function stopAutoTimer() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        function canAutoRun() {
            return isInViewport && !document.hidden && !isHovered && !isFocused && !isTouching && hasOverflow();
        }

        function startAutoTimer() {
            stopAutoTimer();
            if (!canAutoRun()) return;
            autoTimer = setInterval(() => {
                if (!canAutoRun()) return;
                stepOneCard(1, transitionMs);
            }, autoStepMs);
        }

        function pauseForInteraction(delayMs = 0) {
            stopAutoTimer();
            if (resumeTimer) {
                clearTimeout(resumeTimer);
                resumeTimer = null;
            }
            if (delayMs > 0) {
                resumeTimer = setTimeout(() => {
                    resumeTimer = null;
                    startAutoTimer();
                }, delayMs);
            }
        }

        syncOverflowState();
        startAutoTimer();

        window.addEventListener("resize", () => {
            syncOverflowState();
            startAutoTimer();
        }, { passive: true });

        window.addEventListener("load", () => {
            syncOverflowState();
            startAutoTimer();
        });

        if ("IntersectionObserver" in window) {
            const visObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    isInViewport = entry.isIntersecting;
                    if (isInViewport) {
                        startAutoTimer();
                    } else {
                        stopAutoTimer();
                        cancelActiveTween();
                    }
                });
            }, { threshold: 0.12 });
            visObserver.observe(wrapperEl || trackEl);
        }

        trackEl.addEventListener("scroll", () => {
            if (animFrameId === null) {
                scheduleMobileActiveUpdate(75);
            }
        }, { passive: true });

        // Mouse hover pause (ignore touch synthetic pointer events)
        trackEl.addEventListener("pointerenter", (e) => {
            if (e.pointerType && e.pointerType !== "mouse") return;
            if (Date.now() - lastTouchTime < 800) return;
            isHovered = true;
            pauseForInteraction(0);
        });

        trackEl.addEventListener("pointerleave", (e) => {
            if (e.pointerType && e.pointerType !== "mouse") return;
            isHovered = false;
            pauseForInteraction(350);
        });

        // Keyboard focus pause
        trackEl.addEventListener("focusin", () => {
            isFocused = true;
            pauseForInteraction(0);
        });

        trackEl.addEventListener("focusout", () => {
            isFocused = false;
            pauseForInteraction(450);
        });

        // Touch swipe pause (yields cleanly to native CSS x mandatory swipe snap)
        trackEl.addEventListener("touchstart", () => {
            lastTouchTime = Date.now();
            isTouching = true;
            isHovered = false;
            cancelActiveTween();
            pauseForInteraction(0);
        }, { passive: true });

        function endTouch() {
            lastTouchTime = Date.now();
            isTouching = false;
            scheduleMobileActiveUpdate(140);
            pauseForInteraction(2600);
        }

        trackEl.addEventListener("touchend", endTouch, { passive: true });
        trackEl.addEventListener("touchcancel", endTouch, { passive: true });

        // Horizontal wheel pause
        trackEl.addEventListener("wheel", (e) => {
            if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
                cancelActiveTween();
                pauseForInteraction(2200);
            }
        }, { passive: true });

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                stopAutoTimer();
                cancelActiveTween();
            } else {
                startAutoTimer();
            }
        });

        [leftBtnEl, rightBtnEl].forEach((btn, idx) => {
            if (!btn) return;
            const dir = idx === 0 ? -1 : 1;
            btn.addEventListener("click", () => {
                stepOneCard(dir, 360);
                pauseForInteraction(2600);
            });
            btn.addEventListener("pointerenter", (e) => {
                if (e.pointerType && e.pointerType !== "mouse") return;
                isHovered = true;
                pauseForInteraction(0);
            });
            btn.addEventListener("pointerleave", (e) => {
                if (e.pointerType && e.pointerType !== "mouse") return;
                isHovered = false;
                pauseForInteraction(450);
            });
        });
    }

    const alumniCarousel = document.getElementById("alumniCarousel");
    setupSnapAutoCarousel({
        trackEl: alumniCarousel,
        wrapperEl: document.getElementById("alumniWrapper") || (alumniCarousel ? alumniCarousel.parentElement : null),
        leftBtnEl: document.getElementById("alumniLeftBtn") || document.querySelector(".alumni-wrapper .left-btn"),
        rightBtnEl: document.getElementById("alumniRightBtn") || document.querySelector(".alumni-wrapper .right-btn"),
        cardSelector: ".alumni-card",
        autoStepMs: 3000,
        transitionMs: 420
    });

    // ==============================================================
    // 2. Interactive Touch/Swipe & Auto Slider Helper
    // ==============================================================
    function setupSwipeableSlider(sliderId, dotsId, slideSelector, autoIntervalMs = 3500) {
        const slider = document.getElementById(sliderId);
        const dotsContainer = document.getElementById(dotsId);
        if (!slider) return;

        const slides = slider.querySelectorAll(slideSelector);
        const totalSlides = slides.length;
        if (totalSlides === 0) return;

        const container = slider.parentElement || slider;
        let currentSlide = 0;
        let autoTimer = null;
        let startX = 0;
        let startY = 0;
        let currentX = 0;
        let isDragging = false;
        let isHorizontalSwipe = null;
        let hasMovedSignificantly = false;
        let suppressClick = false;
        const swipeThreshold = 40;

        // Generate Dots
        if (dotsContainer) {
            dotsContainer.innerHTML = "";
            slides.forEach((_, index) => {
                const dot = document.createElement("button");
                dot.type = "button";
                dot.classList.add("dot");
                if (index === 0) dot.classList.add("active");
                dot.setAttribute("aria-label", `Slide ${index + 1}`);
                dot.addEventListener("click", () => {
                    goToSlide(index);
                    restartAutoTimer();
                });
                dotsContainer.appendChild(dot);
            });
        }

        const dots = dotsContainer ? dotsContainer.querySelectorAll(".dot") : [];

        function updateDots() {
            dots.forEach((dot, index) => {
                dot.classList.toggle("active", index === currentSlide);
            });
        }

        function goToSlide(index, withTransition = true) {
            currentSlide = (index + totalSlides) % totalSlides;
            slider.style.transition = withTransition ? "transform 1.15s cubic-bezier(0.16, 1, 0.3, 1)" : "none";
            slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            updateDots();
        }

        function nextSlide() {
            if (document.hidden) return;
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }

        function startAutoTimer() {
            if (totalSlides > 1 && !autoTimer && !document.hidden) {
                autoTimer = setInterval(nextSlide, autoIntervalMs);
            }
        }

        function stopAutoTimer() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        function restartAutoTimer() {
            stopAutoTimer();
            startAutoTimer();
        }

        // Pointer / Touch / Mouse Drag Events
        function getClientX(e) {
            return e.touches && e.touches.length > 0 ? e.touches[0].clientX : e.clientX;
        }

        function getClientY(e) {
            return e.touches && e.touches.length > 0 ? e.touches[0].clientY : e.clientY;
        }

        function handleDragStart(e) {
            if (totalSlides <= 1) return;
            if (e.type === "mousedown" && e.button !== 0) return;

            isDragging = true;
            isHorizontalSwipe = null;
            hasMovedSignificantly = false;
            startX = getClientX(e);
            startY = getClientY(e);
            currentX = startX;

            stopAutoTimer();
            slider.style.transition = "none";
        }

        function handleDragMove(e) {
            if (!isDragging) return;

            const posX = getClientX(e);
            const posY = getClientY(e);
            const diffX = posX - startX;
            const diffY = posY - startY;

            // Determine gesture intent on initial movement
            if (isHorizontalSwipe === null) {
                if (Math.abs(diffX) > 6 || Math.abs(diffY) > 6) {
                    isHorizontalSwipe = Math.abs(diffX) >= Math.abs(diffY);
                }
            }

            if (!isHorizontalSwipe) {
                return; // Allow native vertical page scrolling
            }

            // Cancel vertical scroll while dragging slider
            if (e.cancelable && e.type.startsWith("touch")) {
                e.preventDefault();
            }

            if (Math.abs(diffX) > 8) {
                hasMovedSignificantly = true;
                container.classList.add("is-dragging");
            }

            currentX = posX;
            const containerWidth = container.offsetWidth || 1;
            const baseOffset = -currentSlide * 100;
            let dragPercent = (diffX / containerWidth) * 100;

            // Resistance on bounds
            if ((currentSlide === 0 && diffX > 0) || (currentSlide === totalSlides - 1 && diffX < 0)) {
                dragPercent *= 0.35;
            }

            slider.style.transform = `translateX(${baseOffset + dragPercent}%)`;
        }

        function handleDragEnd() {
            if (!isDragging) return;
            isDragging = false;
            container.classList.remove("is-dragging");

            const diffX = currentX - startX;

            if (isHorizontalSwipe && hasMovedSignificantly) {
                if (diffX < -swipeThreshold) {
                    // Swiped Left -> Next
                    if (currentSlide < totalSlides - 1) {
                        goToSlide(currentSlide + 1);
                    } else {
                        goToSlide(0);
                    }
                } else if (diffX > swipeThreshold) {
                    // Swiped Right -> Previous
                    if (currentSlide > 0) {
                        goToSlide(currentSlide - 1);
                    } else {
                        goToSlide(totalSlides - 1);
                    }
                } else {
                    // Snap back
                    goToSlide(currentSlide);
                }
            } else {
                goToSlide(currentSlide);
            }

            if (hasMovedSignificantly) {
                suppressClick = true;
                setTimeout(() => {
                    suppressClick = false;
                }, 0);
            }
            isHorizontalSwipe = null;
            hasMovedSignificantly = false;
            restartAutoTimer();
        }

        // Prevent ghost clicks on links when dragging
        container.addEventListener("click", (e) => {
            if (hasMovedSignificantly || suppressClick) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);

        // Prevent dragging image elements
        container.querySelectorAll("img").forEach(img => {
            img.addEventListener("dragstart", (e) => e.preventDefault());
        });

        // Touch event listeners
        container.addEventListener("touchstart", handleDragStart, { passive: true });
        container.addEventListener("touchmove", handleDragMove, { passive: false });
        container.addEventListener("touchend", handleDragEnd);
        container.addEventListener("touchcancel", handleDragEnd);

        // Mouse event listeners for desktop hand-drag
        container.addEventListener("mousedown", handleDragStart);
        window.addEventListener("mousemove", handleDragMove);
        window.addEventListener("mouseup", handleDragEnd);

        // Pause on desktop mouse hover, resume on mouse leave
        container.addEventListener("mouseenter", () => {
            if (!isDragging) stopAutoTimer();
        });
        container.addEventListener("mouseleave", () => {
            if (!isDragging) startAutoTimer();
        });

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                stopAutoTimer();
                goToSlide(currentSlide, false);
            } else {
                goToSlide(currentSlide, false);
                restartAutoTimer();
            }
        });

        // Start initial auto slider
        startAutoTimer();
    }

    // Initialize Recent Events Slider (Touch/Swipe + Auto-slide)
    setupSwipeableSlider("eventsSlider", "sliderDots", ".event-slide", 5000);

    // Initialize Latest Shots Slider (Touch/Swipe + Auto-slide)
    setupSwipeableSlider("shotsSlider", "shotsSliderDots", ".shot-slide", 5500);

    // ==============================================================
    // 4. Department Carousel Auto-Scroll & Controls
    // ==============================================================
    const deptGrid = document.getElementById("deptGrid");
    setupSnapAutoCarousel({
        trackEl: deptGrid,
        wrapperEl: document.getElementById("deptWrapper") || (deptGrid ? deptGrid.parentElement : null),
        leftBtnEl: document.getElementById("deptLeftBtn"),
        rightBtnEl: document.getElementById("deptRightBtn"),
        cardSelector: ".dept-card",
        autoStepMs: 3000,
        transitionMs: 420
    });

    // ==============================================================
    // 5. Hero Background Carousel
    // ==============================================================
    const heroSection = document.getElementById("about");
    const heroSlides = document.querySelectorAll(".hero-slide");
    const heroDots = document.querySelectorAll(".hero-dot");
    const heroPrevBtn = document.getElementById("heroPrevBtn");
    const heroNextBtn = document.getElementById("heroNextBtn");
    const heroContent = document.getElementById("heroContent");
    const heroWelcomeEl = document.getElementById("heroWelcomeText");
    const heroTitleEl = document.getElementById("heroTitle");

    if (heroSlides.length > 0) {
        let currentHeroIndex = 0;
        let heroTimer = null;
        let heroCleanupTimer = null;
        let heroResizeTimer = null;
        let isHeroHoverPaused = false;
        let currentHeroTitleText = heroTitleEl ? heroTitleEl.textContent.trim() : "";
        let lastHeroViewportWidth = window.innerWidth;
        const heroSlideDelayMs = 5000;
        const heroPrefersReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        const slideStateClasses = ["active", "is-prep-next", "is-prep-prev", "is-leaving-next", "is-leaving-prev"];

        function splitHeroHeadlineLines(headlineText) {
            if (!heroTitleEl) return;
            const cleanText = String(headlineText || "").trim();
            currentHeroTitleText = cleanText;
            const words = cleanText.split(/\s+/).filter(Boolean);
            heroTitleEl.textContent = "";

            if (words.length === 0) {
                if (heroContent) heroContent.classList.add("is-text-ready");
                return;
            }

            const wordNodes = [];
            words.forEach((word, idx) => {
                const span = document.createElement("span");
                span.textContent = word;
                heroTitleEl.appendChild(span);
                wordNodes.push(span);
                if (idx < words.length - 1) {
                    heroTitleEl.appendChild(document.createTextNode(" "));
                }
            });

            const lines = [];
            let currentLineTop = null;
            let bucket = [];
            wordNodes.forEach((node) => {
                const top = node.getBoundingClientRect().top;
                if (currentLineTop === null || Math.abs(top - currentLineTop) <= 6) {
                    if (currentLineTop === null) currentLineTop = top;
                    bucket.push(node.textContent);
                } else {
                    lines.push(bucket);
                    currentLineTop = top;
                    bucket = [node.textContent];
                }
            });
            if (bucket.length > 0) lines.push(bucket);

            const hasWelcome = heroWelcomeEl && heroWelcomeEl.textContent.trim().length > 0;
            const lineStartOffset = hasWelcome ? 120 : 40;
            const lineStaggerMs = 150;
            heroTitleEl.textContent = "";

            lines.forEach((lineWords, lineIdx) => {
                const mask = document.createElement("span");
                mask.className = "hero-line-mask";
                const inner = document.createElement("span");
                inner.className = "hero-line-inner";
                inner.textContent = lineWords.join(" ");
                inner.style.setProperty("--line-delay", `${lineStartOffset + lineIdx * lineStaggerMs}ms`);
                mask.appendChild(inner);
                heroTitleEl.appendChild(mask);
            });

            const lastLineStart = lineStartOffset + Math.max(0, lines.length - 1) * lineStaggerMs;
            if (heroContent) {
                heroContent.style.setProperty("--subtitle-delay", `${lastLineStart + 150}ms`);
                heroContent.style.setProperty("--cta-delay", `${lastLineStart + 280}ms`);
                heroContent.classList.add("is-text-ready");
            }
        }

        function settleHeroTextImmediately() {
            if (!heroContent) return;
            heroContent.classList.add("is-text-ready", "is-text-revealed");
            const parts = heroContent.querySelectorAll(".hero-welcome-text, .hero-line-inner, .hero-subtitle, .hero-buttons");
            parts.forEach((el) => { el.style.transition = "none"; });
            void heroContent.offsetWidth;
            parts.forEach((el) => { el.style.transition = ""; });
        }

        function triggerInitialHeroTextReveal() {
            if (!heroContent) return;
            if (heroPrefersReducedMotion) {
                splitHeroHeadlineLines(currentHeroTitleText);
                settleHeroTextImmediately();
                return;
            }

            heroContent.classList.remove("is-text-revealed");
            splitHeroHeadlineLines(currentHeroTitleText);
            void heroContent.offsetWidth;
            requestAnimationFrame(() => {
                if (!document.hidden) {
                    heroContent.classList.add("is-text-revealed");
                } else {
                    settleHeroTextImmediately();
                }
            });
        }

        function settleHeroSlides(targetIndex = currentHeroIndex) {
            if (heroCleanupTimer) {
                clearTimeout(heroCleanupTimer);
                heroCleanupTimer = null;
            }
            heroSlides.forEach((slide, i) => {
                slide.style.transition = "none";
                slide.classList.remove(...slideStateClasses);
                if (i === targetIndex) {
                    slide.classList.add("active");
                }
                void slide.offsetWidth;
                slide.style.transition = "";
            });
            settleHeroTextImmediately();
        }

        function showHeroSlide(index, explicitDirection) {
            if (document.hidden) {
                return;
            }
            const total = heroSlides.length;
            let targetIndex = index;
            if (targetIndex >= total) {
                targetIndex = 0;
            } else if (targetIndex < 0) {
                targetIndex = total - 1;
            }

            if (targetIndex === currentHeroIndex) {
                return;
            }

            const prevIndex = currentHeroIndex;
            const prevSlide = heroSlides[prevIndex];
            const nextSlide = heroSlides[targetIndex];
            const direction = explicitDirection || (targetIndex > prevIndex ? "next" : "prev");

            if (heroCleanupTimer) {
                clearTimeout(heroCleanupTimer);
                heroCleanupTimer = null;
            }

            heroSlides.forEach((slide, i) => {
                if (i !== prevIndex && i !== targetIndex) {
                    slide.style.transition = "none";
                    slide.classList.remove(...slideStateClasses);
                    void slide.offsetWidth;
                    slide.style.transition = "";
                }
            });

            if (heroPrefersReducedMotion) {
                settleHeroSlides(targetIndex);
            } else {
                // Stage incoming slide off-screen without transition, then glide both slides together
                nextSlide.classList.remove(...slideStateClasses);
                nextSlide.classList.add(direction === "next" ? "is-prep-next" : "is-prep-prev");
                void nextSlide.offsetWidth;

                prevSlide.classList.remove(...slideStateClasses);
                prevSlide.classList.add(direction === "next" ? "is-leaving-next" : "is-leaving-prev");

                nextSlide.classList.remove("is-prep-next", "is-prep-prev");
                nextSlide.classList.add("active");

                heroCleanupTimer = setTimeout(() => {
                    prevSlide.classList.remove("is-leaving-next", "is-leaving-prev");
                    heroCleanupTimer = null;
                }, 1610);
            }

            currentHeroIndex = targetIndex;

            heroDots.forEach((dot, i) => {
                if (i === currentHeroIndex) {
                    dot.classList.add("active");
                } else {
                    dot.classList.remove("active");
                }
            });
        }

        function nextHeroSlide() {
            showHeroSlide(currentHeroIndex + 1, "next");
        }

        function prevHeroSlide() {
            showHeroSlide(currentHeroIndex - 1, "prev");
        }

        function startHeroAutoplay() {
            stopHeroAutoplay();
            if (heroSlides.length > 1 && !heroPrefersReducedMotion && !document.hidden && !isHeroHoverPaused) {
                heroTimer = setTimeout(() => {
                    heroTimer = null;
                    if (!document.hidden && !isHeroHoverPaused) {
                        nextHeroSlide();
                        startHeroAutoplay();
                    }
                }, heroSlideDelayMs);
            }
        }

        function stopHeroAutoplay() {
            if (heroTimer) {
                clearTimeout(heroTimer);
                heroTimer = null;
            }
        }

        function handleHeroControlHoverPause() {
            isHeroHoverPaused = true;
            stopHeroAutoplay();
        }

        function handleHeroControlHoverResume() {
            isHeroHoverPaused = false;
            startHeroAutoplay();
        }

        if (heroPrevBtn) {
            heroPrevBtn.addEventListener("click", () => {
                prevHeroSlide();
                startHeroAutoplay();
            });
            heroPrevBtn.addEventListener("mouseenter", handleHeroControlHoverPause);
            heroPrevBtn.addEventListener("mouseleave", handleHeroControlHoverResume);
        }

        if (heroNextBtn) {
            heroNextBtn.addEventListener("click", () => {
                nextHeroSlide();
                startHeroAutoplay();
            });
            heroNextBtn.addEventListener("mouseenter", handleHeroControlHoverPause);
            heroNextBtn.addEventListener("mouseleave", handleHeroControlHoverResume);
        }

        heroDots.forEach(dot => {
            dot.addEventListener("click", (e) => {
                const idx = parseInt(e.currentTarget.getAttribute("data-index"), 10);
                if (!isNaN(idx)) {
                    showHeroSlide(idx);
                    startHeroAutoplay();
                }
            });
            dot.addEventListener("mouseenter", handleHeroControlHoverPause);
            dot.addEventListener("mouseleave", handleHeroControlHoverResume);
        });

        if (heroSection) {
            let touchStartX = 0;
            let touchEndX = 0;

            heroSection.addEventListener("touchstart", (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            heroSection.addEventListener("touchend", (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diffX = touchStartX - touchEndX;

                if (Math.abs(diffX) > 40) {
                    if (diffX > 0) {
                        nextHeroSlide();
                    } else {
                        prevHeroSlide();
                    }
                }
                startHeroAutoplay();
            }, { passive: true });
        }

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                stopHeroAutoplay();
                settleHeroSlides(currentHeroIndex);
            } else {
                settleHeroSlides(currentHeroIndex);
                startHeroAutoplay();
            }
        });

        window.addEventListener("pageshow", (e) => {
            if (e.persisted) {
                settleHeroSlides(currentHeroIndex);
                startHeroAutoplay();
            }
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth === lastHeroViewportWidth) return;
            lastHeroViewportWidth = window.innerWidth;
            if (heroResizeTimer) clearTimeout(heroResizeTimer);
            heroResizeTimer = setTimeout(() => {
                splitHeroHeadlineLines(currentHeroTitleText);
                settleHeroTextImmediately();
            }, 140);
        });

        triggerInitialHeroTextReveal();
        startHeroAutoplay();
    }
    // ==============================================================
    // 6. Notice Board Marquee
    // ==============================================================
    const noticeContainer = document.querySelector(".notice-scroll-container");
    const noticeMarquee = document.querySelector(".notice-marquee");
    const noticeLists = document.querySelectorAll(".notice-list");

    if (noticeContainer && noticeMarquee && noticeLists.length > 0) {
        const firstList = noticeLists[0];
        if (firstList.children.length > 4) {
            if (noticeLists.length < 2) {
                const cloneList = firstList.cloneNode(true);
                cloneList.setAttribute("aria-hidden", "true");
                cloneList.querySelectorAll("a").forEach((a) => a.setAttribute("tabindex", "-1"));
                noticeMarquee.appendChild(cloneList);
            }
            noticeMarquee.classList.remove("is-paused", "is-offscreen");
            noticeMarquee.classList.add("is-scrolling");

            let noticeResumeTimer = null;
            noticeContainer.addEventListener("touchstart", () => {
                if (noticeResumeTimer) clearTimeout(noticeResumeTimer);
                noticeMarquee.classList.add("is-paused");
            }, { passive: true });

            const resumeNoticeTouch = () => {
                if (noticeResumeTimer) clearTimeout(noticeResumeTimer);
                noticeResumeTimer = setTimeout(() => {
                    noticeMarquee.classList.remove("is-paused");
                }, 1500);
            };
            noticeContainer.addEventListener("touchend", resumeNoticeTouch, { passive: true });
            noticeContainer.addEventListener("touchcancel", resumeNoticeTouch, { passive: true });

            if ("IntersectionObserver" in window) {
                const noticeObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        noticeMarquee.classList.toggle("is-offscreen", !entry.isIntersecting);
                    });
                }, { threshold: 0.05 });
                noticeObserver.observe(noticeContainer);
            }
        } else {
            noticeMarquee.classList.remove("is-scrolling");
        }
    }

    // ==============================================================
    // 7. Notice Board & Latest Shots Popup Modals
    // ==============================================================
    let activeHomeModal = null;
    let lastModalTrigger = null;

    function openHomeModal(modalEl, triggerEl) {
        if (!modalEl) return;
        if (activeHomeModal && activeHomeModal !== modalEl) {
            closeHomeModal(activeHomeModal, true);
        }
        lastModalTrigger = triggerEl || document.activeElement;
        activeHomeModal = modalEl;
        modalEl.hidden = false;
        document.body.classList.add("home-modal-open");
        requestAnimationFrame(() => {
            modalEl.classList.add("is-open");
        });
    }

    function closeHomeModal(modalEl, skipFocusRestore) {
        if (!modalEl) return;
        modalEl.classList.remove("is-open");
        const finishClose = () => {
            if (!modalEl.classList.contains("is-open")) {
                modalEl.hidden = true;
            }
        };
        setTimeout(finishClose, 220);

        if (activeHomeModal === modalEl) {
            activeHomeModal = null;
            document.body.classList.remove("home-modal-open");
            if (!skipFocusRestore && lastModalTrigger && typeof lastModalTrigger.focus === "function") {
                lastModalTrigger.focus();
            }
            lastModalTrigger = null;
        }
    }

    document.querySelectorAll("[data-modal-close]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const targetId = btn.getAttribute("data-modal-close");
            const modalEl = targetId ? document.getElementById(targetId) : btn.closest(".home-modal-backdrop");
            closeHomeModal(modalEl);
        });
    });

    document.querySelectorAll(".home-modal-backdrop").forEach((backdrop) => {
        backdrop.addEventListener("click", (e) => {
            if (e.target === backdrop) {
                closeHomeModal(backdrop);
            }
        });
    });

    // Notices Popup Modal + Search Filter
    const openNoticesModalBtn = document.getElementById("openNoticesModalBtn");
    const noticesModal = document.getElementById("noticesModal");
    const noticesModalSearch = document.getElementById("noticesModalSearch");
    const noticesModalCount = document.getElementById("noticesModalCount");
    const noticesModalEmpty = document.getElementById("noticesModalEmpty");
    const noticeModalItems = Array.from(document.querySelectorAll(".home-modal-notice-item"));

    function filterNoticesModal(query) {
        const needle = (query || "").trim().toLowerCase();
        let visibleCount = 0;

        noticeModalItems.forEach((item) => {
            const haystack = item.getAttribute("data-search") || "";
            const matched = needle === "" || haystack.indexOf(needle) !== -1;
            item.hidden = !matched;
            if (matched) visibleCount++;
        });

        if (noticesModalCount) {
            const total = noticeModalItems.length;
            noticesModalCount.textContent = needle === ""
                ? total + (total === 1 ? " Notice" : " Notices")
                : visibleCount + " of " + total;
        }
        if (noticesModalEmpty) {
            noticesModalEmpty.hidden = visibleCount > 0;
        }
    }

    if (openNoticesModalBtn && noticesModal) {
        openNoticesModalBtn.addEventListener("click", () => {
            if (noticesModalSearch) {
                noticesModalSearch.value = "";
                filterNoticesModal("");
            }
            openHomeModal(noticesModal, openNoticesModalBtn);
            if (noticesModalSearch) {
                setTimeout(() => noticesModalSearch.focus(), 60);
            }
        });
    }

    if (noticesModalSearch) {
        noticesModalSearch.addEventListener("input", (e) => {
            filterNoticesModal(e.target.value);
        });
    }

    // Campus Gallery Popup Modal (Grid + Single Photo Viewer)
    const openGalleryModalBtn = document.getElementById("openGalleryModalBtn");
    const galleryModal = document.getElementById("galleryModal");
    const galleryModalGrid = document.getElementById("galleryModalGrid");
    const galleryModalViewer = document.getElementById("galleryModalViewer");
    const galleryModalCount = document.getElementById("galleryModalCount");
    const galleryBackBtn = document.getElementById("galleryBackBtn");
    const galleryPrevBtn = document.getElementById("galleryPrevBtn");
    const galleryNextBtn = document.getElementById("galleryNextBtn");
    const galleryViewerImg = document.getElementById("galleryViewerImg");
    const galleryViewerCounter = document.getElementById("galleryViewerCounter");
    const galleryViewerTitle = document.getElementById("galleryViewerTitle");
    const galleryViewerDesc = document.getElementById("galleryViewerDesc");
    const galleryCards = Array.from(document.querySelectorAll(".home-gallery-card"));
    let activeGalleryIndex = 0;

    const galleryModalBody = galleryModal ? galleryModal.querySelector(".home-modal-body") : null;
    const galleryStage = galleryModal ? galleryModal.querySelector(".home-gallery-stage") : null;

    function resetGalleryModalScroll() {
        if (galleryModalBody) galleryModalBody.scrollTop = 0;
    }

    function showGalleryGrid() {
        if (galleryModalGrid) galleryModalGrid.hidden = false;
        if (galleryModalViewer) galleryModalViewer.hidden = true;
        if (galleryBackBtn) galleryBackBtn.hidden = true;
        if (galleryModalCount) galleryModalCount.hidden = false;
        resetGalleryModalScroll();
    }

    function showGalleryPhoto(index) {
        if (galleryCards.length === 0) return;
        activeGalleryIndex = (index + galleryCards.length) % galleryCards.length;
        const card = galleryCards[activeGalleryIndex];
        const imgSrc = card.getAttribute("data-image") || "";
        const title = card.getAttribute("data-title") || "";
        const desc = card.getAttribute("data-description") || "";

        if (galleryViewerImg) {
            galleryViewerImg.src = imgSrc;
            galleryViewerImg.alt = title;
        }
        if (galleryViewerCounter) {
            galleryViewerCounter.textContent = "Photo " + (activeGalleryIndex + 1) + " of " + galleryCards.length;
        }
        if (galleryViewerTitle) {
            galleryViewerTitle.textContent = title;
        }
        if (galleryViewerDesc) {
            galleryViewerDesc.textContent = desc;
            galleryViewerDesc.hidden = desc.trim() === "";
        }

        const hasMultiple = galleryCards.length > 1;
        if (galleryPrevBtn) galleryPrevBtn.hidden = !hasMultiple;
        if (galleryNextBtn) galleryNextBtn.hidden = !hasMultiple;

        if (galleryModalGrid) galleryModalGrid.hidden = true;
        if (galleryModalViewer) galleryModalViewer.hidden = false;
        if (galleryBackBtn) galleryBackBtn.hidden = false;
        if (galleryModalCount) galleryModalCount.hidden = true;
        resetGalleryModalScroll();
    }

    if (galleryStage && galleryCards.length > 1) {
        let stageTouchStartX = 0;
        let stageTouchStartY = 0;
        galleryStage.addEventListener("touchstart", (e) => {
            if (!e.changedTouches || !e.changedTouches.length) return;
            stageTouchStartX = e.changedTouches[0].clientX;
            stageTouchStartY = e.changedTouches[0].clientY;
        }, { passive: true });
        galleryStage.addEventListener("touchend", (e) => {
            if (!e.changedTouches || !e.changedTouches.length) return;
            const dx = e.changedTouches[0].clientX - stageTouchStartX;
            const dy = e.changedTouches[0].clientY - stageTouchStartY;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                if (dx < 0) showGalleryPhoto(activeGalleryIndex + 1);
                else showGalleryPhoto(activeGalleryIndex - 1);
            }
        }, { passive: true });
    }

    if (openGalleryModalBtn && galleryModal) {
        openGalleryModalBtn.addEventListener("click", () => {
            showGalleryGrid();
            openHomeModal(galleryModal, openGalleryModalBtn);
            const closeBtn = galleryModal.querySelector(".home-modal-close");
            if (closeBtn) setTimeout(() => closeBtn.focus(), 60);
        });
    }

    galleryCards.forEach((card, idx) => {
        card.addEventListener("click", () => {
            showGalleryPhoto(idx);
        });
    });

    if (galleryBackBtn) {
        galleryBackBtn.addEventListener("click", showGalleryGrid);
    }
    if (galleryPrevBtn) {
        galleryPrevBtn.addEventListener("click", () => showGalleryPhoto(activeGalleryIndex - 1));
    }
    if (galleryNextBtn) {
        galleryNextBtn.addEventListener("click", () => showGalleryPhoto(activeGalleryIndex + 1));
    }

    // Open gallery modal directly on photo when clicking a Latest Shots slide
    document.querySelectorAll("#shotsSlider .shot-slide").forEach((slide) => {
        const openSlidePhoto = () => {
            if (!galleryModal) return;
            const rawIdx = parseInt(slide.getAttribute("data-shot-index") || "0", 10);
            showGalleryPhoto(isNaN(rawIdx) ? 0 : rawIdx);
            openHomeModal(galleryModal, slide);
            const closeBtn = galleryModal.querySelector(".home-modal-close");
            if (closeBtn) setTimeout(() => closeBtn.focus(), 60);
        };

        slide.addEventListener("click", openSlidePhoto);
        slide.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                openSlidePhoto();
            }
        });
    });

    // Global modal keyboard shortcuts (Escape to close, Arrow keys in Gallery Viewer)
    document.addEventListener("keydown", (e) => {
        if (!activeHomeModal) return;
        if (e.key === "Escape") {
            e.preventDefault();
            closeHomeModal(activeHomeModal);
        } else if (activeHomeModal === galleryModal && galleryModalViewer && !galleryModalViewer.hidden) {
            if (e.key === "ArrowLeft") {
                e.preventDefault();
                showGalleryPhoto(activeGalleryIndex - 1);
            } else if (e.key === "ArrowRight") {
                e.preventDefault();
                showGalleryPhoto(activeGalleryIndex + 1);
            }
        }
    });
});

/**
 * Home page scripts for carousels, sliders, and notice board.
 */
document.addEventListener("DOMContentLoaded", () => {
    // ==============================================================
    // 1. Alumni Carousel Auto-Scroll
    // ==============================================================
    const alumniCarousel = document.getElementById("alumniCarousel");
    const alumniWrapper = document.getElementById("alumniWrapper") || (alumniCarousel ? alumniCarousel.parentElement : null);
    const alumniLeftBtn = document.getElementById("alumniLeftBtn") || document.querySelector(".alumni-wrapper .left-btn");
    const alumniRightBtn = document.getElementById("alumniRightBtn") || document.querySelector(".alumni-wrapper .right-btn");

    if (alumniCarousel) {
        const cards = Array.from(alumniCarousel.children);
        const prefersReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        function getAlumniScrollStep() {
            const firstCard = alumniCarousel.querySelector(".alumni-card");
            if (!firstCard) return 312;
            const styles = window.getComputedStyle(alumniCarousel);
            const gap = parseFloat(styles.columnGap || styles.gap || "24") || 24;
            return Math.round(firstCard.getBoundingClientRect().width + gap);
        }

        function checkAlumniOverflow() {
            const hasOverflow = alumniCarousel.scrollWidth > alumniCarousel.clientWidth + 5;
            if (!hasOverflow) {
                alumniCarousel.classList.add("no-overflow");
                if (alumniWrapper) alumniWrapper.classList.remove("has-overflow");
                if (alumniLeftBtn) alumniLeftBtn.style.display = "none";
                if (alumniRightBtn) alumniRightBtn.style.display = "none";
            } else {
                alumniCarousel.classList.remove("no-overflow");
                if (alumniWrapper) alumniWrapper.classList.add("has-overflow");
                if (alumniLeftBtn) alumniLeftBtn.style.display = "";
                if (alumniRightBtn) alumniRightBtn.style.display = "";
            }
            return hasOverflow;
        }

        checkAlumniOverflow();
        window.addEventListener("resize", checkAlumniOverflow);
        window.addEventListener("load", checkAlumniOverflow);

        let isAlumniPaused = false;
        let scrollDirection = 1; // 1: right, -1: left
        let alumniSpeed = 0.7;

        function autoScrollAlumni() {
            if (!isAlumniPaused && !prefersReducedMotion && checkAlumniOverflow()) {
                alumniCarousel.scrollLeft += alumniSpeed * scrollDirection;
                const maxScroll = alumniCarousel.scrollWidth - alumniCarousel.clientWidth;
                if (alumniCarousel.scrollLeft >= maxScroll - 2) {
                    scrollDirection = -1;
                } else if (alumniCarousel.scrollLeft <= 2) {
                    scrollDirection = 1;
                }
            }
            if (!prefersReducedMotion) {
                requestAnimationFrame(autoScrollAlumni);
            }
        }

        // Auto-scroll when overflow exists and reduced motion is not preferred
        if (cards.length > 3 && !prefersReducedMotion) {
            requestAnimationFrame(autoScrollAlumni);
        }

        // Pause on hover, keyboard focus, and touch
        alumniCarousel.addEventListener("mouseenter", () => {
            isAlumniPaused = true;
        });

        alumniCarousel.addEventListener("mouseleave", () => {
            isAlumniPaused = false;
        });

        alumniCarousel.addEventListener("focusin", () => {
            isAlumniPaused = true;
        });

        alumniCarousel.addEventListener("focusout", () => {
            isAlumniPaused = false;
        });

        alumniCarousel.addEventListener("touchstart", () => {
            isAlumniPaused = true;
        }, { passive: true });

        alumniCarousel.addEventListener("touchend", () => {
            setTimeout(() => {
                isAlumniPaused = false;
            }, 2200);
        }, { passive: true });

        // Carousel controls
        if (alumniLeftBtn && alumniRightBtn) {
            alumniLeftBtn.addEventListener("click", () => {
                isAlumniPaused = true;
                const scrollAmount = getAlumniScrollStep();
                alumniCarousel.scrollBy({ left: -scrollAmount, behavior: prefersReducedMotion ? "auto" : "smooth" });
                setTimeout(() => { isAlumniPaused = false; }, 2500);
            });

            alumniRightBtn.addEventListener("click", () => {
                isAlumniPaused = true;
                const scrollAmount = getAlumniScrollStep();
                alumniCarousel.scrollBy({ left: scrollAmount, behavior: prefersReducedMotion ? "auto" : "smooth" });
                setTimeout(() => { isAlumniPaused = false; }, 2500);
            });
        }
    }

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
                const dot = document.createElement("span");
                dot.classList.add("dot");
                if (index === 0) dot.classList.add("active");
                dot.setAttribute("role", "button");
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
    // 4. Department Carousel Controls
    // ==============================================================
    const deptGrid = document.getElementById("deptGrid");
    const deptWrapper = document.getElementById("deptWrapper") || (deptGrid ? deptGrid.parentElement : null);
    const deptLeftBtn = document.getElementById("deptLeftBtn");
    const deptRightBtn = document.getElementById("deptRightBtn");

    if (deptGrid) {
        const deptReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        function getDeptScrollStep() {
            const card = deptGrid.querySelector(".dept-card");
            if (!card) return 312;
            const styles = window.getComputedStyle(deptGrid);
            const gap = parseFloat(styles.columnGap || styles.gap || "24") || 24;
            return Math.round(card.getBoundingClientRect().width + gap);
        }

        function checkDeptOverflow() {
            const hasOverflow = deptGrid.scrollWidth > deptGrid.clientWidth + 5;
            if (!hasOverflow) {
                deptGrid.classList.add("no-overflow");
                if (deptWrapper) deptWrapper.classList.remove("has-overflow");
                if (deptLeftBtn) deptLeftBtn.style.display = "none";
                if (deptRightBtn) deptRightBtn.style.display = "none";
            } else {
                deptGrid.classList.remove("no-overflow");
                if (deptWrapper) deptWrapper.classList.add("has-overflow");
                if (deptLeftBtn) deptLeftBtn.style.display = "";
                if (deptRightBtn) deptRightBtn.style.display = "";
            }
            return hasOverflow;
        }

        checkDeptOverflow();
        window.addEventListener("resize", checkDeptOverflow);
        window.addEventListener("load", checkDeptOverflow);

        if (deptLeftBtn && deptRightBtn) {
            deptLeftBtn.addEventListener("click", () => {
                const scrollDistance = getDeptScrollStep();
                deptGrid.scrollBy({ left: -scrollDistance, behavior: deptReducedMotion ? "auto" : "smooth" });
            });

            deptRightBtn.addEventListener("click", () => {
                const scrollDistance = getDeptScrollStep();
                deptGrid.scrollBy({ left: scrollDistance, behavior: deptReducedMotion ? "auto" : "smooth" });
            });
        }

        // Mobile active card peek & scale transition
        const updateActiveDeptCard = () => {
            if (window.innerWidth > 768) {
                deptGrid.querySelectorAll(".dept-card").forEach(c => c.classList.remove("is-active"));
                return;
            }
            const gridRect = deptGrid.getBoundingClientRect();
            const gridCenter = gridRect.left + gridRect.width / 2;
            const cards = deptGrid.querySelectorAll(".dept-card");
            let closestCard = null;
            let minDistance = Infinity;

            cards.forEach(card => {
                const cardRect = card.getBoundingClientRect();
                const cardCenter = cardRect.left + cardRect.width / 2;
                const distance = Math.abs(gridCenter - cardCenter);
                if (distance < minDistance) {
                    minDistance = distance;
                    closestCard = card;
                }
            });

            cards.forEach(card => {
                if (card === closestCard) {
                    card.classList.add("is-active");
                } else {
                    card.classList.remove("is-active");
                }
            });
        };

        deptGrid.addEventListener("scroll", updateActiveDeptCard, { passive: true });
        updateActiveDeptCard();
        window.addEventListener("resize", updateActiveDeptCard, { passive: true });
    }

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
            // Clone only if second list doesn't already exist (for seamless 50% loop)
            if (noticeLists.length < 2) {
                const cloneList = firstList.cloneNode(true);
                cloneList.setAttribute("aria-hidden", "true");
                noticeMarquee.appendChild(cloneList);
            }
            noticeMarquee.classList.add("is-scrolling");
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

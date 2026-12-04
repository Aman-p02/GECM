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
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }

        function startAutoTimer() {
            if (totalSlides > 1 && !autoTimer) {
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

            isHorizontalSwipe = null;
            hasMovedSignificantly = false;
            restartAutoTimer();
        }

        // Prevent ghost clicks on links when dragging
        container.addEventListener("click", (e) => {
            if (hasMovedSignificantly) {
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

        // Keep one visible department card in subtle featured hover state on desktop/tablet
        const updateFeaturedDeptCard = () => {
            const cards = Array.from(deptGrid.querySelectorAll(".dept-card"));
            if (!cards.length) return;
            if (window.innerWidth <= 768) {
                cards.forEach(c => c.classList.remove("is-featured"));
                return;
            }
            const gridRect = deptGrid.getBoundingClientRect();
            const visibleCards = cards.filter(card => {
                const rect = card.getBoundingClientRect();
                return rect.right > gridRect.left + 20 && rect.left < gridRect.right - 20;
            });
            const targetCard = visibleCards[1] || visibleCards[0] || cards[0];
            cards.forEach(card => {
                card.classList.toggle("is-featured", card === targetCard);
            });
        };

        // Mobile active card peek & scale transition
        const updateActiveDeptCard = () => {
            updateFeaturedDeptCard();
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

    if (heroSlides.length > 0) {
        let currentHeroIndex = 0;
        let heroTimer = null;

        function showHeroSlide(index) {
            if (index >= heroSlides.length) {
                currentHeroIndex = 0;
            } else if (index < 0) {
                currentHeroIndex = heroSlides.length - 1;
            } else {
                currentHeroIndex = index;
            }

            heroSlides.forEach((slide, i) => {
                if (i === currentHeroIndex) {
                    slide.classList.add("active");
                } else {
                    slide.classList.remove("active");
                }
            });

            heroDots.forEach((dot, i) => {
                if (i === currentHeroIndex) {
                    dot.classList.add("active");
                } else {
                    dot.classList.remove("active");
                }
            });
        }

        function nextHeroSlide() {
            showHeroSlide(currentHeroIndex + 1);
        }

        function prevHeroSlide() {
            showHeroSlide(currentHeroIndex - 1);
        }

        function startHeroAutoplay() {
            stopHeroAutoplay();
            heroTimer = setInterval(nextHeroSlide, 5000);
        }

        function stopHeroAutoplay() {
            if (heroTimer) {
                clearInterval(heroTimer);
                heroTimer = null;
            }
        }

        if (heroPrevBtn) {
            heroPrevBtn.addEventListener("click", () => {
                prevHeroSlide();
                startHeroAutoplay();
            });
            heroPrevBtn.addEventListener("mouseenter", stopHeroAutoplay);
            heroPrevBtn.addEventListener("mouseleave", startHeroAutoplay);
        }

        if (heroNextBtn) {
            heroNextBtn.addEventListener("click", () => {
                nextHeroSlide();
                startHeroAutoplay();
            });
            heroNextBtn.addEventListener("mouseenter", stopHeroAutoplay);
            heroNextBtn.addEventListener("mouseleave", startHeroAutoplay);
        }

        heroDots.forEach(dot => {
            dot.addEventListener("click", (e) => {
                const idx = parseInt(e.currentTarget.getAttribute("data-index"), 10);
                if (!isNaN(idx)) {
                    showHeroSlide(idx);
                    startHeroAutoplay();
                }
            });
            dot.addEventListener("mouseenter", stopHeroAutoplay);
            dot.addEventListener("mouseleave", startHeroAutoplay);
        } );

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
});

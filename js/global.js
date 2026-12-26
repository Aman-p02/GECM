/**
 * Global scripts for site navigation and sticky header.
 */
document.addEventListener("DOMContentLoaded", () => {

    // Mobile Navigation Toggle
    const hdrHamburger = document.getElementById("hamburgerBtn");
    const hdrNavList   = document.getElementById("mainNavLinks");

    function resetMobileSubpanels() {
        document.querySelectorAll(".hdr-nav-item.has-dropdown.is-sub-open").forEach(item => {
            item.classList.remove("is-sub-open");
        });
    }

    function toggleNav(btn, list, openClass) {
        if (!btn || !list) return;
        const isOpen = list.classList.contains(openClass);
        list.classList.toggle(openClass, !isOpen);
        btn.setAttribute("aria-expanded", String(!isOpen));
        btn.classList.toggle("is-active", !isOpen);

        if (isOpen) {
            resetMobileSubpanels();
        } else {
            // Opening menu: auto-expand active section dropdown if present
            const activeSubLink = list.querySelector(".hdr-dd-link.is-active");
            if (activeSubLink) {
                const parent = activeSubLink.closest(".hdr-nav-item.has-dropdown");
                if (parent) parent.classList.add("is-sub-open");
            }
        }
    }

    // Dropdown Toggles: Desktop click-to-toggle & Mobile Accordion
    const dropdownToggles = document.querySelectorAll(".hdr-nav-item.has-dropdown > .hdr-nav-link");
    dropdownToggles.forEach(toggleLink => {
        toggleLink.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();

            const parentItem = this.closest(".hdr-nav-item");
            if (!parentItem) return;

            // Mobile In-Place Accordion (<= 768px)
            if (window.innerWidth <= 768) {
                const isOpen = parentItem.classList.contains("is-sub-open");
                document.querySelectorAll(".hdr-nav-item.has-dropdown.is-sub-open").forEach(item => {
                    if (item !== parentItem) item.classList.remove("is-sub-open");
                });
                parentItem.classList.toggle("is-sub-open", !isOpen);
                return;
            }

            // Desktop Click Toggle (> 768px)
            const isCurrentlyOpen = parentItem.classList.contains("is-desktop-open");

            // Close all other dropdowns cleanly without locking hover states
            document.querySelectorAll(".hdr-nav-item.has-dropdown").forEach(item => {
                if (item !== parentItem) {
                    item.classList.remove("is-desktop-open");
                }
            });

            if (isCurrentlyOpen) {
                parentItem.classList.remove("is-desktop-open");
                this.blur();
            } else {
                parentItem.classList.add("is-desktop-open");
            }
        });
    });

    // Reset desktop open state on mouse leave
    document.querySelectorAll(".hdr-nav-item.has-dropdown").forEach(item => {
        item.addEventListener("mouseleave", function () {
            if (window.innerWidth > 768) {
                this.classList.remove("is-desktop-open");
            }
        });
    });

    // Close desktop dropdowns on sub-link click
    document.querySelectorAll(".hdr-dd-link").forEach(subLink => {
        subLink.addEventListener("click", () => {
            document.querySelectorAll(".hdr-nav-item.has-dropdown").forEach(item => {
                item.classList.remove("is-desktop-open");
            });

            if (window.innerWidth <= 768 && hdrHamburger && hdrNavList) {
                hdrNavList.classList.remove("is-open");
                hdrHamburger.setAttribute("aria-expanded", "false");
                hdrHamburger.classList.remove("is-active");
                resetMobileSubpanels();
            }
        });
    });

    // Single delegated listener for mobile link clicks (avoids memory leaks)
    if (hdrNavList) {
        hdrNavList.addEventListener("click", (e) => {
            const link = e.target.closest("a");
            if (!link) return;
            if (window.innerWidth <= 768 && link.closest(".has-dropdown") && link.classList.contains("hdr-nav-link")) {
                return; // Accordion toggle, keep drawer open
            }
            if (window.innerWidth <= 768 && hdrHamburger && hdrNavList.classList.contains("is-open")) {
                hdrNavList.classList.remove("is-open");
                hdrHamburger.setAttribute("aria-expanded", "false");
                hdrHamburger.classList.remove("is-active");
                resetMobileSubpanels();
            }
        });
    }

    if (hdrHamburger && hdrNavList) {
        hdrHamburger.addEventListener("click", () => {
            toggleNav(hdrHamburger, hdrNavList, "is-open");
        });
    }

    // Dismiss menu on outside click
    document.addEventListener("click", (e) => {
        if (!e.target.closest(".hdr-nav-item.has-dropdown")) {
            document.querySelectorAll(".hdr-nav-item.has-dropdown.is-desktop-open").forEach(item => {
                item.classList.remove("is-desktop-open");
            });
        }

        if (hdrHamburger && hdrNavList && hdrNavList.classList.contains("is-open")) {
            if (!hdrHamburger.contains(e.target) && !hdrNavList.contains(e.target)) {
                hdrNavList.classList.remove("is-open");
                hdrHamburger.setAttribute("aria-expanded", "false");
                hdrHamburger.classList.remove("is-active");
                resetMobileSubpanels();
            }
        }
    });

    // Navigation link active & click state (Main nav + sub-options)
    const allNavLinks = document.querySelectorAll(".hdr-nav-link, .hdr-dd-link");
    const currentPath = window.location.pathname.replace(/\/$/, "");
    const currentHash = window.location.hash;

    // Check for exact match on page load
    allNavLinks.forEach(link => {
        const href = link.getAttribute("href");
        if (!href || href === "#" || href.startsWith("javascript:")) return;

        try {
            const linkUrl = new URL(link.href, window.location.origin);
            const linkPath = linkUrl.pathname.replace(/\/$/, "");

            // 1. If browser URL has a hash (#about), match only that specific hash
            if (currentHash && linkUrl.hash) {
                if (linkUrl.hash === currentHash && (linkPath === currentPath || !linkUrl.pathname)) {
                    link.classList.add("is-active");
                    const parentNavItem = link.closest(".hdr-nav-item.has-dropdown");
                    if (parentNavItem) {
                        const parentNavLink = parentNavItem.querySelector(":scope > .hdr-nav-link");
                        if (parentNavLink) parentNavLink.classList.add("is-active", "active");
                    }
                }
            }
            // 2. If it's a dedicated subpage (e.g. /college-activities.php, /departmental-activities.php, /departments/computer/)
            else if (!linkUrl.hash && linkPath) {
                const isHomePath = (linkPath === "" || linkPath === "/GECM-main" || linkPath.endsWith("/index.php") || linkPath.endsWith("/index.html"));
                if (!isHomePath && (linkPath === currentPath || currentPath.endsWith(linkPath) || linkPath.endsWith(currentPath))) {
                    link.classList.add("is-active");
                    const parentNavItem = link.closest(".hdr-nav-item.has-dropdown");
                    if (parentNavItem) {
                        const parentNavLink = parentNavItem.querySelector(":scope > .hdr-nav-link");
                        if (parentNavLink) parentNavLink.classList.add("is-active", "active");
                    }
                }
            }
        } catch (err) {}
    });

    // Ensure parent main navbar dropdown link stays active if any of its sub-options is active
    document.querySelectorAll(".hdr-nav-item.has-dropdown").forEach(dropdownItem => {
        const activeChild = dropdownItem.querySelector(".hdr-dd-link.is-active, .hdr-dd-link.active");
        if (activeChild) {
            const parentTrigger = dropdownItem.querySelector(":scope > .hdr-nav-link");
            if (parentTrigger) {
                parentTrigger.classList.add("is-active", "active");
            }
        }
    });

    allNavLinks.forEach(link => {
        link.addEventListener("click", function () {
            // Dropdown menu toggle links should not reset active state
            if (this.closest(".has-dropdown") && this.classList.contains("hdr-nav-link")) {
                return;
            }
            allNavLinks.forEach(item => item.classList.remove("is-active", "active"));
            this.classList.add("is-active");
            const parentNavItem = this.closest(".hdr-nav-item.has-dropdown");
            if (parentNavItem) {
                const parentNavLink = parentNavItem.querySelector(":scope > .hdr-nav-link");
                if (parentNavLink) parentNavLink.classList.add("is-active", "active");
            }
        });
    });

    // Sticky Navigation Controller (Smooth CSS sticky, zero layout jumps or jitter)
    const stickyNav = document.getElementById("mainNavbar") || document.querySelector(".hdr-nav") || document.querySelector(".navbar");

    if (stickyNav) {
        let isTicking = false;
        function updateStickyNav() {
            if (window.scrollY > 30) {
                stickyNav.classList.add("is-scrolled", "is-sticky-fixed");
            } else {
                stickyNav.classList.remove("is-scrolled", "is-sticky-fixed");
            }
            isTicking = false;
        }

        window.addEventListener("scroll", () => {
            if (!isTicking) {
                window.requestAnimationFrame(updateStickyNav);
                isTicking = true;
            }
        }, { passive: true });

        updateStickyNav();
    }

    // Global Mobile Department Navigation Integration (Replaces main navbar on mobile <= 768px with Dept Menu + Home)
    function initGlobalDepartmentNav() {
        const deptSubNav = document.getElementById("deptSubNav") || document.querySelector(".dept-subnav-bar");
        if (!deptSubNav) return;

        const mainNavList = document.getElementById("mainNavLinks");
        const hamburgerBtn = document.getElementById("hamburgerBtn");
        if (!mainNavList || !hamburgerBtn) return;

        let defaultNavHtml = null;

        function buildDeptNav() {
            const subnavItems = deptSubNav.querySelectorAll(".dept-subnav-list > li");
            const rootAttr = deptSubNav.getAttribute("data-root");
            const identityHref = document.querySelector(".hdr-identity")?.getAttribute("href");
            const homeHref = (rootAttr !== null && rootAttr !== undefined) ? (rootAttr || "./") : (identityHref || "../../index.php");
            let html = `
                <li class="hdr-nav-item">
                    <a href="${homeHref}" class="hdr-nav-link dept-home-nav-link">
                        Home
                    </a>
                </li>
            `;

            subnavItems.forEach(item => {
                const dropdownToggle = item.querySelector(".dept-dropdown-toggle");
                const dropdownMenu = item.querySelector(".dept-subnav-menu");

                if (dropdownToggle && dropdownMenu) {
                    const toggleText = (dropdownToggle.querySelector("span")?.textContent || dropdownToggle.textContent || "").trim();
                    const menuLinks = dropdownMenu.querySelectorAll(".dept-subnav-menu-link, a");

                    let subLinksHtml = "";
                    menuLinks.forEach(subLink => {
                        const tabId = subLink.getAttribute("data-tab") || "";
                        const rowId = subLink.getAttribute("data-row-id") || "";
                        const text = subLink.textContent.trim();
                        subLinksHtml += `<li><a href="javascript:void(0);" class="hdr-dd-link" data-tab="${tabId}" data-row-id="${rowId}">${text}</a></li>`;
                    });

                    html += `
                        <li class="hdr-nav-item has-dropdown">
                            <a href="javascript:void(0);" class="hdr-nav-link">
                                ${toggleText} <i class="fas fa-chevron-down hdr-arrow"></i>
                            </a>
                            <div class="hdr-dropdown">
                                <ul class="hdr-dd-list">
                                    ${subLinksHtml}
                                </ul>
                            </div>
                        </li>
                    `;
                } else {
                    const linkOrBtn = item.querySelector(".dept-subnav-link");
                    if (!linkOrBtn) return;

                    const isLink = linkOrBtn.tagName === "A";
                    const href = linkOrBtn.getAttribute("href");
                    const dataTab = linkOrBtn.getAttribute("data-tab");
                    const text = (linkOrBtn.querySelector("span")?.textContent || linkOrBtn.textContent || "").trim();

                    if (isLink && href && href !== "#") {
                        const target = linkOrBtn.getAttribute("target") || "_self";
                        html += `
                            <li class="hdr-nav-item">
                                <a href="${href}" target="${target}" rel="noopener noreferrer" class="hdr-nav-link dept-ext-nav-link">
                                    ${text}
                                </a>
                            </li>
                        `;
                    } else if (dataTab) {
                        const isActive = linkOrBtn.classList.contains("active") || linkOrBtn.getAttribute("aria-selected") === "true";
                        html += `
                            <li class="hdr-nav-item">
                                <a href="javascript:void(0);" class="hdr-nav-link ${isActive ? 'active is-active' : ''}" data-tab="${dataTab}">
                                    ${text}
                                </a>
                            </li>
                        `;
                    }
                }
            });

            return html;
        }

        function checkAndApplyMobileNav() {
            if (window.innerWidth <= 768) {
                if (!defaultNavHtml) {
                    defaultNavHtml = mainNavList.innerHTML;
                }
                if (mainNavList.getAttribute("data-mode") !== "department") {
                    mainNavList.innerHTML = buildDeptNav();
                    mainNavList.setAttribute("data-mode", "department");
                    bindDeptMobileEvents();
                }
            } else {
                if (defaultNavHtml && mainNavList.getAttribute("data-mode") === "department") {
                    mainNavList.innerHTML = defaultNavHtml;
                    mainNavList.setAttribute("data-mode", "default");
                }
            }
        }

        function bindDeptMobileEvents() {
            // Tab links inside drawer
            mainNavList.querySelectorAll("[data-tab]").forEach(link => {
                link.addEventListener("click", function (e) {
                    e.preventDefault();
                    const tabId = this.getAttribute("data-tab");
                    const rowId = this.getAttribute("data-row-id");

                    // Close mobile drawer
                    mainNavList.classList.remove("is-open");
                    hamburgerBtn.setAttribute("aria-expanded", "false");
                    hamburgerBtn.classList.remove("is-active");

                    if (tabId) {
                        if (typeof window.activateTab === "function") {
                            window.activateTab(tabId, !rowId);
                        } else {
                            const subBtn = deptSubNav.querySelector(`.dept-subnav-link[data-tab="${tabId}"]`);
                            if (subBtn) subBtn.click();
                        }

                        // Update data-active-tab on .dept-page and body
                        const deptPage = document.querySelector(".dept-page") || document.body;
                        deptPage.setAttribute("data-active-tab", tabId);
                        document.body.setAttribute("data-active-tab", tabId);
                    }

                    // Update active highlight in mobile drawer
                    mainNavList.querySelectorAll(".hdr-nav-link, .hdr-dd-link").forEach(el => {
                        el.classList.remove("active", "is-active");
                    });
                    this.classList.add("active");

                    if (rowId) {
                        setTimeout(() => {
                            const targetEl = document.getElementById(rowId);
                            if (targetEl) {
                                const elY = targetEl.getBoundingClientRect().top + window.pageYOffset - 70;
                                window.scrollTo({ top: Math.max(0, elY), behavior: "smooth" });
                                targetEl.classList.remove("is-row-highlight");
                                void targetEl.offsetWidth;
                                targetEl.classList.add("is-row-highlight");
                            }
                        }, 260);
                    } else if (tabId) {
                        setTimeout(() => {
                            const scrollTarget = document.querySelector(".dept-main-content") || document.getElementById("tab-" + tabId);
                            if (scrollTarget) {
                                const targetY = scrollTarget.getBoundingClientRect().top + window.pageYOffset - 60;
                                window.scrollTo({ top: Math.max(0, targetY), behavior: "smooth" });
                            }
                        }, 100);
                    }
                });
            });

            // Accordion toggle for mobile dropdowns
            mainNavList.querySelectorAll(".hdr-nav-item.has-dropdown > .hdr-nav-link").forEach(toggle => {
                toggle.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const parent = this.closest(".hdr-nav-item.has-dropdown");
                    if (!parent) return;
                    const isOpen = parent.classList.contains("is-sub-open");
                    mainNavList.querySelectorAll(".hdr-nav-item.has-dropdown.is-sub-open").forEach(item => {
                        if (item !== parent) item.classList.remove("is-sub-open");
                    });
                    parent.classList.toggle("is-sub-open", !isOpen);
                });
            });

            // Close drawer when external links or Home link clicked
            mainNavList.querySelectorAll(".dept-ext-nav-link, .dept-home-nav-link").forEach(link => {
                link.addEventListener("click", function () {
                    mainNavList.classList.remove("is-open");
                    hamburgerBtn.setAttribute("aria-expanded", "false");
                    hamburgerBtn.classList.remove("is-active");
                });
            });
        }

        checkAndApplyMobileNav();
        window.addEventListener("resize", checkAndApplyMobileNav, { passive: true });
    }

    initGlobalDepartmentNav();

    // Back to Top Button
    const backToTopBtn = document.getElementById("backToTopBtn");
    if (backToTopBtn) {
        const toggleBackToTop = () => {
            if (window.pageYOffset > 320) {
                backToTopBtn.classList.add("is-visible");
            } else {
                backToTopBtn.classList.remove("is-visible");
            }
        };
        window.addEventListener("scroll", toggleBackToTop, { passive: true });
        toggleBackToTop();

        backToTopBtn.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }

    // Hover-open support for filter dropdowns on desktop mouse devices
    if (window.matchMedia && window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
        document.querySelectorAll(".custom-select-wrap").forEach(wrap => {
            const trigger = wrap.querySelector(".custom-select-trigger");
            const menu = wrap.querySelector(".custom-select-menu");
            if (!trigger || !menu) return;

            let closeTimer = null;

            const openOnHover = () => {
                clearTimeout(closeTimer);
                document.querySelectorAll(".custom-select-wrap.is-open").forEach(other => {
                    if (other !== wrap) {
                        other.classList.remove("is-open");
                        const otherTrigger = other.querySelector(".custom-select-trigger");
                        if (otherTrigger) otherTrigger.setAttribute("aria-expanded", "false");
                    }
                });
                if (!wrap.classList.contains("is-open")) {
                    wrap.classList.add("is-open");
                    wrap.dataset.hoverOpenedAt = String(Date.now());
                    trigger.setAttribute("aria-expanded", "true");
                }
            };

            const scheduleClose = () => {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(() => {
                    delete wrap.dataset.hoverOpenedAt;
                    wrap.classList.remove("is-open");
                    trigger.setAttribute("aria-expanded", "false");
                }, 130);
            };

            wrap.addEventListener("mouseenter", openOnHover);
            wrap.addEventListener("mouseleave", scheduleClose);

            trigger.addEventListener("click", (e) => {
                const openedAt = parseInt(wrap.dataset.hoverOpenedAt || "0", 10);
                if (openedAt && (Date.now() - openedAt) < 400 && wrap.classList.contains("is-open")) {
                    delete wrap.dataset.hoverOpenedAt;
                    e.stopImmediatePropagation();
                }
            }, true);

            menu.addEventListener("click", () => {
                clearTimeout(closeTimer);
                delete wrap.dataset.hoverOpenedAt;
            });
        });
    }

    // Global Slow-Appear Scroll Reveal System (Applies sitewide across all public pages)
    function initGlobalScrollReveal() {
        const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (prefersReduced || !("IntersectionObserver" in window)) return;

        const hasDeptScript = Boolean(document.querySelector('script[src*="department.js"]'));
        const skipClosestSelector = [
            "header.site-header",
            ".hdr-nav",
            ".hdr-dropdown",
            ".dept-subnav-bar",
            ".md-subnav-bar",
            ".fac-subnav-bar",
            ".chapters-nav-bar",
            ".rules-subnav-bar",
            ".modal",
            '[role="dialog"]',
            '[aria-modal="true"]',
            ".act-modal-overlay",
            ".chapters-lightbox",
            ".home-modal-overlay",
            ".back-to-top-btn",
            ".govt-hero",
            ".news-ticker-container",
            ".custom-select-menu"
        ].join(", ");

        const revealSelectors = [
            '[class*="-hero"]:not(.govt-hero) > [class*="container"]',
            '[class*="-hero-banner"] > [class*="container"]',
            '[class*="-hero-inner"]',
            '[class*="-about-hero"] > [class*="grid"]',
            ".events-hub-header",
            ".notice-board",
            ".recent-events-card",
            ".latest-shots-card",
            ".dept-header",
            ".dept-wrapper",
            ".alumni-header",
            ".alumni-wrapper",
            '[class*="-section-header"]',
            ".section-header",
            ".dept-story-body",
            ".dept-stats-strip",
            ".about-metrics-strip",
            ".pr-metrics-grid > *",
            ".hostel-stats-grid > *",
            ".rti-lead-box",
            ".hostel-panel",
            ".dept-table-wrap",
            ".coh-table-wrap",
            ".theme-table-wrap",
            '[class*="-table-wrap"]',
            '[class*="-card"]',
            ".about-affil-item",
            ".vm-mission-item",
            ".rti-objective-item",
            ".contact-item",
            ".dev-info-item",
            ".pr-pub-item",
            ".pr-qual-row",
            ".dept-mission-item",
            ".dept-obj-list > li",
            ".footer .footer-col",
            ".footer-bottom"
        ].join(", ");

        function cleanupReveal(el) {
            if (!el.classList.contains("gecm-reveal")) return;
            el.classList.remove("gecm-reveal", "is-revealed");
            el.dataset.gecmDone = "1";
        }

        function markRevealed(el, delay) {
            setTimeout(() => {
                if (!el.classList.contains("gecm-reveal")) return;
                el.classList.add("is-revealed");
                let cleaned = false;
                const onEnd = (ev) => {
                    if (ev.target === el && ev.propertyName === "opacity") {
                        cleaned = true;
                        el.removeEventListener("transitionend", onEnd);
                        cleanupReveal(el);
                    }
                };
                el.addEventListener("transitionend", onEnd);
                setTimeout(() => {
                    if (!cleaned) {
                        el.removeEventListener("transitionend", onEnd);
                        cleanupReveal(el);
                    }
                }, 1150);
            }, delay);
        }

        const observer = new IntersectionObserver((entries, obs) => {
            let batchIdx = 0;
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const target = entry.target;
                const delay = Math.min(batchIdx * 60, 300);
                batchIdx += 1;
                markRevealed(target, delay);
                obs.unobserve(target);
            });
        }, {
            root: null,
            rootMargin: "0px 0px -24px 0px",
            threshold: 0.02
        });

        function shouldSkip(el) {
            if (!el || el.dataset.gecmDone === "1" || el.classList.contains("gecm-reveal")) return true;
            if (el.classList.contains("act-reveal") || el.classList.contains("sch-reveal") || el.classList.contains("student-reveal")) return true;
            if (el.closest(".act-reveal, .sch-reveal, .student-reveal")) return true;
            if (hasDeptScript && el.classList.contains("dept-reveal")) return true;
            if (el.closest(skipClosestSelector)) return true;
            if (el.closest(".dept-tab-pane:not(.active), .fac-tab-pane:not(.is-active)")) return true;
            const style = window.getComputedStyle(el);
            if (style.display === "none" || style.visibility === "hidden" || style.opacity === "0") return true;
            const rect = el.getBoundingClientRect();
            if (rect.width === 0 && rect.height === 0) return true;
            return false;
        }

        function scanRevealTargets(root = document) {
            if (!root || !root.querySelectorAll) return;
            const candidates = Array.from(root.querySelectorAll(revealSelectors));
            const vh = window.innerHeight || document.documentElement.clientHeight;
            let initialIdx = 0;

            candidates.forEach(el => {
                if (shouldSkip(el)) return;
                const rect = el.getBoundingClientRect();
                el.classList.add("gecm-reveal");

                if (rect.top < vh - 16 && rect.bottom > 0) {
                    const delay = Math.min(40 + initialIdx * 55, 340);
                    initialIdx += 1;
                    requestAnimationFrame(() => markRevealed(el, delay));
                } else {
                    observer.observe(el);
                }
            });
        }

        scanRevealTargets(document);

        // Re-scan when tab panes switch across department/facilities/rules/chapters/disclosure/principal pages
        document.addEventListener("click", (e) => {
            const tabTrigger = e.target.closest("[data-tab], [data-tab-target], .dept-subnav-link, .rules-nav-link, .chapters-nav-link, .fac-subnav-link, .md-subnav-link, .pr-tab-btn");
            if (!tabTrigger) return;
            setTimeout(() => {
                requestAnimationFrame(() => scanRevealTargets(document));
            }, 60);
        });

        window.addEventListener("hashchange", () => {
            setTimeout(() => {
                requestAnimationFrame(() => scanRevealTargets(document));
            }, 80);
        });
    }

    initGlobalScrollReveal();
});

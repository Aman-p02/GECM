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
    const normalizeNavPath = (path) => {
        const cleaned = String(path || "")
            .replace(/\/index(?:\.(?:php|html))?$/i, "")
            .replace(/\.php$/i, "")
            .replace(/\/+$/, "");
        return cleaned === "/GECM-main" ? "" : cleaned;
    };
    const currentPath = normalizeNavPath(window.location.pathname);
    const currentHash = window.location.hash;

    const activateNavLink = (link) => {
        link.classList.add("is-active");
        const parentNavItem = link.closest(".hdr-nav-item.has-dropdown");
        if (parentNavItem) {
            const parentNavLink = parentNavItem.querySelector(":scope > .hdr-nav-link");
            if (parentNavLink) parentNavLink.classList.add("is-active", "active");
        }
    };

    // Check for exact same-origin match on page load
    allNavLinks.forEach(link => {
        const href = link.getAttribute("href");
        if (!href || href === "#" || href.startsWith("javascript:")) return;

        try {
            const linkUrl = new URL(link.href, window.location.origin);
            if (linkUrl.origin !== window.location.origin) return;

            const linkPath = normalizeNavPath(linkUrl.pathname);

            // 1. If link specifies a hash (#departments), match only on the same path and exact hash
            if (linkUrl.hash) {
                if (currentHash && linkUrl.hash === currentHash && linkPath === currentPath) {
                    activateNavLink(link);
                }
            }
            // 2. Match dedicated same-origin pages by exact normalized path (prevents "".endsWith("") bug on root "/")
            else if (linkPath === currentPath) {
                activateNavLink(link);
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

    function closeMobileNavDrawer(mainNavList, hamburgerBtn) {
        if (!mainNavList || !hamburgerBtn) return;
        mainNavList.classList.remove("is-open");
        hamburgerBtn.setAttribute("aria-expanded", "false");
        hamburgerBtn.classList.remove("is-active");
    }

    function bindMobileAccordionToggles(mainNavList) {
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

                    closeMobileNavDrawer(mainNavList, hamburgerBtn);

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

            bindMobileAccordionToggles(mainNavList);

            // Close drawer when external links or Home link clicked
            mainNavList.querySelectorAll(".dept-ext-nav-link, .dept-home-nav-link").forEach(link => {
                link.addEventListener("click", function () {
                    closeMobileNavDrawer(mainNavList, hamburgerBtn);
                });
            });
        }

        checkAndApplyMobileNav();
        window.addEventListener("resize", checkAndApplyMobileNav, { passive: true });
    }

    initGlobalDepartmentNav();

    // Global Mobile Student Section Navigation Integration (Moves .student-subnav-bar into hamburger drawer <= 768px)
    function initGlobalStudentNav() {
        const studentSubNav = document.getElementById("studentSubNav") || document.querySelector(".student-subnav-bar");
        if (!studentSubNav) return;

        const mainNavList = document.getElementById("mainNavLinks");
        const hamburgerBtn = document.getElementById("hamburgerBtn");
        if (!mainNavList || !hamburgerBtn) return;

        let defaultNavHtml = null;

        function buildStudentNav() {
            const subnavItems = studentSubNav.querySelectorAll(".student-subnav-list > li");
            const identityHref = document.querySelector(".hdr-identity")?.getAttribute("href");
            const homeHref = identityHref || "../";
            let html = `
                <li class="hdr-nav-item">
                    <a href="${homeHref}" class="hdr-nav-link student-home-nav-link">
                        Home
                    </a>
                </li>
            `;

            subnavItems.forEach(item => {
                const moreBtn = item.querySelector("#moreDropdownBtn, .student-more-btn");
                const moreMenu = item.querySelector("#moreDropdownMenu, .student-more-dropdown");

                if (moreBtn && moreMenu) {
                    const dropdownItems = moreMenu.querySelectorAll(".student-dropdown-link");
                    let subLinksHtml = "";

                    dropdownItems.forEach(subItem => {
                        const text = subItem.textContent.trim();
                        if (subItem.tagName === "A") {
                            const href = subItem.getAttribute("href") || "#";
                            const target = subItem.getAttribute("target") || "_blank";
                            subLinksHtml += `<li><a href="${href}" target="${target}" rel="noopener noreferrer" class="hdr-dd-link student-ext-nav-link">${text}</a></li>`;
                        } else {
                            const tabKey = subItem.getAttribute("data-tab") || "";
                            const isActive = subItem.classList.contains("active");
                            subLinksHtml += `<li><a href="javascript:void(0);" class="hdr-dd-link ${isActive ? 'is-active' : ''}" data-student-tab="${tabKey}" data-student-more="1">${text}</a></li>`;
                        }
                    });

                    html += `
                        <li class="hdr-nav-item has-dropdown">
                            <a href="javascript:void(0);" class="hdr-nav-link">
                                More <i class="fas fa-chevron-down hdr-arrow"></i>
                            </a>
                            <div class="hdr-dropdown">
                                <ul class="hdr-dd-list">
                                    ${subLinksHtml}
                                </ul>
                            </div>
                        </li>
                    `;
                } else {
                    const btn = item.querySelector(".student-subnav-link");
                    if (!btn) return;
                    const tabKey = btn.getAttribute("data-tab");
                    const text = btn.textContent.trim();
                    if (!tabKey) return;
                    const isActive = btn.classList.contains("active") || btn.getAttribute("aria-selected") === "true";
                    html += `
                        <li class="hdr-nav-item">
                            <a href="javascript:void(0);" class="hdr-nav-link ${isActive ? 'active is-active' : ''}" data-student-tab="${tabKey}">
                                ${text}
                            </a>
                        </li>
                    `;
                }
            });

            return html;
        }

        function syncStudentMobileActive() {
            if (mainNavList.getAttribute("data-mode") !== "student") return;
            const activeSub = studentSubNav.querySelector(".student-dropdown-link.active[data-tab], .student-subnav-link.active[data-tab]");
            const activeKey = activeSub ? activeSub.getAttribute("data-tab") : "";
            mainNavList.querySelectorAll("[data-student-tab]").forEach(el => {
                const match = activeKey !== "" && el.getAttribute("data-student-tab") === activeKey;
                el.classList.toggle("is-active", match);
                if (el.classList.contains("hdr-nav-link")) {
                    el.classList.toggle("active", match);
                }
            });
            const hasMoreActive = Boolean(mainNavList.querySelector(".hdr-dd-link.is-active[data-student-tab]"));
            const moreParent = mainNavList.querySelector(".hdr-nav-item.has-dropdown");
            if (moreParent) {
                moreParent.classList.toggle("is-sub-open", hasMoreActive);
                const parentLink = moreParent.querySelector(":scope > .hdr-nav-link");
                if (parentLink) parentLink.classList.toggle("is-active", hasMoreActive);
            }
        }

        function checkAndApplyStudentMobileNav() {
            if (window.innerWidth <= 768) {
                if (!defaultNavHtml) {
                    defaultNavHtml = mainNavList.innerHTML;
                }
                if (mainNavList.getAttribute("data-mode") !== "student") {
                    mainNavList.innerHTML = buildStudentNav();
                    mainNavList.setAttribute("data-mode", "student");
                    bindStudentMobileEvents();
                }
                syncStudentMobileActive();
            } else {
                if (defaultNavHtml && mainNavList.getAttribute("data-mode") === "student") {
                    mainNavList.innerHTML = defaultNavHtml;
                    mainNavList.setAttribute("data-mode", "default");
                }
            }
        }

        function bindStudentMobileEvents() {
            mainNavList.querySelectorAll("[data-student-tab]").forEach(link => {
                link.addEventListener("click", function (e) {
                    e.preventDefault();
                    const tabKey = this.getAttribute("data-student-tab");
                    if (!tabKey) return;

                    closeMobileNavDrawer(mainNavList, hamburgerBtn);

                    const targetBtn = studentSubNav.querySelector(`.student-subnav-link[data-tab="${tabKey}"], .student-dropdown-link[data-tab="${tabKey}"]`);
                    if (targetBtn) {
                        targetBtn.click();
                    }
                    syncStudentMobileActive();

                    setTimeout(() => {
                        const scrollTarget = document.querySelector(".student-main-content") || document.getElementById("tab-" + tabKey);
                        if (scrollTarget) {
                            const targetY = scrollTarget.getBoundingClientRect().top + window.pageYOffset - 16;
                            window.scrollTo({ top: Math.max(0, targetY), behavior: "smooth" });
                        }
                    }, 80);
                });
            });

            bindMobileAccordionToggles(mainNavList);

            mainNavList.querySelectorAll(".student-ext-nav-link, .student-home-nav-link").forEach(link => {
                link.addEventListener("click", function () {
                    closeMobileNavDrawer(mainNavList, hamburgerBtn);
                });
            });
        }

        checkAndApplyStudentMobileNav();
        hamburgerBtn.addEventListener("click", syncStudentMobileActive);
        window.addEventListener("hashchange", syncStudentMobileActive);
        window.addEventListener("resize", checkAndApplyStudentMobileNav, { passive: true });
    }

    initGlobalStudentNav();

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

    const isMouseHoverDevice = window.matchMedia && window.matchMedia("(hover: hover) and (pointer: fine)").matches;

    function attachDropdownHover(wrap, trigger, menu, groupSelector, onBeforeOpen, canOpen) {
        if (!isMouseHoverDevice || !wrap || !trigger || !menu) return;
        let closeTimer = null;

        const openOnHover = () => {
            if (typeof canOpen === "function" && !canOpen()) return;
            clearTimeout(closeTimer);
            document.querySelectorAll(groupSelector + ".is-open").forEach(other => {
                if (other !== wrap) {
                    other.classList.remove("is-open");
                    const otherTrigger = other.querySelector("button[aria-expanded]");
                    if (otherTrigger) otherTrigger.setAttribute("aria-expanded", "false");
                }
            });
            if (!wrap.classList.contains("is-open")) {
                wrap.classList.add("is-open");
                wrap.dataset.hoverOpenedAt = String(Date.now());
                trigger.setAttribute("aria-expanded", "true");
                if (typeof onBeforeOpen === "function") onBeforeOpen();
            }
        };

        const scheduleClose = () => {
            clearTimeout(closeTimer);
            closeTimer = setTimeout(() => {
                delete wrap.dataset.hoverOpenedAt;
                wrap.classList.remove("is-open");
                trigger.setAttribute("aria-expanded", "false");
            }, 140);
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
    }

    // Hover-open support for Activities/Achievements filter dropdowns on desktop mouse devices
    document.querySelectorAll(".custom-select-wrap").forEach(wrap => {
        attachDropdownHover(
            wrap,
            wrap.querySelector(".custom-select-trigger"),
            wrap.querySelector(".custom-select-menu"),
            ".custom-select-wrap"
        );
    });

    // Global Slow-Appear Scroll Reveal System (Applies sitewide across all public pages)
    function initGlobalScrollReveal() {
        const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (prefersReduced || !("IntersectionObserver" in window)) return;

        const localRevealSelector = ".act-reveal, .dept-reveal, .fac-reveal, .sch-reveal, .student-reveal";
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
            ".custom-select-menu",
            ".gecm-select-menu"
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
            '[class*="-card"]:not(.nl-card):not(.br-card)',
            ".nl-row",
            ".br-row",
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
            el.classList.remove("gecm-reveal");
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
                }, 460);
            }, delay);
        }

        const observer = new IntersectionObserver((entries, obs) => {
            let batchIdx = 0;
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const target = entry.target;
                const delay = Math.min(batchIdx * 28, 140);
                batchIdx += 1;
                markRevealed(target, delay);
                obs.unobserve(target);
            });
        }, {
            root: null,
            rootMargin: "0px 0px -12px 0px",
            threshold: 0.01
        });

        function shouldSkip(el) {
            if (!el || el.dataset.gecmDone === "1" || el.classList.contains("gecm-reveal")) return true;
            if (el.matches(localRevealSelector) || el.closest(localRevealSelector)) return true;
            if (el.closest(skipClosestSelector)) return true;
            if (el.closest(".dept-tab-pane:not(.active), .fac-tab-pane:not(.is-active), .lib-subpane:not(.active)")) return true;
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

                if (rect.top < vh - 12 && rect.bottom > 0) {
                    const delay = Math.min(20 + initialIdx * 28, 160);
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

    function initGlobalThemedDropdowns() {
        const selects = Array.from(document.querySelectorAll("select:not([data-gecm-native]):not([multiple])"));
        if (!selects.length) return;

        function closeAllThemed(exceptWrap) {
            document.querySelectorAll(".gecm-select-wrap.is-open").forEach(w => {
                if (w !== exceptWrap) {
                    w.classList.remove("is-open");
                    const t = w.querySelector(".gecm-select-trigger");
                    if (t) t.setAttribute("aria-expanded", "false");
                }
            });
        }

        selects.forEach(select => {
            if (select.dataset.gecmEnhanced === "1") return;
            if (select.closest(".modal, .swal2-container")) return;
            select.dataset.gecmEnhanced = "1";

            const parent = select.parentElement;
            const isFullWidth = select.classList.contains("grv-select") ||
                select.classList.contains("hostel-select") ||
                select.style.width === "100%";

            const wrap = document.createElement("div");
            wrap.className = "gecm-select-wrap";
            if (isFullWidth) wrap.classList.add("gecm-select-block");

            if (parent) {
                if (parent.querySelector(".enr-select-icon")) {
                    wrap.classList.add("has-leading-icon");
                }
                const oldChev = parent.querySelector(".enr-select-chevron, .dept-board-arrow, .dept-pub-arrow");
                if (oldChev) oldChev.style.display = "none";
                parent.insertBefore(wrap, select);
            }
            wrap.appendChild(select);
            select.classList.add("gecm-select-native");

            const trigger = document.createElement("button");
            trigger.type = "button";
            trigger.className = "gecm-select-trigger";
            trigger.setAttribute("aria-haspopup", "listbox");
            trigger.setAttribute("aria-expanded", "false");
            const ariaLabel = select.getAttribute("aria-label") || "";
            if (ariaLabel) trigger.setAttribute("aria-label", ariaLabel);

            const valueSpan = document.createElement("span");
            valueSpan.className = "gecm-select-value";
            const arrowIcon = document.createElement("i");
            arrowIcon.className = "fas fa-chevron-down gecm-select-arrow";
            arrowIcon.setAttribute("aria-hidden", "true");
            trigger.appendChild(valueSpan);
            trigger.appendChild(arrowIcon);

            const menu = document.createElement("div");
            menu.className = "gecm-select-menu";
            menu.setAttribute("role", "listbox");
            if (ariaLabel) menu.setAttribute("aria-label", ariaLabel);

            wrap.appendChild(trigger);
            wrap.appendChild(menu);

            let optionButtons = [];

            function syncSelection() {
                const selectedOpt = select.options[select.selectedIndex] || select.options[0];
                valueSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : "";
                trigger.classList.toggle("is-placeholder", !selectedOpt || selectedOpt.value === "");
                trigger.classList.remove("is-invalid");
                optionButtons.forEach((btn, idx) => {
                    const isSel = idx === select.selectedIndex;
                    btn.classList.toggle("is-selected", isSel);
                    btn.setAttribute("aria-selected", isSel ? "true" : "false");
                });
            }

            function rebuildOptions() {
                menu.innerHTML = "";
                optionButtons = [];
                Array.from(select.options).forEach((opt, idx) => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "gecm-select-option";
                    btn.setAttribute("role", "option");
                    btn.dataset.index = String(idx);
                    btn.textContent = opt.textContent.trim();
                    if (opt.disabled) btn.disabled = true;

                    btn.addEventListener("click", (e) => {
                        e.stopPropagation();
                        if (opt.disabled) return;
                        const changed = select.selectedIndex !== idx;
                        select.selectedIndex = idx;
                        syncSelection();
                        wrap.classList.remove("is-open");
                        trigger.setAttribute("aria-expanded", "false");
                        trigger.focus();
                        if (changed) {
                            select.dispatchEvent(new Event("change", { bubbles: true }));
                        }
                    });

                    menu.appendChild(btn);
                    optionButtons.push(btn);
                });
                syncSelection();
            }

            function positionMenu() {
                menu.classList.remove("align-right", "open-up");
                const rect = menu.getBoundingClientRect();
                const trigRect = trigger.getBoundingClientRect();
                const vw = document.documentElement.clientWidth || window.innerWidth;
                const vh = window.innerHeight || document.documentElement.clientHeight;
                if (rect.right > vw - 12 && trigRect.right - rect.width >= 12) {
                    menu.classList.add("align-right");
                }
                if (rect.bottom > vh - 12 && trigRect.top > 240) {
                    menu.classList.add("open-up");
                }
            }

            function openMenuExtras() {
                positionMenu();
                const activeBtn = optionButtons[select.selectedIndex];
                if (activeBtn) {
                    menu.scrollTop = Math.max(0, activeBtn.offsetTop - (menu.clientHeight / 2) + (activeBtn.offsetHeight / 2));
                }
            }

            attachDropdownHover(
                wrap,
                trigger,
                menu,
                ".gecm-select-wrap",
                openMenuExtras,
                () => !select.disabled
            );

            trigger.addEventListener("click", (e) => {
                e.stopPropagation();
                if (select.disabled) return;
                const willOpen = !wrap.classList.contains("is-open");
                closeAllThemed(willOpen ? wrap : null);
                wrap.classList.toggle("is-open", willOpen);
                trigger.setAttribute("aria-expanded", willOpen ? "true" : "false");
                if (willOpen) {
                    openMenuExtras();
                }
            });

            trigger.addEventListener("keydown", (e) => {
                if (e.key === "Escape") {
                    wrap.classList.remove("is-open");
                    trigger.setAttribute("aria-expanded", "false");
                } else if (e.key === "ArrowDown" || e.key === "ArrowUp") {
                    e.preventDefault();
                    if (!wrap.classList.contains("is-open")) {
                        closeAllThemed(wrap);
                        wrap.classList.add("is-open");
                        trigger.setAttribute("aria-expanded", "true");
                        positionMenu();
                    }
                    const dir = e.key === "ArrowDown" ? 1 : -1;
                    let next = select.selectedIndex + dir;
                    while (next >= 0 && next < optionButtons.length && optionButtons[next].disabled) {
                        next += dir;
                    }
                    if (next >= 0 && next < optionButtons.length) {
                        select.selectedIndex = next;
                        syncSelection();
                        select.dispatchEvent(new Event("change", { bubbles: true }));
                    }
                }
            });

            select.addEventListener("change", syncSelection);
            select.addEventListener("invalid", () => {
                trigger.classList.add("is-invalid");
            });

            if (select.form) {
                select.form.addEventListener("reset", () => {
                    setTimeout(syncSelection, 0);
                });
            }

            if (select.id) {
                document.querySelectorAll(`label[for="${select.id}"]`).forEach(lbl => {
                    lbl.addEventListener("click", (ev) => {
                        ev.preventDefault();
                        trigger.focus();
                        trigger.click();
                    });
                });
            }

            if ("MutationObserver" in window) {
                const mo = new MutationObserver(rebuildOptions);
                mo.observe(select, { childList: true });
            }

            rebuildOptions();
        });

        document.addEventListener("click", (e) => {
            if (!e.target.closest(".gecm-select-wrap")) {
                closeAllThemed(null);
            }
        });
    }

    initGlobalThemedDropdowns();
    initGlobalScrollReveal();
});


// Click-to-load footer campus map iframe (avoids eager 3rd-party cookies & overhead)
(function initFooterMapFacade() {
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".map-load-btn");
        if (!btn) return;
        const container = btn.closest(".map-facade");
        if (!container) return;
        const src = container.getAttribute("data-map-src");
        if (!src) return;
        const title = container.getAttribute("data-map-title") || "Interactive Campus Map";
        const iframe = document.createElement("iframe");
        iframe.src = src;
        iframe.width = "100%";
        iframe.height = "132";
        iframe.style.border = "0";
        iframe.style.display = "block";
        iframe.allowFullscreen = true;
        iframe.loading = "eager";
        iframe.referrerPolicy = "no-referrer-when-downgrade";
        iframe.title = title;
        container.classList.remove("map-facade");
        container.innerHTML = "";
        container.appendChild(iframe);
    });
})();

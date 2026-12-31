# Current Project Status

**Date**: 2026-11-13
**Current Phase**: Phase 5 - Core Institutional CMS & Administration Modules

## Recent Work Completed:

1. **Administration Dropdown & Navigation**:
   - In `admin/includes/header.php`, created the `Administration` accordion submenu right below `About` and above `Main Page` with options:
     - Principal Profile (`principal-profile.php`)
     - Council of Heads (`council-of-heads.php`)
     - Hostel & Mess (`hostel-mess.php`)
     - Committees (`administration-committees.php`)
   - In `includes/header.php`, connected public dropdown links to the new dedicated institutional pages.

2. **Principal Profile Module**:
   - Database tables: `principal_profile`, `principal_qualifications`, `principal_tab_items`.
   - Admin management in `admin/principal-profile.php` with basic details, photo upload, qualifications table, and tab items.
   - Public frontend in `principal.php` and `css/principal.css` with responsive layout and interactive tabs (Qualifications, Publications, Books, Editorial, Talks, Workshops, Experience, Extra).

3. **Council of Heads Module**:
   - Database tables: `council_of_heads`, `iqac_members`, `head_of_departments`, `important_cells`, `important_contacts`.
   - Admin management in `admin/council-of-heads.php` with tabbed CRUD for all 5 institutional tables with search filters and reordering.
   - Public frontend in `council-of-heads.php` and `css/council-of-heads.css` matching institutional table design with quick jump tabs.

4. **Campus Committees Module**:
   - Database tables: `campus_committees`, `committee_members`.
   - Admin management in `admin/administration-committees.php` allowing committee creation, text/objectives editing, and member management.
   - Public frontend in `committees.php` and `css/committees.css` with two-column layout (left sidebar for Campus Committees & Mandatory Disclosures, right side for committee content and members table).

5. **Hostel/Mess Module**:
   - Admin management in `admin/hostel-mess.php`.
   - Public frontend in `hostel-mess.php`.
   - *(Note: Standalone Account Section dynamic table and page removed as personnel are covered under Council of Heads / Administrative Offices; navbar link preserved as placeholder).*

6. **Single Page Title Enforcement**:
   - Adhered strictly to single topbar title across all admin pages (no duplicate `<h2>` titles).
   - Zero em-dash compliance checked and verified.

---

## Update: 18-Nov-2026 - Modular Section Folder Restructuring & Duplicate Stub Cleanup

### Completed:
1. **Section Restructuring**:
   - Restructured all pages into dedicated modular folders:
     - `about/`: 11 pages + index overview router (`about-gecm.php`, `overview.php`, `vision-mission.php`, `principal-message.php`, `facilities.php`, `idp.php`, `e-newsletters.php`, `brochure.php`, `mandatory-disclosure.php`, `rankings.php`, `mou.php`).
     - `administration/`: 4 pages + index overview router (`principal.php`, `council-of-heads.php`, `hostel-mess.php`, `committees.php`).
     - `academics/`: 2 pages + index overview router (`courses.php`, `admission.php`).
     - `student-corner/`: 3 pages + index overview router (`student-section.php`, `student-rules.php`, `enrollment-details.php`).
2. **Server-Level 301 Redirects (.htaccess)**:
   - Configured robust environment-agnostic Apache mod_rewrite rules in `.htaccess`.
   - Automatically 301 redirects legacy URLs (e.g. `/overview`, `/principal`, `/courses`, `/student-section`, with or without `.php`) to clean subfolder paths (`/about/overview`, `/administration/principal`, etc.) on both localhost and production.
3. **Navigation & SEO Sync**:
   - Updated `includes/header.php`, `includes/footer.php`, and `sitemap.xml` with clean URLs.
4. **Duplicate Stub Elimination**:
   - Removed all 21 legacy stub files from root directory.
   - Clean root retained with only active root-level files: `index.php`, `contact.php`, `college-activities.php`, `departmental-activities.php`, `faculty-activities.php`, `developers.php`, `disclosure-pdf.php`.
5. **Activities Section Migration (`activities/`)**:
   - Created dedicated `activities/` directory.
   - Migrated `college-activities.php`, `departmental-activities.php`, and `faculty-activities.php` into `activities/` with modular `$root_path = "../"`, updated includes, and robust image fallbacks.
   - Created `activities/index.php` entrypoint router serving `college-activities.php`.
   - Updated `includes/header.php`, `admin/faculty-activities.php`, and `sitemap.xml`.
   - Added environment-agnostic Apache mod_rewrite 301 legacy redirects for `/college-activities`, `/departmental-activities`, and `/faculty-activities` to `/activities/*`.
   - Clean root retained with only: `index.php`, `contact.php`, `developers.php`, `disclosure-pdf.php`.

6. **Admin Student Enrollment Department Hub & Clean Data Architecture**:
   - Re-architected `admin/student-enrollment.php` into a minimalist two-tier workflow:
     - **Main Hub (Landing View)**: Simple, clean grid showing only Department Name and degree level (`B.E.` or `M.E.`).
     - **Department Detail View**: Clean table showing only Academic Year, Degree (`B.E.`/`M.E.`), PDF Document, Status (Visible/Hidden 1-click toggle), and Edit/Delete actions.
   - **Zero Dummy Data Enforcement**: Removed all auto-seeding logic, purged placeholder PDF files (`uploads/enrollments/sample_enrollment.pdf`), and cleared dummy records so both admin panel and frontend only show genuine uploaded enrollment documents.

7. **Git Deployment**:
   - Committed and pushed cleanly to GitHub `origin main`.

---

## Update: 20-Nov-2026 - Student Corner Scholarship Module & Admin Management

### Completed:
1. **Public Scholarship Page (`student-corner/scholarships.php`)**:
   - Responsive, institutional layout designed with GECM styling tokens (`css/scholarships.css`).
   - Introductory section matching official institutional text.
   - Dynamic Scholarship Committee table (Academic Year 2025-26) with columns: Name of Faculty/Staff, Role/Duties, and Cabin No.
   - Grouped category sub-headers: Convener & Leadership, Co In-charge (SEBC Scholarship), Co In-charge (SC / ST Scholarship), Co In-charge (MYSY / CMSS Scholarship), and Co In-charge (PMSS & Other Scholarship).
   - "Guidelines for following Scholarships" section with clean portal cards for Digital Gujarat Portal, NSP Portal, PMSSS, Shram Vibhag, MYSY, and PM-USP.
   - Automatic fallback data if database is empty or offline.

2. **Admin Management Module (`admin/scholarships.php`)**:
   - Added inside the Student Corner accordion in the admin panel sidebar (`admin/includes/header.php`).
   - Self-healing database table (`scholarship_committee`) with auto-seeding of the 14 committee members matching the official circular.
   - Complete CRUD capabilities: Add new member, Edit existing details (Faculty name, Department, Role/Duties, Cabin number, Display order, Active status), 1-click visibility toggle, and secure delete.
   - Live client-side search filtering across faculty names, roles, and cabin numbers.

3. **Routing, Navigation & SEO Integration**:
   - Updated public navigation in `includes/header.php` under the Student Corner dropdown.
   - Updated `.htaccess` with 301 redirect for legacy `/scholarships` requests to `/student-corner/scholarships`.
   - Updated `sitemap.xml` with `<loc>https://gecmodasa.ac.in/student-corner/scholarships</loc>`.

---

## Update: 20-Nov-2026 - Student Corner Education Verification & Student Section Team Module

### Completed:
1. **Public Education Verification & Student Section Page (`student-corner/education-verification.php`)**:
   - Responsive layout designed with institutional styling tokens (`css/education-verification.css`).
   - Official Student Section header and prime objective paragraph matching institutional circular.
   - 10 Key activities grid (Student Registration, Fees Payment, Scholarships, Admission Cancellation, Institute Transfer, Student I-Card, GTU certificates, Bona fide / Character Certificate, Name Correction, Transcript).
   - Dynamic Student Section Team table (Sr No., Name, Department, Designation) with auto-seeding of the 6 official members and fallback if database is offline.
   - "Departmental Student Section Team Members" PDF link below the table with PDF icon and new window opener (`target="_blank"`).
   - Official Education Verification guidelines for corporate background verification (BGV) partners, embassies, and academic bodies.

2. **Admin Management Module (`admin/education-verification.php`)**:
   - Added inside the Student Corner accordion in the admin panel sidebar (`admin/includes/header.php`).
   - Self-healing database tables: `student_section_team` and `student_section_settings`.
   - Departmental Student Section Team PDF management: Upload PDF from computer (up to 25MB), view current PDF, update title, and delete/replace.
   - Complete CRUD for team members: Add member, Edit details, 1-click active/hidden toggle, secure delete, and live search filter.

3. **Routing, Navigation & SEO Integration**:
   - Updated public navigation in `includes/header.php` under the Student Corner dropdown to link to `student-corner/education-verification`.
   - Updated `.htaccess` with 301 redirect for legacy `/education-verification` requests.
   - Updated `sitemap.xml` with `<loc>https://gecmodasa.ac.in/student-corner/education-verification</loc>`.

---

## Update: 20-Nov-2026 - Student Corner Grievance Form & Multi-Tier Redressal Module

### Completed:
1. **Public Grievance Form (`student-corner/grievance-portal.php` & `css/grievance-portal.css`)**:
   - Institutional form layout replicating the official GECM Student / Faculty Grievance Form screenshot.
   - Sections: Personal Information (Full Name, Enrollment No/Faculty ID, Contact No, Gender, Category, Father's Name), Academic Details (Semester, Branch), and Grievance Details (Grievance Category, Grievance Description).
   - Generates unique tracking ticket number (e.g. `GRV-2026-XXXXXX`) upon successful submission.
   - Automatically maps selected Branch to the respective Department Code (`CE`, `IT`, `CIVIL`, `ME`, `EE`, `EC`, `AE`, `AM`, `SH`, `GEN`).

2. **Department Admin Grievance Module (`dept-admin/grievances.php`)**:
   - Integrated into the Department Admin sidebar navigation (`dept-admin/includes/header.php`).
   - Strict department-level data isolation: Each Department Admin can ONLY view, review, and resolve grievances submitted for their own department.
   - Status filtering (Pending, Under Review, Resolved, Rejected), instant search, and resolution remarks entry.

3. **Super Admin Grievance Module (`admin/grievances.php`)**:
   - Added under the Student Corner accordion in the Super Admin sidebar (`admin/includes/header.php`).
   - Comprehensive cross-departmental access to all college grievances with department filter dropdown, status filter, overview metrics/counters, ticket search, review modal, and delete actions.

4. **Routing, Navigation & SEO Integration**:
   - Updated public navigation in `includes/header.php` under Student Corner dropdown to link to `student-corner/grievance-portal`.
   - Updated `.htaccess` with 301 redirect for legacy `/grievance-portal` requests.
   - Updated `sitemap.xml` with `<loc>https://gecmodasa.ac.in/student-corner/grievance-portal</loc>`.

5. **Enhancements & Refinements**:
   - Cleaned up Super Admin Grievance dashboard (`admin/grievances.php`) by removing redundant duplicate header titles to maintain single page title uniformity across admin screens.
   - Built dual-tab workflow into `student-corner/grievance-portal.php` enabling students to both submit new grievances and track live redressal status by entering their Reference Ticket Number or Enrollment ID.
   - Display department resolution remarks, timestamps, and current stage badges directly on the public tracking interface.

---

## Update: 26-Nov-2026 - Unique Visitor Counter & Super Admin Page Analytics (Phase 1)

### Completed:
1. **Database Migration (`database/migrate_visitor_analytics.php`)**:
   - Created 4 reversible analytics tables: `site_visitor_stats`, `site_visitors`, `page_analytics`, and `page_visitor_logs`.
   - Zero raw IP PII stored; utilizes salted SHA-256 cookie tokens and 24h fingerprint fallback hashes.
2. **Silent Hybrid Visitor Tracker (`includes/visitor_tracker.php`)**:
   - Hooked into `includes/header.php` before HTML output (with active `ob_start()`).
   - Sets silent 5-year `HttpOnly`, `SameSite=Lax` cookie (`gecm_vid`), filters bots/crawlers/assets/admin paths, normalizes clean URLs, and updates overall + per-page unique counts atomically.
3. **Public Footer Counter (`includes/footer.php`, `css/global.css`)**:
   - Displays total unique visitors pill cleanly in `.footer-bottom`.
4. **Super Admin Analytics Module (`admin/most-visited-pages.php`, `admin/includes/header.php`)**:
   - Added `Most Visited Pages` link under `Analytics` in Super Admin sidebar (strictly `super_admin` access guarded).
   - Mode 1: Overall ranked table of most visited pages with unique visitors, total views, and search/pagination.
   - Mode 2: Clicking any page opens its separate unique visitors breakdown (`#VIS-XXXXXXXX`, device type, browser/OS, first/last visit timestamps, hit count).
5. **Next (Phase 2 - Pending)**:
   - Add Day-wise, Month-wise, and Year-wise date breakdown filters to Super Admin analytics.

---

## Update: 2026-12-26 - Activities Data Sync, Deduplication & UI Consistency

### Completed:
1. **Gymkhana Activities Import (`activities/gymkhana-activities.php`, `cell_activities` category `gymkhana`)**:
   - Fetched all 61 Gymkhana items from `https://gecmodasa.ac.in/activities/activities.php?type=Gymkhana+Activities` (`106` unique images initially downloaded).
   - Identified and removed 2 duplicate entries (`source_id=774` duplicate of `728`, and `source_id=778` duplicate of `727`) along with `uploads/cell_activities/gymkhana/gymkhana_778_1.png`.
   - Imported **59** unique Gymkhana activities (`53` with images totaling **105** unique MD5 images, `6` with whitespace empty media boxes) into `cell_activities` (`MISSING_FILES=0`, `REMAINING_DUPS=0`).
   - Verified rendered `activities/gymkhana-activities.php` (`CARDS=59`, `WITH_IMG=53`, `EMPTY_DIV=6`).
   - Cleared placeholder data (`12` DB rows + fallback arrays in `includes/cell_activities_helper.php`) for `finishing_school`, `wdc`, `uba`, and `anchor_nodal` so those pages start completely clean (`CARDS=0`).
   - Added About Finishing School overview card to `activities/finishing-school-activities.php` and imported **14** official Finishing School activities (`23` unique MD5 images, `MISSING_FILES=0`, `REMAINING_DUPS=0`) from `gecmodasa.ac.in`.
   - Imported Anchor Nodal activity (**1** item: *Anchor Nodal Project*, `3` unique MD5 images, `MISSING_FILES=0`, `REMAINING_DUPS=0`) into `cell_activities` (`category = 'anchor_nodal'`).
   - Added WDC & UBA sub-navbar dropdowns (`About WDC`, `WDC Activities`, `About UBA`, `UBA Activities`) and both About sections (`Vision`, `Mission`, WDC `Objectives`, UBA overview + downloaded `uploads/cell_activities/uba/UBA.pdf`) in `activities/wdc-uba-activities.php`.
   - Imported **1** UBA activity (`5` unique MD5 images) and **11** WDC activities (`43` unique MD5 images; `2` whitespace empty-media cards where source had 0 images, `MISSING_FILES=0`, `REMAINING_DUPS=0`) into `cell_activities`.
   - Cleared placeholder data (`12` DB rows + fallback arrays in `includes/cell_activities_helper.php`) for `student_achievements`, `faculty_achievements`, and `institute_achievements` (`CARDS=0`).
   - Added About Student Achievement intro card in `activities/student-achievements.php` and imported **14** official Student Achievements (`11` unique MD5 images, `3` empty-media cards) and **10** official Institute Achievements (`3` unique MD5 images, `7` empty-media cards) from `gecmodasa.ac.in` (`MISSING_FILES=0`, `REMAINING_DUPS=0`).
   - Added About Faculty Achievement intro card in `activities/faculty-achievements.php` and imported **35** unique Faculty Achievements (`1` duplicate removed: `Translation of AICTE book "Engineering Geology" into Gujarati` May 2024 duplicate of `Book Publication` May 2024; `17` unique MD5 images, `18` empty-media cards, `MISSING_FILES=0`, `REMAINING_DUPS=0`).
   - Removed file size label from `UBA Details` in `activities/wdc-uba-activities.php` and wired `uba_details_pdf` (seeded with `uploads/cell_activities/uba/UBA.pdf`) into `admin/cell-activities.php?category=uba` and `includes/student_forms_helper.php` so Admin can replace, clear, permanently delete, or add new UBA documents.
   - Redesigned sitewide footer (`includes/footer.php` and `css/global.css`) to a balanced 4-column pitch-black (`#000000`) institutional design with dark elevated map card (`#0c0c0c`), `#ea580c`/`#fb923c` & `#38bdf8`/`#009dff` accents, local full-color official social brand SVG icons (`logos/social/`), responsive 2-col tablet & paired mobile links grid, and minimal editorial `Unique Visitors` counter.
2. **Departmental, Cell & Student Corner Refinements**:
   - Verified department activities import (`HUB=275`), removed `77` intra-activity duplicate image refs/files (`REMAINING_DUPS=0`), and added year-wise filter, visible count, and solid View button (`departments/includes/activities-tab.php`, `departments/includes/activities.css`).
   - Fixed activity modal layouts (`css/activities-hub.css`, `departments/includes/activities.css`) so media stays pinned at top while body text scrolls.
   - Updated `css/grievance-portal.css` and `student-corner/hostel-admission.php` backgrounds to `#ffffff` and standardized button hover states.
   - Integrated Student Section sub-navbar (`.student-subnav-bar` including `More` dropdown tabs & PDF links) into the mobile hamburger menu (`<= 768px`) via `js/global.js` (`initGlobalStudentNav()`) and `css/global.css`, matching the Department pages mobile drawer behavior.
   - Added smooth lift hover effect (`translateY(-3px)`) and individual staggered scroll-reveal (`gecm-reveal`) on publication/report cards across `E-Newsletters`, `Information Brochures`, `Rankings`, and `MoUs` (`css/e-newsletters.css`, `css/brochure.css`, `css/rankings.css`, `css/mou.css`, `js/global.js`).
   - Added card lift hover (`translateY(-2px)`/`-3px`) and subtle line/row hover transitions on `about/mandatory-disclosure.php` / `css/mandatory-disclosure.css` (Vision/Mission, Objectives, Committee Member officer cards, Disclosure rows) and standardized faculty cards/profiles/tables sitewide so Faculty Name always renders above Designation/Role (`about/mandatory-disclosure.php`, `css/mandatory-disclosure.css`, `administration/hostel-mess.php`, `css/hostel-mess.css`, `activities/technopreneur-club.php`, `administration/includes/council-view.php`, `about/facilities.php`), plus updated `css/council-of-heads.css` (`.coh-exec-card`, `.coh-narrative-note`) to crisp `#ffffff` cards with soft elevation shadows and added subtle hover lift on `css/hostel-mess.css` `.hostel-badge-tag` cards.
   - Fixed sitewide visibility/disappearing bug (`css/global.css` & `js/global.js`): scoped `.dept-page[data-active-tab]:not([data-active-tab="about"])` so Library & Academic Calendar no longer hide `.dept-hero-media`/`.dept-stats-strip`/`.dept-tagline`, updated `initGlobalScrollReveal` (`js/global.js`) to skip all page-local `-reveal` classes (`act-reveal`, `dept-reveal`, `fac-reveal`, `sch-reveal`, `student-reveal`) and never strip `is-revealed` inside `cleanupReveal`.
   - Replaced all placeholder `technopreneur_club` rows (`3` deleted + Unsplash fallback array cleared in `includes/cell_activities_helper.php`) with **45** official Technopreneur (Technik) Club activities fetched from `https://www.gecmodasa.ac.in/Clubs/clubs.php?type=Technik` (`44` with unique local MD5-deduplicated photos totaling **341** files in `uploads/cell_activities/technopreneur/`, `14` duplicate intra-activity images removed, `1` whitespace empty-media entry for *Tech Boot*, `CROSS_MD5_GROUPS=0`).
   - Unified slow-appear scroll reveal across all activities/achievements pages (`css/activities-hub.css`, `js/activities-hub.js`, `activities/college-activities.php`, `activities/departmental-activities.php`, `activities/faculty-activities.php`) to match the staggered `0.95s` reveal cadence used on Computer Department activities.
   - Standardized all website navbars & sub-navbars (`css/global.css`, `css/activities-hub.css`, `css/mandatory-disclosure.css`, `css/central-library.css`, `css/student-chapters.css`, `css/student-rules.css`, `css/principal.css`) to use the Student Section centered expanding orange underline (`width: 0 -> calc(100% - 16px)` at `bottom: 0`) hover/active animation.
   - Updated Principal Profile (`administration/principal.php`, `css/principal.css`, `admin/principal-profile.php`, `principal_profile` DB): white `#ffffff` metric boxes with lift hover, removed CTA hover glow, updated name to `Dr. JEETENDRA VADHER`, reordered tabs after Qualifications (`Patents`, `Membership`, `Achievements`, `Experience` first), enabled left/right horizontal scroll arrow controls on all viewports, updated `.coh-exec-link:hover` (`css/council-of-heads.css`) to `#009dff`, removed `.dept-stats-strip` from `academics/academic-calendar.php`, set white background + subtle lift on `.pr-tag` specialization pills, aligned all Administration hero heading sizes (`css/principal.css`, `css/council-of-heads.css`, `css/hostel-mess.css`) to Academics' `clamp(2rem, 3.5vw, 2.75rem)`, set `View Admission Details` link blue hover in `administration/hostel-mess.php`, defaulted `activities/ssip-dic-activities.php` to `ssip_about` / `About` labels, replaced `hero_campus_1.jpg` fallback on `index.php` Recent Events with Option-2 `.event-media--empty` watermark container (`css/home.css`), standardized Student Section boxes, story card, icon badges, & team table rows (`css/student-section.css`) to crisp white `#ffffff` backgrounds with subtle lift + shadow hover effects across all Student Section tabs, standardized Student Corner button heights, padding, radii, and uniform lengths across `student-section`, `student-chapters`, `enrollment-details`, `scholarships`, `grievance-portal`, and `hostel-admission`, and removed all blue-hover glow/shadow effects sitewide (`css/hostel-mess.css`, `css/academic-calendar.css`, `css/global.css`, `css/home.css`, `css/student-section.css`, `css/student-chapters.css`, `css/enrollment-details.css`, `css/scholarships.css`, `departments/mechanical/css/department.css`, `activities/technopreneur-club.php`).

   - Unlinked navbar `Placement` item (`includes/header.php`) from `#alumni` (`href="javascript:void(0);"`) while keeping the Homepage `Our Proud Alumni` (`#alumni`) showcase untouched until dedicated Placement content is added later.
   - Updated Vanit's `Key Contributions` summary in `developers/index.php` to specifically add `Student Corner & Student Section` cleanly alongside the original modules.
   - Unified all website dropdowns to match the navbar dropdown theme (`#ffffff` menu panel, `#fff7ed` + `#C2410C` option hover/selected states with checkmarks): implemented `initGlobalThemedDropdowns()` (`js/global.js` + `.gecm-select-*` in `css/global.css`) with desktop hover-open (`attachDropdownHover`) across Enrollment Details, Department filters, Grievance Portal, and Hostel Admission without breaking forms or dynamic options, and aligned `.custom-select-*` (`css/activities-hub.css`) and `.student-dropdown-link` (`css/student-section.css`) to the exact navbar dropdown theme.


---

## Update: 31-Dec-2026 - Scrolling Snap UX, Lag Elimination & Lighthouse Polish

### Completed:
1. **Notice Board, Carousels & Sitewide Smoothness (`css/home.css`, `js/home.js`, `css/global.css`, `js/global.js`)**:
   - Prevented desktop/laptop Notice Board stalls by removing `prefers-reduced-motion` marquee suppression on `.notice-marquee`, adding touch/offscreen pause handling, and replacing heavy `-webkit-mask-image` overlays with lightweight `::before`/`::after` edge fades.
   - Unified `#deptGrid` and `#alumniCarousel` under `setupSnapAutoCarousel` (`autoStepMs = 3000`, `transitionMs = 420` `easeOutCubic` card-by-card snap stepping on desktop plus native `scroll-snap-type: x mandatory` mobile center scaling) and removed continuous 60fps `getBoundingClientRect()` scroll reflows.
   - Removed Hero `.btn-secondary` `backdrop-filter: blur(8px)`, scoped `.hero-slide` `will-change` to active slides, and tightened `.gecm-reveal` from `0.95s` to `0.35s`.
2. **Lighthouse Performance, Accessibility, Best Practices & SEO Fixes (`index.php`, `includes/header.php`, `includes/footer.php`, `css/home.css`, `css/global.css`, `js/home.js`, `js/global.js`, `.htaccess`)**:
   - Switched first Hero slide to eager `<img class="hero-slide-img" fetchpriority="high">` with `preload fetchpriority="high"` and immediate visible Hero `<h1>`, and deferred `assets/vendor/fontawesome/css/all.min.css` (`media="print" onload="this.media='all'"`) to eliminate render-blocking CSS.
   - Replaced deprecated `<marquee>` with CSS `translate3d` `.ticker-track` loop, replaced eager footer Google Maps `<iframe>` with click-to-load `.map-facade` (eliminating initial third-party requests and cookies), and added `Permissions-Policy`, `Cross-Origin-Opener-Policy`, and HTTPS-guarded HSTS headers in `.htaccess`.
   - Wrapped homepage sections in `<main id="main-content">`, fixed skipped `h2 -> h4` headings to sequential `h1 -> h2 -> h3 -> h4`, converted `.slider-dots .dot` to `<button type="button">` with 24px touch-target bounds, replaced `href="javascript:void(0);"` nav triggers with `<button type="button">` and unlinked `href="#"` placeholders with non-link text/badges, updated urgent red contrast `#ff0000` -> `#b91c1c`, and added explicit dimensions on logos/department icons.
   - Verified `node --check`, `php -l`, zero-error headless Chrome CDP desktop (`1366x768`) & mobile (`390x844`) renders, `MAIN_COUNT=1`, `MARQUEE=0`, `IFRAME=0`, `JS_LINKS=0`, `HASH_LINKS=0`, and `HEADING_SKIPS=[]`.

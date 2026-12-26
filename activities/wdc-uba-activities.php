<?php
/**
 * GEC MODASA - WDC & UBA ACTIVITIES
 * Women Development Cell (WDC) and Unnat Bharat Abhiyan (UBA)
 * Follows GECM Institutional Design System (Matches Mandatory Disclosure & Central Library)
 */
$page_title = "WDC & UBA Activities | Government Engineering College, Modasa";
$active_page = "wdc_uba_activities";
$root_path = "../";
$extra_css = "css/activities-hub.css";
$extra_js = "js/activities-hub.js";

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cell_activities_helper.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';

$pdo = getDBConnection();
$ubaDocsMap = gecmGetUbaDocuments($pdo);
$rootDir = realpath(__DIR__ . '/..') ?: (__DIR__ . '/..');

// Initial active tab (wdc_about, wdc, uba_about, or uba)
$selectedType = strtolower(trim($_GET['type'] ?? 'wdc_about'));
if ($selectedType === 'about') {
    $selectedType = 'wdc_about';
}
if (!in_array($selectedType, ['wdc_about', 'wdc', 'uba_about', 'uba', 'all'], true)) {
    $selectedType = 'wdc_about';
}

$isWdcMode = in_array($selectedType, ['wdc', 'wdc_about'], true);
$isUbaMode = in_array($selectedType, ['uba', 'uba_about'], true);
$isAboutView = in_array($selectedType, ['wdc_about', 'uba_about'], true);
$selectedYear = trim($_GET['year'] ?? 'ALL');

$wdcObjectives = [
    'Organize seminars/expert lectures for female students and faculties on different aspects such as health, safety, life skills etc.',
    'Creating social awareness to female staff members and students in the institute about the relevant issues related to women.',
    'Create awareness and motivate the female students for startup /entrepreneurship in line with "Aatma Nirbhar Bharat Abhiyaan".',
    'To provide opportunities and organize programs for girls and female faculty and staff to be financially, mentally and emotionally empowered to promote their growth as individuals.',
    'Provide counselling for resident and non-resident female students.',
    'Provide a forum for discussion and interaction with eminent ladies.',
    'Encouraging them to participate in the activities which are meant for their development as women.'
];

// Fetch WDC and UBA activities
$allActivities = getCombinedCellActivities(['wdc', 'uba'], $pdo);

// Collect available years
$availableYears = [];
foreach ($allActivities as $act) {
    if (!empty($act['activity_date'])) {
        $yr = date('Y', strtotime($act['activity_date']));
        if (!in_array($yr, $availableYears)) {
            $availableYears[] = $yr;
        }
    }
}
rsort($availableYears);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="act-hub-page" id="mainContent">

    <!-- Horizontal Sub-Navbar (WDC Dropdown + UBA Dropdown) -->
    <nav class="act-subnav-bar" aria-label="Cell Navigation">
        <div class="act-subnav-wrap">
            <ul class="act-subnav-list" role="tablist">
                <li class="act-subnav-item act-subnav-dropdown <?= $isWdcMode ? 'is-current' : '' ?>" id="wdcDropdownItem">
                    <button type="button"
                            class="act-subnav-link act-subnav-dropdown-toggle <?= $isWdcMode ? 'active is-current' : '' ?>"
                            id="tabWdcDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="wdcDropdownMenu">
                        <span id="wdcDropdownLabel"><?= ($selectedType === 'wdc_about') ? 'WDC : About WDC' : 'WDC : Activities' ?></span>
                        <i class="fas fa-chevron-down act-subnav-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="act-subnav-menu" id="wdcDropdownMenu" role="menu" aria-label="WDC Sections">
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'wdc_about') ? 'is-active' : '' ?>"
                                data-type="wdc_about"
                                id="tabWdcAbout"
                                role="menuitem">
                            <span>About WDC</span>
                        </button>
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'wdc') ? 'is-active' : '' ?>"
                                data-type="wdc"
                                id="tabWdc"
                                role="menuitem">
                            <span>WDC Activities</span>
                        </button>
                    </div>
                </li>
                <li class="act-subnav-item act-subnav-dropdown <?= $isUbaMode ? 'is-current' : '' ?>" id="ubaDropdownItem">
                    <button type="button"
                            class="act-subnav-link act-subnav-dropdown-toggle <?= $isUbaMode ? 'active is-current' : '' ?>"
                            id="tabUbaDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="ubaDropdownMenu">
                        <span id="ubaDropdownLabel"><?= ($selectedType === 'uba_about') ? 'UBA : About UBA' : 'UBA : Activities' ?></span>
                        <i class="fas fa-chevron-down act-subnav-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="act-subnav-menu" id="ubaDropdownMenu" role="menu" aria-label="UBA Sections">
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'uba_about') ? 'is-active' : '' ?>"
                                data-type="uba_about"
                                id="tabUbaAbout"
                                role="menuitem">
                            <span>About UBA</span>
                        </button>
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'uba') ? 'is-active' : '' ?>"
                                data-type="uba"
                                id="tabUba"
                                role="menuitem">
                            <span>UBA Activities</span>
                        </button>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Hero Banner -->
    <header class="act-hero">
        <div class="act-hero-inner act-reveal">
            <span class="act-kicker" id="heroKicker"><?= $isUbaMode ? 'COMMUNITY ENGAGEMENT &amp; RURAL DEVELOPMENT' : 'WOMEN EMPOWERMENT &amp; GENDER EQUITY' ?></span>
            <h1 class="act-heading" id="heroTitle" style="margin-bottom: 0;"><?= ($selectedType === 'uba_about') ? 'About Unnat Bharat Abhiyan (UBA)' : (($selectedType === 'uba') ? 'Unnat Bharat Abhiyan (UBA) Activities' : (($selectedType === 'wdc_about') ? 'About Women Development Cell (WDC)' : 'Women Development Cell (WDC) Activities')) ?></h1>
            <p class="act-lead" id="heroDesc" style="margin-top: 12px;">
                <?= ($selectedType === 'uba_about')
                    ? 'Flagship programme of the Ministry of Human Resource Development connecting higher educational institutions with rural India.'
                    : (($selectedType === 'uba')
                        ? 'Connecting institutional engineering knowledge with rural community challenges through baseline surveys, sanitation drives, and renewable energy adoption in adopted villages.'
                        : (($selectedType === 'wdc_about')
                            ? 'Formed in congruence with UGC and GTU directives to empower women and maintain a dignified, congenial working environment.'
                            : 'Fostering gender equity, leadership excellence, self-defense empowerment, and holistic health awareness for female students, staff, and faculty.')) ?>
            </p>
        </div>
    </header>

    <!-- Clean Minimalist Filter Bar (Shown for Activities Views) -->
    <div class="act-toolbar-strip act-reveal" id="actToolbarStrip" style="<?= $isAboutView ? 'display: none;' : '' ?>">
        <div class="act-toolbar-inner">
            <div class="act-toolbar-filters">
                <!-- Year Custom Dropdown (Navbar-style) -->
                <div class="custom-select-wrap" id="yearDropdownWrap">
                    <button type="button" class="custom-select-trigger" id="yearDropdownTrigger" aria-expanded="false" aria-haspopup="listbox">
                        <span class="custom-select-value" id="yearSelectedLabel"><?= ($selectedYear === 'ALL') ? 'All Years' : $selectedYear ?></span>
                        <i class="fas fa-chevron-down custom-select-arrow"></i>
                    </button>
                    <div class="custom-select-menu" id="yearDropdownMenu" role="listbox" aria-label="Select Year">
                        <div class="custom-select-option <?= ($selectedYear === 'ALL') ? 'is-selected' : '' ?>" data-value="ALL" role="option">
                            All Years
                        </div>
                        <?php foreach ($availableYears as $yr): ?>
                            <div class="custom-select-option <?= ($selectedYear == $yr) ? 'is-selected' : '' ?>" data-value="<?= $yr ?>" role="option">
                                <?= $yr ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="act-toolbar-meta">
                <div class="act-count-pill" id="resultsCount">
                    Showing&nbsp;<strong id="countNum"><?= count($allActivities) ?></strong>&nbsp;activities
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <main class="act-container">

        <!-- About WDC Section -->
        <section class="ssip-about-section" id="wdcAboutSection" style="<?= ($selectedType === 'wdc_about') ? '' : 'display: none;' ?>" aria-label="About Women Development Cell">

            <!-- Overview + Vision & Mission Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-female" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">UGC &amp; GTU DIRECTIVES</span>
                            <h2 class="ssip-about-title">Women Development Cell</h2>
                        </div>
                    </div>
                </div>

                <div class="ssip-about-prose">
                    <p>
                        In congruence with the directives of UGC and GTU, the institute has formed a <strong>Women Development Cell</strong> to empower women and maintain a dignified, congenial working environment for girl students, female faculty and staff members, whereby they can study, work and explore their full potential.
                    </p>
                </div>

                <div class="ssip-goals-grid" style="margin-top: 20px;">
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num"><i class="fas fa-eye" aria-hidden="true"></i></span>
                        <div>
                            <h3 style="margin: 0 0 6px; font-size: 0.96rem; font-weight: 700; color: #0f172a;">Vision</h3>
                            <p class="ssip-goal-text">Strength the status of women and facilitate a congenial working environment.</p>
                        </div>
                    </div>
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                        <div>
                            <h3 style="margin: 0 0 6px; font-size: 0.96rem; font-weight: 700; color: #0f172a;">Mission</h3>
                            <p class="ssip-goal-text">To create effective framework and practices which ensures equal rights and opportunities for women in family, community, workplace and in governance.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WDC Objectives Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-list-check" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">KEY OBJECTIVES</span>
                            <h2 class="ssip-about-title">Objectives</h2>
                        </div>
                    </div>
                </div>

                <div class="ssip-goals-grid">
                    <?php foreach ($wdcObjectives as $idx => $objText): ?>
                        <div class="ssip-goal-item">
                            <span class="ssip-goal-num"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <p class="ssip-goal-text"><?= htmlspecialchars($objText) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </section>

        <!-- About UBA Section -->
        <section class="ssip-about-section" id="ubaAboutSection" style="<?= ($selectedType === 'uba_about') ? '' : 'display: none;' ?>" aria-label="About Unnat Bharat Abhiyan">

            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-hands-helping" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">MINISTRY OF HUMAN RESOURCE DEVELOPMENT</span>
                            <h2 class="ssip-about-title">About Unnat Bharat Abhiyan</h2>
                        </div>
                    </div>
                </div>

                <div class="ssip-goals-grid" style="margin-bottom: 20px;">
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                        <div>
                            <h3 style="margin: 0 0 6px; font-size: 0.96rem; font-weight: 700; color: #0f172a;">Mission</h3>
                            <p class="ssip-goal-text">Transformational change in rural development processes by leveraging knowledge institutions to help build the architecture of an Inclusive India.</p>
                        </div>
                    </div>
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num"><i class="fas fa-eye" aria-hidden="true"></i></span>
                        <div>
                            <h3 style="margin: 0 0 6px; font-size: 0.96rem; font-weight: 700; color: #0f172a;">Vision</h3>
                            <p class="ssip-goal-text">To enable higher educational institutions to work with the people of rural India in identifying development challenges and evolving appropriate solutions for accelerating sustainable growth.</p>
                        </div>
                    </div>
                </div>

                <div class="ssip-about-prose">
                    <p>
                        Unnat Bharat Abhiyan is the flagship programme of the Ministry of Human Resource Development, with the intention to enrich Rural India. The Knowledge base and resources of the Institute of the country are to be leveraged to bring in transformational change in the rural developmental process.
                    </p>
                    <p>
                        It also aims to create a vibrant relationship between the society and the higher educational institutes, with the latter providing the knowledge and technology support to improve the livelihoods in rural areas and to upgrade the capabilities of both the public and private organizations in society.
                    </p>
                    <p>
                        IIT Delhi has been designated to function as the National Coordinating Institute for this Programme. Government Engineering College, Modasa is participating institute under the Regional Coordinating Institute, SVNIT, Surat. SVNIT, Surat is working as regional coordinator institute under Coordinating institute IIT, Delhi.
                    </p>
                </div>

                <?php if (!empty($ubaDocsMap)): ?>
                    <div class="ssip-doc-list" style="margin-top: 20px; padding-top: 18px; border-top: 1px solid #f1f5f9;">
                        <?php foreach ($ubaDocsMap as $docKey => $docRow):
                            $docTitle = (string)($docRow['form_title'] ?? 'UBA Details');
                            $resolved = gecmResolveStudentDocument($ubaDocsMap, $docKey, $rootDir, $root_path);
                            if ($resolved): ?>
                                <a href="<?= htmlspecialchars($resolved['href']) ?>" target="_blank" rel="noopener noreferrer" class="ssip-doc-link">
                                    <span class="ssip-doc-icon"><i class="fas <?= htmlspecialchars($resolved['icon']) ?>" aria-hidden="true"></i></span>
                                    <span class="ssip-doc-info">
                                        <span class="ssip-doc-title"><?= htmlspecialchars($docTitle) ?></span>
                                        <span class="ssip-doc-sub">Unnat Bharat Abhiyan official document</span>
                                    </span>
                                    <span class="ssip-doc-action">Open</span>
                                </a>
                            <?php else: ?>
                                <div class="ssip-doc-link is-pending" title="Upload PDF or paste document link from Admin Panel -> Cell Activities (UBA)">
                                    <span class="ssip-doc-icon"><i class="fas fa-file-pdf" aria-hidden="true"></i></span>
                                    <span class="ssip-doc-info">
                                        <span class="ssip-doc-title"><?= htmlspecialchars($docTitle) ?></span>
                                        <span class="ssip-doc-sub">Unnat Bharat Abhiyan official document</span>
                                    </span>
                                    <span class="ssip-doc-pending-badge">Document Pending</span>
                                </div>
                            <?php endif;
                        endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </section>

        <div class="act-grid" id="activitiesGrid" style="<?= $isAboutView ? 'display: none;' : '' ?>">
            <?php foreach ($allActivities as $act):
                $cat = strtolower(trim($act['category'] ?? 'wdc'));
                $evYear = !empty($act['activity_date']) ? date('Y', strtotime($act['activity_date'])) : '2026';
                $eventDate = !empty($act['activity_date']) ? date('M d, Y', strtotime($act['activity_date'])) : 'Official Initiative';
                $images = getActivityImages($act, $root_path);
                $primaryPhoto = !empty($images[0]) ? $images[0] : '';
                $modalId = 'actModal_' . $act['id'];
                $sliderId = 'slider_' . $act['id'];
            ?>
                <article class="act-card act-reveal" data-type="<?= htmlspecialchars($cat) ?>" data-year="<?= htmlspecialchars($evYear) ?>">
                    <?php if ($primaryPhoto !== ''): ?>
                        <div class="act-card-media" style="cursor: pointer;" onclick="openActModal('<?= $modalId ?>')">
                            <img src="<?= htmlspecialchars($primaryPhoto) ?>" alt="<?= htmlspecialchars($act['title']) ?>" loading="lazy" onerror="this.parentElement.classList.add('act-card-media--empty'); this.remove();">
                            <?php if (count($images) > 1): ?>
                                <span class="act-card-photo-count" title="<?= count($images) ?> Photos">
                                    <i class="far fa-images"></i> <?= count($images) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="act-card-media act-card-media--empty" style="cursor: pointer;" onclick="openActModal('<?= $modalId ?>')" aria-hidden="true"></div>
                    <?php endif; ?>

                    <div class="act-card-body">
                        <div class="act-card-date">
                            <i class="far fa-calendar-alt"></i>
                            <span><?= $eventDate ?></span>
                        </div>

                        <h3 class="act-card-title" style="cursor: pointer;" onclick="openActModal('<?= $modalId ?>')">
                            <?= htmlspecialchars($act['title']) ?>
                        </h3>

                        <p class="act-card-desc">
                            <?= nl2br(htmlspecialchars(mb_strimwidth($act['description'] ?? '', 0, 160, '...'))) ?>
                        </p>

                        <div class="act-card-footer">
                            <button type="button" class="act-btn-view" onclick="openActModal('<?= $modalId ?>')">
                                <span>View Details</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                            <?php if (!empty($act['external_url']) && $act['external_url'] !== '#'): ?>
                                <a href="<?= htmlspecialchars($act['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="act-link-ext">
                                    <i class="fas fa-external-link-alt"></i> Link
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>

                <!-- Full Detail Modal (Bada Hoke Dikhna Chahiye - Max-width 860px) -->
                <div class="act-modal-backdrop" id="<?= $modalId ?>" role="dialog" aria-modal="true" aria-labelledby="<?= $modalId ?>_title">
                    <div class="act-modal-dialog">
                        <?php if (!empty($images)): ?>
                            <?php if (count($images) === 1): ?>
                                <div class="act-modal-media">
                                    <img src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($act['title']) ?>">
                                </div>
                            <?php else: ?>
                                <div class="act-modal-slider-wrap" id="<?= $sliderId ?>" data-slider-id="<?= $sliderId ?>" data-slide-count="<?= count($images) ?>">
                                    <div class="act-modal-slider">
                                        <?php foreach ($images as $idx => $imgUrl): ?>
                                            <div class="act-modal-slide <?= ($idx === 0) ? 'is-active' : '' ?>" data-slide-index="<?= $idx ?>">
                                                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($act['title']) ?> - Photo <?= $idx + 1 ?>" loading="lazy">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Navigation Arrows -->
                                    <button type="button" class="act-slider-arrow act-slider-prev" onclick="prevActSlide('<?= $sliderId ?>')" aria-label="Previous Photo">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <button type="button" class="act-slider-arrow act-slider-next" onclick="nextActSlide('<?= $sliderId ?>')" aria-label="Next Photo">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>

                                    <!-- Counter Badge -->
                                    <div class="act-slider-counter" id="counter_<?= $sliderId ?>">
                                        1 / <?= count($images) ?>
                                    </div>

                                    <!-- Dot Indicators -->
                                    <div class="act-slider-dots">
                                        <?php foreach ($images as $idx => $imgUrl): ?>
                                            <button type="button" class="act-slider-dot <?= ($idx === 0) ? 'is-active' : '' ?>" onclick="goToActSlide('<?= $sliderId ?>', <?= $idx ?>)" aria-label="Go to photo <?= $idx + 1 ?>"></button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="act-modal-header">
                            <button type="button" class="act-modal-close" onclick="closeActModal('<?= $modalId ?>')" aria-label="Close modal">
                                <i class="fas fa-times"></i>
                            </button>
                            <div class="act-card-date" style="display:block; margin:6px 0;">
                                <i class="far fa-calendar-alt"></i> <?= $eventDate ?>
                            </div>
                            <h2 id="<?= $modalId ?>_title" style="font-size:1.6rem; font-weight:800; color:#111; margin:6px 0 0; line-height:1.25;">
                                <?= htmlspecialchars($act['title']) ?>
                            </h2>
                        </div>

                        <div class="act-modal-body" style="font-size:1.02rem; line-height:1.75; color:#334155;">
                            <?= nl2br(htmlspecialchars($act['description'] ?? 'No detailed description available.')) ?>
                        </div>

                        <?php if (!empty($act['external_url']) && $act['external_url'] !== '#'): ?>
                            <div class="act-modal-footer">
                                <a href="<?= htmlspecialchars($act['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding:10px 22px; font-size:0.90rem; background:#C2410C; border-color:#C2410C; color:#fff;">
                                    <i class="fas fa-external-link-alt"></i> View Circular / Report
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Empty State Container -->
            <div class="act-empty-state" id="emptyState" style="display: none;">
                <i class="fas fa-calendar-times act-empty-icon"></i>
                <h4 class="act-empty-title">No Activities Found</h4>
                <p class="act-empty-desc">No activities match the selected initiative and year filter.</p>
                <button type="button" class="btn btn-primary" id="emptyResetBtn" style="margin-top: 16px; padding: 8px 22px; font-size: 0.86rem; border-radius: 9999px;">
                    <i class="fas fa-undo"></i> Show All Activities
                </button>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Dynamic Filter by View Type (WDC About/Activities & UBA About/Activities) and Year
    const cards = Array.from(document.querySelectorAll('#activitiesGrid .act-card'));
    const countNum = document.getElementById('countNum');
    const emptyState = document.getElementById('emptyState');
    const toolbarStrip = document.getElementById('actToolbarStrip');
    const activitiesGrid = document.getElementById('activitiesGrid');
    const wdcAboutSection = document.getElementById('wdcAboutSection');
    const ubaAboutSection = document.getElementById('ubaAboutSection');
    const heroKicker = document.getElementById('heroKicker');
    const heroTitle = document.getElementById('heroTitle');
    const heroDesc = document.getElementById('heroDesc');

    const wdcDropdownItem = document.getElementById('wdcDropdownItem');
    const wdcDropdownBtn = document.getElementById('tabWdcDropdownBtn');
    const wdcDropdownMenu = document.getElementById('wdcDropdownMenu');
    const wdcDropdownLabel = document.getElementById('wdcDropdownLabel');

    const ubaDropdownItem = document.getElementById('ubaDropdownItem');
    const ubaDropdownBtn = document.getElementById('tabUbaDropdownBtn');
    const ubaDropdownMenu = document.getElementById('ubaDropdownMenu');
    const ubaDropdownLabel = document.getElementById('ubaDropdownLabel');

    const allSubnavMenuLinks = Array.from(document.querySelectorAll('.act-subnav-menu-link'));

    const yearDropdownWrap = document.getElementById('yearDropdownWrap');
    const yearDropdownTrigger = document.getElementById('yearDropdownTrigger');
    const yearDropdownMenu = document.getElementById('yearDropdownMenu');
    const yearSelectedLabel = document.getElementById('yearSelectedLabel');
    const yearOptions = Array.from(document.querySelectorAll('#yearDropdownMenu .custom-select-option'));

    let currentType = '<?= $selectedType ?>';
    let currentYear = '<?= $selectedYear ?>';

    const dropdownControllers = [];

    function positionDropdownMenu(btn, menu) {
        if (!btn || !menu) return;
        const rect = btn.getBoundingClientRect();
        const menuWidth = Math.max(menu.offsetWidth || 230, 220);
        let left = rect.left;
        if (left + menuWidth > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - menuWidth - 12);
        }
        menu.style.top = `${Math.round(rect.bottom + 6)}px`;
        menu.style.left = `${Math.round(left)}px`;
    }

    function closeAllDropdownMenus(exceptItem = null) {
        dropdownControllers.forEach(ctrl => {
            if (!exceptItem || ctrl.item !== exceptItem) {
                ctrl.close();
            }
        });
    }

    function bindSubnavDropdown(item, btn, menu) {
        if (!item || !btn || !menu) return;

        function openMenu() {
            closeAllDropdownMenus(item);
            item.classList.add('is-open');
            menu.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            positionDropdownMenu(btn, menu);
        }

        function closeMenu() {
            item.classList.remove('is-open');
            menu.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
        }

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (item.classList.contains('is-open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        item.addEventListener('mouseenter', () => {
            if (window.innerWidth > 992) openMenu();
        });

        item.addEventListener('mouseleave', (e) => {
            if (window.innerWidth > 992) {
                const toEl = e.relatedTarget;
                if (toEl && (toEl === menu || toEl.closest('.act-subnav-menu') === menu)) return;
                closeMenu();
            }
        });

        menu.addEventListener('mouseleave', (e) => {
            if (window.innerWidth > 992) {
                const toEl = e.relatedTarget;
                if (toEl && (toEl === btn || toEl.closest('.act-subnav-dropdown') === item)) return;
                closeMenu();
            }
        });

        dropdownControllers.push({ item, menu, close: closeMenu });
    }

    bindSubnavDropdown(wdcDropdownItem, wdcDropdownBtn, wdcDropdownMenu);
    bindSubnavDropdown(ubaDropdownItem, ubaDropdownBtn, ubaDropdownMenu);

    function syncNavActiveState() {
        const isWdc = (currentType === 'wdc' || currentType === 'wdc_about');
        const isUba = (currentType === 'uba' || currentType === 'uba_about');

        if (wdcDropdownItem) wdcDropdownItem.classList.toggle('is-current', isWdc);
        if (wdcDropdownBtn) {
            wdcDropdownBtn.classList.toggle('active', isWdc);
            wdcDropdownBtn.classList.toggle('is-current', isWdc);
        }
        if (wdcDropdownLabel) {
            wdcDropdownLabel.textContent = (currentType === 'wdc_about') ? 'WDC : About WDC' : 'WDC : Activities';
        }

        if (ubaDropdownItem) ubaDropdownItem.classList.toggle('is-current', isUba);
        if (ubaDropdownBtn) {
            ubaDropdownBtn.classList.toggle('active', isUba);
            ubaDropdownBtn.classList.toggle('is-current', isUba);
        }
        if (ubaDropdownLabel) {
            ubaDropdownLabel.textContent = (currentType === 'uba_about') ? 'UBA : About UBA' : 'UBA : Activities';
        }

        allSubnavMenuLinks.forEach(item => {
            item.classList.toggle('is-active', item.getAttribute('data-type') === currentType);
        });
    }

    function filterGrid() {
        const isWdcAbout = (currentType === 'wdc_about');
        const isUbaAbout = (currentType === 'uba_about');
        const isAbout = (isWdcAbout || isUbaAbout);

        if (wdcAboutSection) {
            wdcAboutSection.style.display = isWdcAbout ? '' : 'none';
        }
        if (ubaAboutSection) {
            ubaAboutSection.style.display = isUbaAbout ? '' : 'none';
        }
        if (toolbarStrip) {
            toolbarStrip.style.display = isAbout ? 'none' : '';
        }
        if (activitiesGrid) {
            activitiesGrid.style.display = isAbout ? 'none' : '';
        }

        if (isAbout) {
            const activeAbout = isWdcAbout ? wdcAboutSection : ubaAboutSection;
            if (window.setupActReveal && activeAbout) window.setupActReveal(activeAbout);
            return;
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const cardType = card.getAttribute('data-type');
            const cardYear = card.getAttribute('data-year');
            const typeMatch = (currentType === 'all' || cardType === currentType);
            const yearMatch = (currentYear === 'ALL' || cardYear === currentYear);

            if (typeMatch && yearMatch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countNum) countNum.textContent = visibleCount;
        if (emptyState) emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';

        if (window.setupActReveal) window.setupActReveal(document);
    }

    function updateHeroContent() {
        if (currentType === 'uba_about') {
            if (heroKicker) heroKicker.textContent = 'COMMUNITY ENGAGEMENT & RURAL DEVELOPMENT';
            if (heroTitle) heroTitle.textContent = 'About Unnat Bharat Abhiyan (UBA)';
            if (heroDesc) heroDesc.textContent = 'Flagship programme of the Ministry of Human Resource Development connecting higher educational institutions with rural India.';
        } else if (currentType === 'uba') {
            if (heroKicker) heroKicker.textContent = 'COMMUNITY ENGAGEMENT & RURAL DEVELOPMENT';
            if (heroTitle) heroTitle.textContent = 'Unnat Bharat Abhiyan (UBA) Activities';
            if (heroDesc) heroDesc.textContent = 'Connecting institutional engineering knowledge with rural community challenges through baseline surveys, sanitation drives, and renewable energy adoption in adopted villages.';
        } else if (currentType === 'wdc_about') {
            if (heroKicker) heroKicker.textContent = 'WOMEN EMPOWERMENT & GENDER EQUITY';
            if (heroTitle) heroTitle.textContent = 'About Women Development Cell (WDC)';
            if (heroDesc) heroDesc.textContent = 'Formed in congruence with UGC and GTU directives to empower women and maintain a dignified, congenial working environment.';
        } else {
            if (heroKicker) heroKicker.textContent = 'WOMEN EMPOWERMENT & GENDER EQUITY';
            if (heroTitle) heroTitle.textContent = 'Women Development Cell (WDC) Activities';
            if (heroDesc) heroDesc.textContent = 'Fostering gender equity, leadership excellence, self-defense empowerment, and holistic health awareness for female students, staff, and faculty.';
        }
    }

    function switchView(newType) {
        currentType = newType;
        syncNavActiveState();
        updateHeroContent();

        if (history.replaceState) {
            const params = new URLSearchParams(window.location.search);
            params.set('type', currentType);
            if (currentType !== 'wdc_about' && currentType !== 'uba_about' && currentYear !== 'ALL') {
                params.set('year', currentYear);
            } else {
                params.delete('year');
            }
            window.history.replaceState({}, '', window.location.pathname + '?' + params.toString());
        }
        filterGrid();
    }

    allSubnavMenuLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetType = link.getAttribute('data-type') || 'wdc';
            closeAllDropdownMenus();
            switchView(targetType);
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.act-subnav-dropdown') && !e.target.closest('.act-subnav-menu')) {
            closeAllDropdownMenus();
        }
    });

    window.addEventListener('scroll', () => closeAllDropdownMenus(), { passive: true });
    window.addEventListener('resize', () => closeAllDropdownMenus(), { passive: true });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllDropdownMenus();
    });

    // Year Dropdown toggle & selection
    if (yearDropdownTrigger && yearDropdownWrap && yearDropdownMenu) {
        yearDropdownTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            yearDropdownWrap.classList.toggle('is-open');
        });

        yearOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();
                currentYear = option.getAttribute('data-value') || 'ALL';
                yearSelectedLabel.textContent = option.textContent.trim();
                yearOptions.forEach(opt => opt.classList.remove('is-selected'));
                option.classList.add('is-selected');
                yearDropdownWrap.classList.remove('is-open');
                filterGrid();
            });
        });

        document.addEventListener('click', (e) => {
            if (!yearDropdownWrap.contains(e.target)) {
                yearDropdownWrap.classList.remove('is-open');
            }
        });
    }

    // Reset button
    const emptyResetBtn = document.getElementById('emptyResetBtn');
    if (emptyResetBtn) {
        emptyResetBtn.addEventListener('click', () => {
            currentYear = 'ALL';
            if (yearSelectedLabel) yearSelectedLabel.textContent = 'All Years';
            yearOptions.forEach(opt => opt.classList.toggle('is-selected', opt.getAttribute('data-value') === 'ALL'));
            filterGrid();
        });
    }

    // Initial run
    filterGrid();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

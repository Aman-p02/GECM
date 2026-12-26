<?php
/**
 * GEC MODASA - SSIP & DIC ACTIVITIES
 * Student Startup & Innovation Policy (SSIP) and Design Innovation Centre (DIC)
 * Follows GECM Institutional Design System (Matches Mandatory Disclosure & Central Library)
 */
$page_title = "SSIP & DIC Activities | Government Engineering College, Modasa";
$active_page = "ssip_dic_activities";
$root_path = "../";
$extra_css = "css/activities-hub.css";
$extra_js = "js/activities-hub.js";

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cell_activities_helper.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';

$pdo = getDBConnection();
$ssipFormsMap = gecmGetSsipDocuments($pdo);
$dicFormsMap = gecmGetDicDocuments($pdo);
$rootDir = realpath(__DIR__ . '/..') ?: (__DIR__ . '/..');

// Initial active tab (ssip, ssip_about, dic, or dic_about)
$selectedType = strtolower(trim($_GET['type'] ?? 'ssip'));
if ($selectedType === 'about') {
    $selectedType = 'ssip_about';
}
if (!in_array($selectedType, ['ssip', 'ssip_about', 'dic', 'dic_about', 'all'])) {
    $selectedType = 'ssip';
}

$isSsipMode = in_array($selectedType, ['ssip', 'ssip_about'], true);
$isDicMode = in_array($selectedType, ['dic', 'dic_about'], true);
$isAboutView = in_array($selectedType, ['ssip_about', 'dic_about'], true);
$selectedYear = trim($_GET['year'] ?? 'ALL');

$dicGoals = [
    'Promote Culture of Innovation and creative problem solving.',
    'Promote knowledge sharing and collaboration amongst industry, academia, Government institutes, research laboratories etc.',
    'To serve as a location for the industrial collaborators to encourage their new product development in the campus using in house facilities.',
    'To serve as a place that imparts design based education and practice systematic design through projects.',
    'To enhance interdisciplinary design focused innovation and creativity.',
    'To facilitate interdisciplinary design-focused education, research and entrepreneurial activities in order to create commercial opportunities and build partnerships between academics and industry.',
    'To promote, nurture and advance the culture of design and innovation in the country leading to significant contributions and breakthroughs impacting quality of human life.',
    'To create ecosystem facilitating students and faculty to take their innovative ideas from classrooms/labs to market people.',
    'To facilitate evolution of new models of academia-industry interactions as well as academia-social interactions and develop institutional network for innovations in the thematic areas.',
    'To promote innovations which are both inclusive and disruptive.',
    'To build a flagship programme in the areas of design and innovation which can be replicate in other institutes/universities in our country.',
    'To promote all forms of innovators in the complete value chain from the process to product, including innovation as a discipline itself.',
    'To promote increased interactions/collaborations with institutes/organizations world-wide working in the area of design and innovation.'
];

// SSIP Official Documents Metadata Hints (used when DB rows exist)
$ssipDocMetaHints = [
    'ssip_proposal_attachment_pdf' => [
        'subtitle' => 'Student proposal submission format (Word Document)',
        'pending_icon' => 'fa-file-word',
        'pending_badge' => 'Word Pending'
    ],
    'ssip_comparative_statement_pdf' => [
        'subtitle' => 'Procurement & budget comparative sheet (Word Document)',
        'pending_icon' => 'fa-file-word',
        'pending_badge' => 'Word Pending'
    ],
    'ssip_poc_1_0_pdf' => [
        'subtitle' => 'Proof of Concept projects approved under SSIP 1.0',
        'pending_icon' => 'fa-file-excel',
        'pending_badge' => 'File Pending'
    ],
    'ssip_poc_2_0_pdf' => [
        'subtitle' => 'Proof of Concept projects approved under SSIP 2.0',
        'pending_icon' => 'fa-file-excel',
        'pending_badge' => 'File Pending'
    ],
    'ssip_soic_list_pdf' => [
        'subtitle' => 'Approved Student Open Innovation Challenge projects',
        'pending_icon' => 'fa-file-excel',
        'pending_badge' => 'File Pending'
    ]
];

$ssipApplyDocs = [
    'ssip_presentation_pdf' => [
        'title' => 'SSIP Presentation GEC-Modasa',
        'subtitle' => 'Program guidelines & presentation deck',
        'url' => 'https://drive.google.com/file/d/1PhkiyTD6nNkHW5MujCvhc-S7jKxhviFU/view'
    ]
];

$ssipListDocs = [];
foreach ($ssipFormsMap as $docKey => $docRow) {
    $sec = (string)($docRow['section_name'] ?? '');
    $hint = $ssipDocMetaHints[$docKey] ?? null;
    $itemMeta = [
        'title' => (string)($docRow['form_title'] ?? 'SSIP Document'),
        'subtitle' => $hint['subtitle'] ?? (($sec === 'SSIP Cell (How to Apply)') ? 'SSIP student application resource' : 'Approved list under GECM-SSIP-Cell'),
        'pending_icon' => $hint['pending_icon'] ?? (($sec === 'SSIP Cell (How to Apply)') ? 'fa-file-word' : 'fa-file-excel'),
        'pending_badge' => $hint['pending_badge'] ?? 'File Pending'
    ];
    if ($sec === 'SSIP Cell (How to Apply)') {
        $ssipApplyDocs[$docKey] = $itemMeta;
    } else {
        $ssipListDocs[$docKey] = $itemMeta;
    }
}

// Fetch SSIP and DIC activities
$allActivities = getCombinedCellActivities(['ssip', 'dic'], $pdo);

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

    <!-- Horizontal Sub-Navbar (SSIP Dropdown + DIC Activities) -->
    <nav class="act-subnav-bar" aria-label="Initiatives Navigation">
        <div class="act-subnav-wrap">
            <ul class="act-subnav-list" role="tablist">
                <li class="act-subnav-item act-subnav-dropdown <?= $isSsipMode ? 'is-current' : '' ?>" id="ssipDropdownItem">
                    <button type="button"
                            class="act-subnav-link act-subnav-dropdown-toggle <?= $isSsipMode ? 'active is-current' : '' ?>"
                            id="tabSsipDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="ssipDropdownMenu">
                        <span id="ssipDropdownLabel"><?= ($selectedType === 'ssip_about') ? 'SSIP : About Cell' : 'SSIP : Activities' ?></span>
                        <i class="fas fa-chevron-down act-subnav-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="act-subnav-menu" id="ssipDropdownMenu" role="menu" aria-label="SSIP Sections">
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'ssip_about') ? 'is-active' : '' ?>"
                                data-type="ssip_about"
                                id="tabSsipAbout"
                                role="menuitem">
                            <span>About GECM-SSIP-Cell</span>
                        </button>
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'ssip') ? 'is-active' : '' ?>"
                                data-type="ssip"
                                id="tabSsip"
                                role="menuitem">
                            <span>SSIP Activities</span>
                        </button>
                    </div>
                </li>
                <li class="act-subnav-item act-subnav-dropdown <?= $isDicMode ? 'is-current' : '' ?>" id="dicDropdownItem">
                    <button type="button"
                            class="act-subnav-link act-subnav-dropdown-toggle <?= $isDicMode ? 'active is-current' : '' ?>"
                            id="tabDicDropdownBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="dicDropdownMenu">
                        <span id="dicDropdownLabel"><?= ($selectedType === 'dic_about') ? 'DIC : About DIC' : 'DIC : Activities' ?></span>
                        <i class="fas fa-chevron-down act-subnav-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="act-subnav-menu" id="dicDropdownMenu" role="menu" aria-label="DIC Sections">
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'dic_about') ? 'is-active' : '' ?>"
                                data-type="dic_about"
                                id="tabDicAbout"
                                role="menuitem">
                            <span>About DIC</span>
                        </button>
                        <button type="button"
                                class="act-subnav-menu-link <?= ($selectedType === 'dic') ? 'is-active' : '' ?>"
                                data-type="dic"
                                id="tabDic"
                                role="menuitem">
                            <span>DIC Activities</span>
                        </button>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Hero Banner -->
    <header class="act-hero">
        <div class="act-hero-inner act-reveal">
            <span class="act-kicker" id="heroKicker"><?= $isDicMode ? 'DESIGN INNOVATION CENTRE' : 'STUDENT STARTUP &amp; INNOVATION POLICY' ?></span>
            <h1 class="act-heading" id="heroTitle" style="margin-bottom: 0;"><?= ($selectedType === 'dic_about') ? 'About Design Innovation Centre (DIC)' : (($selectedType === 'dic') ? 'DIC Activities' : (($selectedType === 'ssip_about') ? 'About GECM-SSIP-Cell' : 'SSIP Activities')) ?></h1>
            <p class="act-lead" id="heroDesc" style="margin-top: 12px;">
                <?= ($selectedType === 'dic_about')
                    ? 'Design Innovation Centre spoke at Government Engineering College, Modasa in collaboration with Gujarat Technological University (GTU) as the hub.'
                    : (($selectedType === 'dic')
                        ? 'Promoting design thinking, rapid 3D prototyping, CAD/CAM fabrication, and frugal engineering solutions for regional industrial challenges.'
                        : (($selectedType === 'ssip_about')
                            ? 'Incubation hub at Government Engineering College, Modasa nurturing student innovations, patent filing, tinkering lab prototyping, and early-stage startups.'
                            : 'Empowering student engineers through innovation bootcamps, prototype grants, patent filing support, and startup mentorship under SSIP 2.0.')) ?>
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

        <!-- About GECM-SSIP-Cell Section (Toggled via SSIP Dropdown -> About GECM-SSIP-Cell) -->
        <section class="ssip-about-section" id="ssipAboutSection" style="<?= ($selectedType === 'ssip_about') ? '' : 'display: none;' ?>" aria-label="About GECM-SSIP-Cell">

            <!-- About Cell Overview Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-rocket" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">INCUBATION HUB</span>
                            <h2 class="ssip-about-title">About GECM-SSIP-Cell</h2>
                        </div>
                    </div>
                    <span class="ssip-grant-badge">INR 1.2 Crore SSIP Grant</span>
                </div>

                <div class="ssip-about-prose">
                    <p>
                        GECM-SSIP-cell is an incubation hub that nurtures innovations and startups under the scheme of Student Start up &amp; Innovation policy, initiated by Government of Gujarat. GECM received funding of INR 1.2 crore from Education Department, Government of Gujarat under SSIP Policy.
                    </p>
                    <p>
                        The vision of the GECM-SSIP-cell is to provide adequate incubation facilities viz. to provide awareness, mentorship, sponsorship and hand holding till startup.
                    </p>
                    <p>
                        The cell regularly organizes awareness/motivation/skill enhancing programs by faculty members and experts for sowing seeds of innovating and domain knowledge dissemination. The cell also supports patent filing and legal assistance.
                    </p>
                    <p>
                        The students of the institute are exposed to the experts, mentors, investors and advisors by supporting their participation in the university and state level events, symposia, competitions.
                    </p>
                    <p>
                        The Cell also has co-working environment as a tinkering lab to facilitate experimenting and prototyping of the innovative ideas of the students.
                    </p>
                </div>

                <div class="ssip-pillars-row">
                    <span class="ssip-pillar-chip"><i class="fas fa-seedling" aria-hidden="true"></i> Awareness &amp; Mentorship</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-file-signature" aria-hidden="true"></i> Patent &amp; Legal Assistance</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-tools" aria-hidden="true"></i> Tinkering Lab &amp; Co-Working</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-users" aria-hidden="true"></i> Investors &amp; State Events</span>
                </div>
            </div>

            <!-- Goals Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">OBJECTIVES &amp; VISION</span>
                            <h2 class="ssip-about-title">GECM-SSIP-Cell Goals</h2>
                        </div>
                    </div>
                </div>

                <div class="ssip-goals-grid">
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num">01</span>
                        <p class="ssip-goal-text">To establish throbbing co-working space for collaborative and project based learning at the premises.</p>
                    </div>
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num">02</span>
                        <p class="ssip-goal-text">To provide incubating facilities to nurture innovative ideas into a startup.</p>
                    </div>
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num">03</span>
                        <p class="ssip-goal-text">To provide networking platform for frequent interactive programs with the resource persons.</p>
                    </div>
                    <div class="ssip-goal-item">
                        <span class="ssip-goal-num">04</span>
                        <p class="ssip-goal-text">To set up an ecosystem to mentor and nurture early entrepreneurs.</p>
                    </div>
                </div>
            </div>

            <!-- Application Guidelines & Official PoC Lists Grid -->
            <?php
            $renderCellDocItem = static function (string $docKey, array $docMeta, array $formsMap, string $adminCategoryLabel = 'SSIP') use ($rootDir, $root_path): void {
                $directUrl = $docMeta['url'] ?? null;
                if ($directUrl) {
                    $resolved = ['href' => $directUrl, 'icon' => 'fa-file-powerpoint'];
                } else {
                    $resolved = gecmResolveStudentDocument($formsMap, $docKey, $rootDir, $root_path);
                }

                if ($resolved): ?>
                    <a href="<?= htmlspecialchars($resolved['href']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ssip-doc-link">
                        <span class="ssip-doc-icon"><i class="fas <?= htmlspecialchars($resolved['icon']) ?>" aria-hidden="true"></i></span>
                        <span class="ssip-doc-info">
                            <span class="ssip-doc-title"><?= htmlspecialchars($docMeta['title']) ?></span>
                            <span class="ssip-doc-sub"><?= htmlspecialchars($docMeta['subtitle']) ?></span>
                        </span>
                        <span class="ssip-doc-action">Open</span>
                    </a>
                <?php else:
                    $pendingIcon = $docMeta['pending_icon'] ?? 'fa-file-alt';
                    $pendingBadge = $docMeta['pending_badge'] ?? 'Document Pending';
                ?>
                    <div class="ssip-doc-link is-pending" title="Upload Word / Excel / PDF file or Google Doc link from Admin Panel -> Cell Activities (<?= htmlspecialchars($adminCategoryLabel) ?>)">
                        <span class="ssip-doc-icon"><i class="fas <?= htmlspecialchars($pendingIcon) ?>" aria-hidden="true"></i></span>
                        <span class="ssip-doc-info">
                            <span class="ssip-doc-title"><?= htmlspecialchars($docMeta['title']) ?></span>
                            <span class="ssip-doc-sub"><?= htmlspecialchars($docMeta['subtitle']) ?></span>
                        </span>
                        <span class="ssip-doc-pending-badge"><?= htmlspecialchars($pendingBadge) ?></span>
                    </div>
                <?php endif;
            };
            ?>
            <div class="ssip-docs-grid">
                <div class="ssip-about-card act-reveal">
                    <div class="ssip-about-card-head">
                        <div class="ssip-about-head-left">
                            <span class="ssip-about-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                            <div>
                                <span class="ssip-about-kicker">APPLICATION GUIDELINES</span>
                                <h2 class="ssip-about-title">How Students Can Apply for SSIP</h2>
                            </div>
                        </div>
                    </div>

                    <div class="ssip-doc-list">
                        <?php foreach ($ssipApplyDocs as $docKey => $docMeta) { $renderCellDocItem($docKey, $docMeta, $ssipFormsMap, 'SSIP'); } ?>
                    </div>
                </div>

                <div class="ssip-about-card act-reveal">
                    <div class="ssip-about-card-head">
                        <div class="ssip-about-head-left">
                            <span class="ssip-about-icon"><i class="fas fa-award" aria-hidden="true"></i></span>
                            <div>
                                <span class="ssip-about-kicker">APPROVED PROJECTS</span>
                                <h2 class="ssip-about-title">Approved PoCs &amp; SOIC Lists</h2>
                            </div>
                        </div>
                    </div>

                    <div class="ssip-doc-list">
                        <?php foreach ($ssipListDocs as $docKey => $docMeta) { $renderCellDocItem($docKey, $docMeta, $ssipFormsMap, 'SSIP'); } ?>
                    </div>
                </div>
            </div>

        </section>

        <!-- About DIC Section (Toggled via DIC Dropdown -> About DIC) -->
        <section class="ssip-about-section" id="dicAboutSection" style="<?= ($selectedType === 'dic_about') ? '' : 'display: none;' ?>" aria-label="About Design Innovation Centre">

            <!-- About DIC & MoU Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-drafting-compass" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">MHRD DESIGN INNOVATION INITIATIVE</span>
                            <h2 class="ssip-about-title">About Design Innovation Centre (GTU Hub &amp; GECM Spoke)</h2>
                        </div>
                    </div>
                    <span class="ssip-grant-badge">GTU - GECM Collaboration</span>
                </div>

                <?php if (!empty($dicFormsMap)): ?>
                <div class="ssip-doc-list" style="margin-bottom: 20px;">
                    <?php foreach ($dicFormsMap as $dKey => $dRow):
                        $renderCellDocItem($dKey, [
                            'title' => (string)($dRow['form_title'] ?? 'DIC MoU Document'),
                            'subtitle' => ($dKey === 'dic_gtu_gecm_mou')
                                ? 'Official Memorandum of Understanding document for Design Innovation Centre Spoke'
                                : 'Official MoU / Document under Design Innovation Centre (DIC)',
                            'pending_icon' => 'fa-file-contract',
                            'pending_badge' => 'File Pending'
                        ], $dicFormsMap, 'DIC');
                    endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="ssip-about-prose">
                    <p>
                        Design-centred innovation is a force multiplier that help the country move-up the value chain, making Indian industry globally competitive. In this context, Ministry of Human Resource Development processes to launch a Nation initiative for design innovation in the twelfth plan. Under this initiative, 20 new design Innovation Centres (DIC), one open design school (ODS) and a National Design Innovation Network (NDIN), linking together all this schools would be set up. Being the most innovative and largest university of India among all the affiliating type of University, Gujarat Technological University (GTU), Ahmedabad, Gujarat, India tries to cope up with all the largest trends in Design and Innovation, Entrepreneurship and technological advancement. Also GTU is always striving for shaping a better future for its students by putting astonishing efforts to make its education system excellent enough so that students and ultimately whole society would benefit. In the light of above facts GTU is proposing a Design Innovation Centre with collaboration of Government Engineering College, Modasa as one Spoke and GTU as a hub.
                    </p>
                    <p>
                        Government Engineering College, Modasa was established in 1984 under the Commissionerate of Technical Education, Gujarat State, Gandhinagar in North Gujarat region with a view of strengthening the industrial development. Students of GEC Modasa are well accepted in different fields i.e. Industries, Academic and for higher studies within and outside the country. Each department has well established laboratories, computer centre and has well qualified staff.
                    </p>
                </div>

                <div class="ssip-pillars-row">
                    <span class="ssip-pillar-chip"><i class="fas fa-project-diagram" aria-hidden="true"></i> GTU Hub &amp; GECM Spoke</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-cogs" aria-hidden="true"></i> Design-Based Education</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-handshake" aria-hidden="true"></i> Academia-Industry Collaboration</span>
                    <span class="ssip-pillar-chip"><i class="fas fa-globe" aria-hidden="true"></i> National Design Innovation Network</span>
                </div>
            </div>

            <!-- Purpose of Setting Up DIC Spoke Card -->
            <div class="ssip-about-card act-reveal">
                <div class="ssip-about-card-head">
                    <div class="ssip-about-head-left">
                        <span class="ssip-about-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                        <div>
                            <span class="ssip-about-kicker">MAIN PURPOSE &amp; OBJECTIVES</span>
                            <h2 class="ssip-about-title">Purpose of Design Innovation Centre Spoke at GEC Modasa</h2>
                        </div>
                    </div>
                    <span class="ssip-grant-badge"><?= count($dicGoals) ?> Core Objectives</span>
                </div>

                <div class="ssip-goals-grid">
                    <?php foreach ($dicGoals as $gIdx => $gText): ?>
                        <div class="ssip-goal-item">
                            <span class="ssip-goal-num"><?= str_pad((string)($gIdx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <p class="ssip-goal-text"><?= htmlspecialchars($gText) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </section>

        <!-- Activities Grid Container -->
        <div class="act-grid" id="activitiesGrid" style="<?= $isAboutView ? 'display: none;' : '' ?>">
            <?php foreach ($allActivities as $act):
                $cat = strtolower(trim($act['category'] ?? 'ssip'));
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
            <div class="act-empty-state" id="emptyState" style="<?= empty($allActivities) ? 'display: block;' : 'display: none;' ?>">
                <i class="fas fa-calendar-times act-empty-icon"></i>
                <h4 class="act-empty-title">No Activities Found</h4>
                <p class="act-empty-desc" id="emptyStateDesc"><?= empty($allActivities) ? 'No activities have been added yet.' : 'No activities match the selected initiative and year filter.' ?></p>
                <button type="button" class="btn btn-primary" id="emptyResetBtn" style="margin-top: 16px; padding: 8px 22px; font-size: 0.86rem; border-radius: 9999px;<?= empty($allActivities) ? ' display: none;' : '' ?>">
                    <i class="fas fa-undo"></i> Show All Activities
                </button>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Dynamic Filter by Type (SSIP Dropdown & DIC Dropdown) and Year
    const ssipDropdownItem = document.getElementById('ssipDropdownItem');
    const ssipDropdownBtn = document.getElementById('tabSsipDropdownBtn');
    const ssipDropdownMenu = document.getElementById('ssipDropdownMenu');
    const ssipDropdownLabel = document.getElementById('ssipDropdownLabel');

    const dicDropdownItem = document.getElementById('dicDropdownItem');
    const dicDropdownBtn = document.getElementById('tabDicDropdownBtn');
    const dicDropdownMenu = document.getElementById('dicDropdownMenu');
    const dicDropdownLabel = document.getElementById('dicDropdownLabel');

    const allSubnavMenuLinks = Array.from(document.querySelectorAll('.act-subnav-menu-link'));

    const toolbarStrip = document.getElementById('actToolbarStrip');
    const activitiesGrid = document.getElementById('activitiesGrid');
    const ssipAboutSection = document.getElementById('ssipAboutSection');
    const dicAboutSection = document.getElementById('dicAboutSection');

    const cards = Array.from(document.querySelectorAll('#activitiesGrid .act-card'));
    const countNum = document.getElementById('countNum');
    const emptyState = document.getElementById('emptyState');
    const heroKicker = document.getElementById('heroKicker');
    const heroTitle = document.getElementById('heroTitle');
    const heroDesc = document.getElementById('heroDesc');

    const yearDropdownWrap = document.getElementById('yearDropdownWrap');
    const yearDropdownTrigger = document.getElementById('yearDropdownTrigger');
    const yearDropdownMenu = document.getElementById('yearDropdownMenu');
    const yearSelectedLabel = document.getElementById('yearSelectedLabel');
    const yearOptions = Array.from(document.querySelectorAll('#yearDropdownMenu .custom-select-option'));

    let currentType = '<?= $selectedType ?>';
    let currentYear = '<?= $selectedYear ?>';

    const dropdownControllers = [];

    function closeAllDropdownMenus(exceptItem = null) {
        dropdownControllers.forEach(ctrl => {
            if (exceptItem && ctrl.item === exceptItem) return;
            ctrl.close();
        });
    }

    function bindSubnavDropdown(item, btn, menu) {
        if (!item || !btn || !menu) return;

        function positionMenu() {
            const rect = btn.getBoundingClientRect();
            menu.style.top = Math.round(rect.bottom + 2) + 'px';
            const menuW = menu.offsetWidth || 230;
            let left = Math.round(rect.left);
            if (left + menuW > window.innerWidth - 12) {
                left = Math.max(12, window.innerWidth - menuW - 12);
            }
            menu.style.left = Math.max(12, left) + 'px';
        }

        function openMenu() {
            closeAllDropdownMenus(item);
            if (menu.parentElement !== document.body) {
                document.body.appendChild(menu);
            }
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            menu.classList.add('is-open');
            positionMenu();
        }

        function closeMenu() {
            item.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            menu.classList.remove('is-open');
            if (menu.parentElement !== item) {
                item.appendChild(menu);
            }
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

    bindSubnavDropdown(ssipDropdownItem, ssipDropdownBtn, ssipDropdownMenu);
    bindSubnavDropdown(dicDropdownItem, dicDropdownBtn, dicDropdownMenu);

    function syncNavActiveState() {
        const isSsip = (currentType === 'ssip' || currentType === 'ssip_about');
        const isDic = (currentType === 'dic' || currentType === 'dic_about');

        if (ssipDropdownItem) ssipDropdownItem.classList.toggle('is-current', isSsip);
        if (ssipDropdownBtn) {
            ssipDropdownBtn.classList.toggle('active', isSsip);
            ssipDropdownBtn.classList.toggle('is-current', isSsip);
        }
        if (ssipDropdownLabel) {
            ssipDropdownLabel.textContent = (currentType === 'ssip_about') ? 'SSIP : About Cell' : 'SSIP : Activities';
        }

        if (dicDropdownItem) dicDropdownItem.classList.toggle('is-current', isDic);
        if (dicDropdownBtn) {
            dicDropdownBtn.classList.toggle('active', isDic);
            dicDropdownBtn.classList.toggle('is-current', isDic);
        }
        if (dicDropdownLabel) {
            dicDropdownLabel.textContent = (currentType === 'dic_about') ? 'DIC : About DIC' : 'DIC : Activities';
        }

        allSubnavMenuLinks.forEach(item => {
            item.classList.toggle('is-active', item.getAttribute('data-type') === currentType);
        });
    }

    function filterGrid() {
        const isSsipAbout = (currentType === 'ssip_about');
        const isDicAbout = (currentType === 'dic_about');
        const isAbout = (isSsipAbout || isDicAbout);

        if (ssipAboutSection) {
            ssipAboutSection.style.display = isSsipAbout ? '' : 'none';
        }
        if (dicAboutSection) {
            dicAboutSection.style.display = isDicAbout ? '' : 'none';
        }
        if (toolbarStrip) {
            toolbarStrip.style.display = isAbout ? 'none' : '';
        }
        if (activitiesGrid) {
            activitiesGrid.style.display = isAbout ? 'none' : '';
        }

        if (isAbout) {
            const activeAbout = isSsipAbout ? ssipAboutSection : dicAboutSection;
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
        if (currentType === 'dic_about') {
            if (heroKicker) heroKicker.textContent = 'DESIGN INNOVATION CENTRE';
            if (heroTitle) heroTitle.textContent = 'About Design Innovation Centre (DIC)';
            if (heroDesc) heroDesc.textContent = 'Design Innovation Centre spoke at Government Engineering College, Modasa in collaboration with Gujarat Technological University (GTU) as the hub.';
        } else if (currentType === 'dic') {
            if (heroKicker) heroKicker.textContent = 'DESIGN INNOVATION CENTRE';
            if (heroTitle) heroTitle.textContent = 'DIC Activities';
            if (heroDesc) heroDesc.textContent = 'Promoting design thinking, rapid 3D prototyping, CAD/CAM fabrication, and frugal engineering solutions for regional industrial challenges.';
        } else if (currentType === 'ssip_about') {
            if (heroKicker) heroKicker.textContent = 'STUDENT STARTUP & INNOVATION POLICY';
            if (heroTitle) heroTitle.textContent = 'About GECM-SSIP-Cell';
            if (heroDesc) heroDesc.textContent = 'Incubation hub at Government Engineering College, Modasa nurturing student innovations, patent filing, tinkering lab prototyping, and early-stage startups.';
        } else {
            if (heroKicker) heroKicker.textContent = 'STUDENT STARTUP & INNOVATION POLICY';
            if (heroTitle) heroTitle.textContent = 'SSIP Activities';
            if (heroDesc) heroDesc.textContent = 'Empowering student engineers through innovation bootcamps, prototype grants, patent filing support, and startup mentorship under SSIP 2.0.';
        }
    }

    function switchView(newType) {
        currentType = newType;
        syncNavActiveState();
        updateHeroContent();

        if (history.replaceState) {
            const params = new URLSearchParams(window.location.search);
            params.set('type', currentType);
            if (currentType !== 'ssip_about' && currentType !== 'dic_about' && currentYear !== 'ALL') {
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
            const targetType = link.getAttribute('data-type') || 'ssip';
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

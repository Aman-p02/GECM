<?php
/**
 * GEC MODASA - TECHNOPRENEUR CLUB
 * Student Technical & Entrepreneurship Club
 * Features Two Tabs: "About Club" & "Activities" (similar to Mandatory Disclosure / SSIP)
 * Follows GECM Institutional Activities Hub Design System & synced with Admin Panel
 */
$page_title = "Technopreneur Club | Government Engineering College, Modasa";
$active_page = "technopreneur_club";
$root_path = "../";
$extra_css = "css/activities-hub.css";
$extra_js = "js/activities-hub.js";

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cell_activities_helper.php';

$pdo = getDBConnection();
if ($pdo) {
    initCellActivitiesTable($pdo);
}

$selectedTab = strtolower(trim($_GET['tab'] ?? 'about'));
if (!in_array($selectedTab, ['about', 'activities'])) {
    $selectedTab = 'about';
}

$selectedYear = trim($_GET['year'] ?? 'ALL');

// Fetch Technopreneur Club activities
$activities = getCellActivities('technopreneur_club', $pdo);

// Fetch Technopreneur Club Team & Mentors (dynamically from DB with fallback)
$convenerList = getTechnopreneurTeam('convener', $pdo);
$convener = !empty($convenerList) ? $convenerList[0] : [
    'name' => 'Dr. H. R. Patel',
    'designation_or_role' => 'Assistant Professor',
    'department' => 'Information Technology Department'
];
$facultyCoordinators = getTechnopreneurTeam('faculty_coordinator', $pdo);
$studentLeadership = getTechnopreneurTeam('student_leadership', $pdo);
$advisoryBoard = getTechnopreneurTeam('advisory_board', $pdo);

// Fail-safe fallbacks if DB returns empty
if (empty($facultyCoordinators)) {
    $allFallback = getTechnopreneurTeamFallbackData();
    $facultyCoordinators = array_values(array_filter($allFallback, function($m) {
        return ($m['group_type'] === 'faculty_coordinator');
    }));
}
if (empty($studentLeadership)) {
    $allFallback = getTechnopreneurTeamFallbackData();
    $studentLeadership = array_values(array_filter($allFallback, function($m) {
        return ($m['group_type'] === 'student_leadership');
    }));
}
if (empty($advisoryBoard)) {
    $allFallback = getTechnopreneurTeamFallbackData();
    $advisoryBoard = array_values(array_filter($allFallback, function($m) {
        return ($m['group_type'] === 'advisory_board');
    }));
}

// Group faculty coordinators by department while preserving order
$facultyByDept = [];
foreach ($facultyCoordinators as $fac) {
    $dept = !empty($fac['department']) ? trim($fac['department']) : 'Faculty Coordinators';
    if (!isset($facultyByDept[$dept])) {
        $facultyByDept[$dept] = [];
    }
    $facultyByDept[$dept][] = $fac;
}

// Collect available years
$availableYears = [];
foreach ($activities as $act) {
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

    <!-- Top Horizontal Sub-Navbar (Matches Mandatory Disclosure & SSIP) -->
    <nav class="act-subnav-bar" aria-label="Technopreneur Club Navigation">
        <div class="act-subnav-wrap">
            <ul class="act-subnav-list" role="tablist">
                <li class="act-subnav-item">
                    <button type="button" 
                            class="act-subnav-link <?= ($selectedTab === 'about') ? 'active is-current' : '' ?>" 
                            data-tab="about" 
                            role="tab" 
                            aria-selected="<?= ($selectedTab === 'about') ? 'true' : 'false' ?>" 
                            id="tabAboutClub">
                        <span>About Club</span>
                    </button>
                </li>
                <li class="act-subnav-item">
                    <button type="button" 
                            class="act-subnav-link <?= ($selectedTab === 'activities') ? 'active is-current' : '' ?>" 
                            data-tab="activities" 
                            role="tab" 
                            aria-selected="<?= ($selectedTab === 'activities') ? 'true' : 'false' ?>" 
                            id="tabActivities">
                        <span>Activities</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Hero Banner -->
    <header class="act-hero">
        <div class="act-hero-inner act-reveal">
            <span class="act-kicker" id="heroKicker">
                <?= ($selectedTab === 'activities') ? 'STUDENT STARTUP &amp; VENTURE INITIATIVES' : 'STUDENT INNOVATION &amp; STARTUP ECOSYSTEM' ?>
            </span>
            <h1 class="act-heading" id="heroHeading" style="margin-bottom: 0;">
                <?= ($selectedTab === 'activities') ? 'Technopreneur Club Activities' : 'Technopreneur Club' ?>
            </h1>
            <p class="act-lead" id="heroLead" style="margin-top: 12px;">
                <?= ($selectedTab === 'activities') 
                    ? 'Official portfolio of technical hackathons, venture pitch competitions, innovation bootcamps, and founder masterclasses organized by Technopreneur Club, GEC Modasa.' 
                    : 'Fostering entrepreneurial mindsets, technical innovation, venture pitch competitions, and alumni founder mentorship sprints for aspiring engineers at GEC Modasa.' ?>
            </p>
        </div>
    </header>

    <!-- =========================================================================
         TAB 1: ABOUT CLUB PANEL
         ========================================================================= -->
    <section id="panelAboutClub" class="club-tab-panel <?= ($selectedTab === 'about') ? 'is-active' : '' ?>">
        <div class="act-container" style="margin-top: 24px;">
            
            <!-- Official Motto Card -->
            <div class="club-tagline-box">
                <span class="club-section-kicker">OFFICIAL MOTTO</span>
                <div class="club-tagline-text">Innovate &bull; Inspire &bull; Lead</div>
                <div class="club-tagline-sub">Government Engineering College, Modasa</div>
            </div>

            <!-- About the Club Narrative (5 Official Paragraphs) -->
            <div class="club-narrative-card">
                <div class="club-section-title-wrap">
                    <span class="club-section-kicker">OVERVIEW &amp; PHILOSOPHY</span>
                    <h2 class="club-section-heading">About the Club</h2>
                </div>

                <div class="club-narrative-body">
                    <p>The <strong>Technopreneur Club</strong> at Government Engineering College, Modasa, is a premier student-led initiative that unites talented individuals from all academic departments under one collaborative platform.</p>
                    <p>The term <strong>&ldquo;Technopreneur&rdquo;</strong> is a fusion of <strong>&ldquo;Technology&rdquo;</strong> and <strong>&ldquo;Entrepreneur&rdquo;</strong>, reflecting the club&rsquo;s core philosophy of nurturing technically skilled individuals with an entrepreneurial mindset.</p>
                    <p>Evolving from its origins in the Computer Engineering and Information Technology departments, the club has grown into a multidisciplinary ecosystem where innovation, leadership, and learning thrive together.</p>
                    <p>What sets the Technopreneur Club apart is its strong sense of community, functioning not just as a team, but as a family, where students and faculty work hand in hand to support, inspire, and elevate one another.</p>
                    <p>With a focus on holistic development, the club actively cultivates technical expertise, creative thinking, and essential soft skills. Guided by dedicated mentors and driven by student passion, the club transforms ideas into action and challenges into opportunities.</p>
                </div>
            </div>

            <!-- Team Details Section -->
            <div class="club-team-section">
                <div class="club-section-title-wrap">
                    <span class="club-section-kicker">GOVERNANCE &amp; COMMITTEE</span>
                    <h2 class="club-section-heading">Team Details</h2>
                </div>

                <!-- 1. Convener Featured Card -->
                <div class="convener-featured-card">
                    <div class="convener-card-inner">
                        <div class="convener-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="convener-info">
                            <span class="convener-kicker">Club Convener</span>
                            <h3 class="convener-name"><?= htmlspecialchars($convener['name'] ?? 'Dr. H. R. Patel') ?></h3>
                            <p class="convener-role">
                                <span class="role-highlight"><?= htmlspecialchars($convener['designation_or_role'] ?? 'Assistant Professor') ?></span>
                                <?php if (!empty($convener['department'])): ?>
                                    &bull; <span class="dept-text"><?= htmlspecialchars($convener['department']) ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="convener-meta">Government Engineering College, Modasa</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Faculty Coordinators Grouped by Department -->
                <div class="team-subgroup-wrap">
                    <div class="team-subgroup-header">
                        <h3 class="team-subgroup-title">
                            <i class="fas fa-chalkboard-user"></i> Faculty Coordinators
                        </h3>
                        <span class="team-count-pill"><?= count($facultyCoordinators) ?> Faculty Mentors</span>
                    </div>

                    <div class="faculty-dept-grid">
                        <?php foreach ($facultyByDept as $deptName => $facultyList): ?>
                            <div class="faculty-dept-card">
                                <div class="dept-card-header">
                                    <div class="dept-card-icon"><i class="fas fa-graduation-cap"></i></div>
                                    <h4 class="dept-card-title"><?= htmlspecialchars($deptName) ?></h4>
                                </div>
                                <ul class="dept-faculty-list">
                                    <?php foreach ($facultyList as $fac): ?>
                                        <li class="dept-faculty-item">
                                            <i class="fas fa-user-check"></i>
                                            <span class="faculty-item-name"><?= htmlspecialchars($fac['name']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 3. Student Leadership -->
                <div class="team-subgroup-wrap">
                    <div class="team-subgroup-header">
                        <h3 class="team-subgroup-title">
                            <i class="fas fa-users-gear"></i> Student Leadership
                        </h3>
                        <span class="team-count-pill"><?= count($studentLeadership) ?> Office Bearers</span>
                    </div>

                    <div class="student-leadership-grid">
                        <?php foreach ($studentLeadership as $leader): 
                            $role = trim($leader['designation_or_role'] ?? 'Leader');
                            $isPresident = (stripos($role, 'President') !== false && stripos($role, 'Vice') === false);
                            $isVP = (stripos($role, 'Vice') !== false);
                            $badgeClass = $isPresident ? 'badge-president' : ($isVP ? 'badge-vp' : 'badge-secretary');
                        ?>
                            <div class="student-leader-card">
                                <div class="leader-card-top">
                                    <div class="leader-avatar">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <span class="leader-role-badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($role) ?>
                                    </span>
                                </div>
                                <h4 class="leader-name"><?= htmlspecialchars($leader['name']) ?></h4>
                                <p class="leader-dept"><?= htmlspecialchars($leader['department'] ?? 'GEC Modasa') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 4. Advisory Board -->
                <div class="team-subgroup-wrap">
                    <div class="team-subgroup-header">
                        <h3 class="team-subgroup-title">
                            <i class="fas fa-handshake-angle"></i> Advisory Board
                        </h3>
                        <span class="team-count-pill"><?= count($advisoryBoard) ?> Student Advisors</span>
                    </div>

                    <div class="advisory-board-grid">
                        <?php foreach ($advisoryBoard as $adv): ?>
                            <div class="advisory-member-card">
                                <div class="advisory-avatar">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <div class="advisory-content">
                                    <h4 class="advisory-name"><?= htmlspecialchars($adv['name']) ?></h4>
                                    <p class="advisory-dept"><?= htmlspecialchars($adv['department'] ?? 'GEC Modasa') ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 5. Contact Details Card -->
                <div class="team-subgroup-wrap">
                    <div class="club-contact-card">
                        <div class="contact-card-header">
                            <div class="contact-header-icon"><i class="fas fa-paper-plane"></i></div>
                            <div>
                                <h3 class="contact-card-title">Contact Details &amp; Connect With Us</h3>
                                <p class="contact-card-sub">Reach out to the Technopreneur Club for student partnerships, event collaborations, or mentorship.</p>
                            </div>
                        </div>

                        <div class="contact-channels-grid">
                            <a href="mailto:technopreneur267@gmail.com" class="contact-channel-item channel-email">
                                <div class="channel-icon"><i class="fas fa-envelope"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">Email</span>
                                    <span class="channel-value">technopreneur267@gmail.com</span>
                                </div>
                            </a>

                            <a href="https://instagram.com/the._.technopreneur" target="_blank" rel="noopener noreferrer" class="contact-channel-item channel-instagram">
                                <div class="channel-icon"><i class="fab fa-instagram"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">Instagram</span>
                                    <span class="channel-value">the._.technopreneur</span>
                                </div>
                            </a>

                            <a href="https://www.youtube.com/@technopreneurclub" target="_blank" rel="noopener noreferrer" class="contact-channel-item channel-youtube">
                                <div class="channel-icon"><i class="fab fa-youtube"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">YouTube</span>
                                    <span class="channel-value">Technopreneur Club</span>
                                </div>
                            </a>

                            <a href="https://www.linkedin.com/company/technopreneur-club" target="_blank" rel="noopener noreferrer" class="contact-channel-item channel-linkedin">
                                <div class="channel-icon"><i class="fab fa-linkedin-in"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">LinkedIn</span>
                                    <span class="channel-value">Technopreneur Club</span>
                                </div>
                            </a>

                            <a href="https://www.facebook.com/technopreneurclub" target="_blank" rel="noopener noreferrer" class="contact-channel-item channel-facebook">
                                <div class="channel-icon"><i class="fab fa-facebook-f"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">Facebook</span>
                                    <span class="channel-value">Technopreneur Club</span>
                                </div>
                            </a>

                            <a href="https://x.com/technopreneur_1" target="_blank" rel="noopener noreferrer" class="contact-channel-item channel-x">
                                <div class="channel-icon"><i class="fab fa-x-twitter"></i></div>
                                <div class="channel-text">
                                    <span class="channel-label">X (Twitter)</span>
                                    <span class="channel-value">technopreneur_1</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- =========================================================================
         TAB 2: ACTIVITIES PANEL (Identical to RUSA / SSIP Activities)
         ========================================================================= -->
    <section id="panelActivities" class="club-tab-panel <?= ($selectedTab === 'activities') ? 'is-active' : '' ?>">
        
        <!-- Toolbar Strip with Year Filter -->
        <div class="act-toolbar-strip act-reveal">
            <div class="act-toolbar-inner">
                <div class="act-toolbar-filters">
                    <!-- Year Custom Dropdown -->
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
                        Showing&nbsp;<strong id="countNum"><?= count($activities) ?></strong>&nbsp;activities
                    </div>
                </div>
            </div>
        </div>

        <!-- Activities Grid Container -->
        <main class="act-container">
            <div class="act-grid" id="activitiesGrid">
                <?php foreach ($activities as $act):
                    $evYear = !empty($act['activity_date']) ? date('Y', strtotime($act['activity_date'])) : '2026';
                    $eventDate = !empty($act['activity_date']) ? date('M d, Y', strtotime($act['activity_date'])) : 'Club Activity';
                    $images = getActivityImages($act, $root_path);
                    $primaryPhoto = !empty($images[0]) ? $images[0] : '';
                    $modalId = 'actModal_' . $act['id'];
                    $sliderId = 'slider_' . $act['id'];
                ?>
                    <article class="act-card act-reveal" data-year="<?= htmlspecialchars($evYear) ?>">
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
                                        <i class="fas fa-external-link-alt"></i> Club Page
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>

                    <!-- Full Detail Modal (Hardware Accelerated Carousel Slider) -->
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
                                                <button type="button" class="act-slider-dot <?= ($idx === 0) ? 'is-active' : '' ?>" onclick="goToActSlide('<?= $sliderId ?>', <?= $idx ?>)" aria-label="Slide <?= $idx + 1 ?>"></button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>

                            <div class="act-modal-header">
                                <button type="button" class="act-modal-close" onclick="closeActModal('<?= $modalId ?>')" aria-label="Close modal">
                                    <i class="fas fa-times"></i>
                                </button>
                                <div class="act-card-date" style="display:block; margin:4px 0 6px;">
                                    <i class="far fa-calendar-alt"></i> <?= $eventDate ?>
                                </div>
                                <h2 class="act-modal-title" id="<?= $modalId ?>_title">
                                    <?= htmlspecialchars($act['title']) ?>
                                </h2>
                            </div>

                            <div class="act-modal-body">
                                <p><?= nl2br(htmlspecialchars($act['description'] ?? 'No detailed description available.')) ?></p>
                            </div>

                            <?php if (!empty($act['external_url']) && $act['external_url'] !== '#'): ?>
                                <div class="act-modal-footer">
                                    <a href="<?= htmlspecialchars($act['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding:10px 22px; font-size:0.90rem; background:#C2410C; border-color:#C2410C; color:#fff;">
                                        <i class="fas fa-external-link-alt"></i> Visit Official Link
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Empty State Container -->
                <div class="act-empty-state" id="emptyState" style="display: none;">
                    <i class="fas fa-calendar-times act-empty-icon"></i>
                    <h4 class="act-empty-title">No Club Activities Found</h4>
                    <p class="act-empty-desc">No activities found for the selected year.</p>
                    <button type="button" class="btn btn-primary" id="emptyResetBtn" style="margin-top: 16px; padding: 8px 22px; font-size: 0.86rem; border-radius: 9999px;">
                        <i class="fas fa-undo"></i> Show All Years
                    </button>
                </div>
            </div>
        </main>
    </section>

</div>

<!-- Stylesheet for About Club & Tab Switching -->
<style>
/* Tab Panels */
.club-tab-panel {
    display: none;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.club-tab-panel.is-active {
    display: block;
    opacity: 1;
}

/* Official Motto Card (Minimal Institutional Style) */
.club-tagline-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 28px 34px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}

.club-tagline-text {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: clamp(1.35rem, 2.2vw, 1.75rem);
    font-weight: 800;
    letter-spacing: -0.015em;
    color: #0f172a;
    margin: 4px 0 6px;
}

.club-tagline-sub {
    font-size: 0.9rem;
    color: #64748b;
    font-weight: 500;
}

/* Narrative Card */
.club-narrative-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 32px 36px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    margin-bottom: 36px;
}

.club-section-title-wrap {
    margin-bottom: 20px;
}

.club-section-kicker {
    display: inline-block;
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #C2410C;
    margin-bottom: 6px;
}

.club-section-heading {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: clamp(1.45rem, 2.4vw, 1.85rem);
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    letter-spacing: -0.02em;
    margin: 0;
}

.club-narrative-body p {
    font-size: 0.98rem;
    line-height: 1.78;
    color: #334155;
    margin: 0 0 14px;
}

.club-narrative-body p:last-child {
    margin-bottom: 0;
}

/* Team Details & Subgroups */
.club-team-section {
    margin-top: 8px;
}

.team-subgroup-wrap {
    margin-bottom: 36px;
}

.team-subgroup-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 10px;
    flex-wrap: wrap;
    gap: 10px;
}

.team-subgroup-title {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 1.18rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.team-subgroup-title i {
    color: #C2410C;
    font-size: 1rem;
}

.team-count-pill {
    background: #fafbfc;
    color: #475569;
    font-size: 0.76rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}

/* Convener Card */
.convener-featured-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px 28px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    margin-bottom: 32px;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.convener-featured-card:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.07);
}

.convener-card-inner {
    display: flex;
    align-items: center;
    gap: 18px;
}

.convener-avatar {
    width: 56px;
    height: 56px;
    border-radius: 10px;
    background: #fff7ed;
    border: 1px solid #ffedd5;
    color: #C2410C;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
}

.convener-info {
    flex: 1;
    min-width: 0;
}

.convener-kicker {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #C2410C;
    margin-bottom: 3px;
}

.convener-name {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 1.25rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 4px;
    line-height: 1.25;
}

.convener-role {
    font-size: 0.92rem;
    color: #475569;
    margin: 0 0 3px;
}

.role-highlight {
    font-weight: 600;
    color: #0f172a;
}

.dept-text {
    font-weight: 500;
    color: #475569;
}

.convener-meta {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0;
}

/* Faculty Coordinators Dept Grid */
.faculty-dept-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
    gap: 18px;
}

.faculty-dept-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.faculty-dept-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.07);
    border-color: #cbd5e1;
}

.dept-card-header {
    background: #fafbfc;
    border-bottom: 1px solid #f1f5f9;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.dept-card-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #C2410C;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}

.dept-card-title {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 0.94rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.3;
}

.dept-faculty-list {
    list-style: none;
    margin: 0;
    padding: 10px 16px 12px;
}

.dept-faculty-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 7px 0;
    font-size: 0.90rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

.dept-faculty-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.dept-faculty-item i {
    color: #64748b;
    font-size: 0.80rem;
    flex-shrink: 0;
}

.faculty-item-name {
    font-weight: 600;
    color: #0f172a;
}

/* Student Leadership Grid */
.student-leadership-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.student-leader-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    min-width: 0;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.student-leader-card:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.07);
}

.leader-card-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.leader-avatar {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}

.leader-role-badge {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    line-height: 1.25;
}

.badge-president {
    color: #C2410C;
}

.badge-vp {
    color: #009dff;
}

.badge-secretary {
    color: #475569;
}

.leader-name {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px;
    line-height: 1.3;
}

.leader-dept {
    font-size: 0.82rem;
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

/* Advisory Board Grid */
.advisory-board-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.advisory-member-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.advisory-member-card:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.06);
}

.advisory-avatar {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #fafbfc;
    border: 1px solid #e2e8f0;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
    flex-shrink: 0;
}

.advisory-content {
    flex: 1;
    min-width: 0;
}

.advisory-name {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 0.92rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.advisory-dept {
    font-size: 0.78rem;
    color: #64748b;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Contact Details Card */
.club-contact-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 28px 30px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}

.contact-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
}

.contact-header-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #fafbfc;
    border: 1px solid #e2e8f0;
    color: #C2410C;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.contact-card-title {
    font-family: var(--act-font-display, 'Plus Jakarta Sans', sans-serif);
    font-size: 1.18rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 3px;
}

.contact-card-sub {
    font-size: 0.88rem;
    color: #64748b;
    margin: 0;
}

.contact-channels-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.contact-channel-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: #fafbfc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    text-decoration: none;
    min-width: 0;
    transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.contact-channel-item:hover,
.contact-channel-item:focus-visible {
    background: #ffffff;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.06);
    outline: none;
}

.contact-channel-item .channel-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    transition: background-color 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
}

.contact-channel-item .channel-label {
    transition: color 0.2s ease;
}

/* Official Brand Hover Colors per Channel */
.contact-channel-item.channel-email:hover,
.contact-channel-item.channel-email:focus-visible {
    border-color: rgba(234, 67, 53, 0.45);
    box-shadow: 0 8px 18px -6px rgba(234, 67, 53, 0.18);
}

.contact-channel-item.channel-email:hover .channel-icon,
.contact-channel-item.channel-email:focus-visible .channel-icon {
    background: #EA4335;
    border-color: #EA4335;
    color: #ffffff;
}

.contact-channel-item.channel-email:hover .channel-label,
.contact-channel-item.channel-email:focus-visible .channel-label {
    color: #D93025;
}

.contact-channel-item.channel-instagram:hover,
.contact-channel-item.channel-instagram:focus-visible {
    border-color: rgba(225, 48, 108, 0.45);
    box-shadow: 0 8px 18px -6px rgba(225, 48, 108, 0.2);
}

.contact-channel-item.channel-instagram:hover .channel-icon,
.contact-channel-item.channel-instagram:focus-visible .channel-icon {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    border-color: transparent;
    color: #ffffff;
}

.contact-channel-item.channel-instagram:hover .channel-label,
.contact-channel-item.channel-instagram:focus-visible .channel-label {
    color: #E1306C;
}

.contact-channel-item.channel-youtube:hover,
.contact-channel-item.channel-youtube:focus-visible {
    border-color: rgba(255, 0, 0, 0.42);
    box-shadow: 0 8px 18px -6px rgba(255, 0, 0, 0.18);
}

.contact-channel-item.channel-youtube:hover .channel-icon,
.contact-channel-item.channel-youtube:focus-visible .channel-icon {
    background: #FF0000;
    border-color: #FF0000;
    color: #ffffff;
}

.contact-channel-item.channel-youtube:hover .channel-label,
.contact-channel-item.channel-youtube:focus-visible .channel-label {
    color: #FF0000;
}

.contact-channel-item.channel-linkedin:hover,
.contact-channel-item.channel-linkedin:focus-visible {
    border-color: rgba(10, 102, 194, 0.45);
    box-shadow: 0 8px 18px -6px rgba(10, 102, 194, 0.18);
}

.contact-channel-item.channel-linkedin:hover .channel-icon,
.contact-channel-item.channel-linkedin:focus-visible .channel-icon {
    background: #0A66C2;
    border-color: #0A66C2;
    color: #ffffff;
}

.contact-channel-item.channel-linkedin:hover .channel-label,
.contact-channel-item.channel-linkedin:focus-visible .channel-label {
    color: #0A66C2;
}

.contact-channel-item.channel-facebook:hover,
.contact-channel-item.channel-facebook:focus-visible {
    border-color: rgba(24, 119, 242, 0.45);
    box-shadow: 0 8px 18px -6px rgba(24, 119, 242, 0.18);
}

.contact-channel-item.channel-facebook:hover .channel-icon,
.contact-channel-item.channel-facebook:focus-visible .channel-icon {
    background: #1877F2;
    border-color: #1877F2;
    color: #ffffff;
}

.contact-channel-item.channel-facebook:hover .channel-label,
.contact-channel-item.channel-facebook:focus-visible .channel-label {
    color: #1877F2;
}

.contact-channel-item.channel-x:hover,
.contact-channel-item.channel-x:focus-visible {
    border-color: rgba(15, 23, 42, 0.45);
    box-shadow: 0 8px 18px -6px rgba(15, 23, 42, 0.16);
}

.contact-channel-item.channel-x:hover .channel-icon,
.contact-channel-item.channel-x:focus-visible .channel-icon {
    background: #000000;
    border-color: #000000;
    color: #ffffff;
}

.contact-channel-item.channel-x:hover .channel-label,
.contact-channel-item.channel-x:focus-visible .channel-label {
    color: #000000;
}

.channel-text {
    flex: 1;
    min-width: 0;
}

.channel-label {
    display: block;
    font-size: 0.70rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.channel-value {
    display: block;
    font-size: 0.88rem;
    font-weight: 600;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 992px) {
    .student-leadership-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 900px) {
    .advisory-board-grid,
    .contact-channels-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .club-tagline-box {
        padding: 22px 18px;
        margin-bottom: 20px;
    }

    .club-narrative-card {
        padding: 22px 18px;
        margin-bottom: 28px;
    }

    .convener-featured-card {
        padding: 18px;
        margin-bottom: 24px;
    }

    .club-contact-card {
        padding: 20px 16px;
    }

    .contact-card-header {
        align-items: flex-start;
    }
}

@media (max-width: 560px) {
    .student-leadership-grid,
    .advisory-board-grid,
    .contact-channels-grid {
        grid-template-columns: 1fr;
    }

    .convener-card-inner {
        align-items: flex-start;
        gap: 14px;
    }

    .convener-avatar {
        width: 46px;
        height: 46px;
        font-size: 1.2rem;
    }

    .convener-name {
        font-size: 1.12rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .convener-featured-card,
    .faculty-dept-card,
    .student-leader-card,
    .advisory-member-card,
    .contact-channel-item {
        transition: none;
    }

    .convener-featured-card:hover,
    .faculty-dept-card:hover,
    .student-leader-card:hover,
    .advisory-member-card:hover,
    .contact-channel-item:hover {
        transform: none;
    }
}
</style>

<!-- Tab Switching & Activities Filter Script -->
<script>
function switchClubTab(targetTab) {
    const tabButtons = document.querySelectorAll('.act-subnav-link');
    const tabPanels = document.querySelectorAll('.club-tab-panel');
    const heroKicker = document.getElementById('heroKicker');
    const heroHeading = document.getElementById('heroHeading');
    const heroLead = document.getElementById('heroLead');

    tabButtons.forEach(btn => {
        const isMatch = btn.getAttribute('data-tab') === targetTab;
        btn.classList.toggle('active', isMatch);
        btn.classList.toggle('is-current', isMatch);
        btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
    });

    tabPanels.forEach(panel => {
        panel.classList.remove('is-active');
    });

    if (targetTab === 'activities') {
        const pAct = document.getElementById('panelActivities');
        if (pAct) pAct.classList.add('is-active');

        if (heroKicker) heroKicker.textContent = 'STUDENT STARTUP & VENTURE INITIATIVES';
        if (heroHeading) heroHeading.textContent = 'Technopreneur Club Activities';
        if (heroLead) heroLead.textContent = 'Official portfolio of technical hackathons, venture pitch competitions, innovation bootcamps, and founder masterclasses organized by Technopreneur Club, GEC Modasa.';
    } else {
        const pAbout = document.getElementById('panelAboutClub');
        if (pAbout) pAbout.classList.add('is-active');

        if (heroKicker) heroKicker.textContent = 'STUDENT INNOVATION & STARTUP ECOSYSTEM';
        if (heroHeading) heroHeading.textContent = 'Technopreneur Club';
        if (heroLead) heroLead.textContent = 'Fostering entrepreneurial mindsets, technical innovation, venture pitch competitions, and alumni founder mentorship sprints for aspiring engineers at GEC Modasa.';
    }

    // Update URL query parameter without page reload
    if (window.history && window.history.pushState) {
        const newUrl = window.location.pathname + '?tab=' + targetTab;
        window.history.pushState({ tab: targetTab }, '', newUrl);
    }

    // Trigger reveal on visible content
    if (typeof window.setupActReveal === 'function') {
        setTimeout(window.setupActReveal, 50);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    // Tab Clicks
    document.querySelectorAll('.act-subnav-link').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const tab = this.getAttribute('data-tab');
            switchClubTab(tab);
        });
    });

    // Activities Year Filter
    const cards = Array.from(document.querySelectorAll('#activitiesGrid .act-card'));
    const countNum = document.getElementById('countNum');
    const emptyState = document.getElementById('emptyState');
    const emptyResetBtn = document.getElementById('emptyResetBtn');

    const yearTrigger = document.getElementById('yearDropdownTrigger');
    const yearMenu = document.getElementById('yearDropdownMenu');
    const yearValue = document.getElementById('yearSelectedLabel');
    const yearOptions = document.querySelectorAll('#yearDropdownMenu .custom-select-option');

    let currentYear = "<?= htmlspecialchars($selectedYear) ?>";

    function filterCards() {
        let visibleCount = 0;
        cards.forEach(card => {
            const cardYear = card.getAttribute('data-year') || '';
            const matchYear = (currentYear === 'ALL' || cardYear === currentYear);

            if (matchYear) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countNum) countNum.textContent = visibleCount;
        if (emptyState) {
            emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }

    if (yearTrigger && yearMenu) {
        yearTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = yearMenu.classList.contains('is-open');
            yearMenu.classList.toggle('is-open', !isOpen);
            yearTrigger.setAttribute('aria-expanded', !isOpen);
        });

        yearOptions.forEach(opt => {
            opt.addEventListener('click', (e) => {
                e.stopPropagation();
                currentYear = opt.getAttribute('data-value') || 'ALL';
                if (yearValue) yearValue.textContent = opt.textContent.trim();
                yearOptions.forEach(o => o.classList.remove('is-selected'));
                opt.classList.add('is-selected');
                yearMenu.classList.remove('is-open');
                yearTrigger.setAttribute('aria-expanded', 'false');
                filterCards();
            });
        });

        document.addEventListener('click', () => {
            yearMenu.classList.remove('is-open');
            yearTrigger.setAttribute('aria-expanded', 'false');
        });
    }

    if (emptyResetBtn) {
        emptyResetBtn.addEventListener('click', () => {
            currentYear = 'ALL';
            if (yearValue) yearValue.textContent = 'All Years';
            yearOptions.forEach(o => {
                o.classList.toggle('is-selected', o.getAttribute('data-value') === 'ALL');
            });
            filterCards();
        });
    }

    filterCards();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

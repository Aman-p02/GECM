<?php
if (ob_get_level() === 0) {
    ob_start();
}
// Asset root path
if (!isset($root_path)) {
    $root_path = '';
}
// Page title
if (!isset($page_title)) {
    $page_title = "Government Engineering College, Modasa (GECM)";
}
// Page Meta Description (Default fallback for SEO)
if (!isset($page_description)) {
    $page_description = "Government Engineering College, Modasa (GEC Modasa) is a premier engineering institution in Gujarat affiliated with GTU, offering degree programs in CE, IT, ME, Civil, Automobile and Applied Mechanics.";
}
// Page Meta Keywords
if (!isset($page_keywords)) {
    $page_keywords = "GEC Modasa, Government Engineering College Modasa, GECM, GTU Engineering College, Engineering Admissions Gujarat, Computer Engineering Modasa, IT Engineering Modasa";
}
// Request scheme & host detection (supports reverse proxy HTTPS)
$isHttpsReq = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443)
    || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
$reqScheme = $isHttpsReq ? 'https' : 'http';
$reqHostRaw = (string)($_SERVER['HTTP_HOST'] ?? 'gecmodasa.ac.in');
$reqHostOnly = strtolower(explode(':', $reqHostRaw)[0]);
$isTestingSubdomain = (bool)preg_match('/^(beta|test|staging|dev)[.-]/i', $reqHostOnly);

if ($isTestingSubdomain && !headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
}

// Canonical URL
$canonical_url = $canonical_url ?? ($reqScheme . "://" . $reqHostRaw . ($_SERVER['REQUEST_URI'] ?? ''));
// Active navigation page
if (!isset($active_page)) {
    $active_page = "home";
}

// Load visitor tracker helpers without blocking initial HTML output
require_once __DIR__ . '/visitor_tracker.php';
?>
<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="author" content="Government Engineering College, Modasa">
    <meta name="robots" content="<?= $isTestingSubdomain ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= $root_path ?>sitemap.xml">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $root_path ?>logos/logo.png">
    <link rel="shortcut icon" href="<?= $root_path ?>logos/logo.png">
    <link rel="apple-touch-icon" href="<?= $root_path ?>logos/logo.png">

<?php
$ogScheme = $reqScheme;
$ogHost = $reqHostRaw;
$ogBasePrefix = function_exists('gecmGetAppBasePrefix') ? gecmGetAppBasePrefix() : '';
$ogLogoUrl = $ogScheme . '://' . $ogHost . rtrim($ogBasePrefix, '/') . '/logos/logo.png';
?>
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogLogoUrl); ?>">
    <meta property="og:site_name" content="Government Engineering College, Modasa">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogLogoUrl); ?>">

    <!-- JSON-LD Structured Data: CollegeOrUniversity -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollegeOrUniversity",
      "name": "Government Engineering College, Modasa",
      "alternateName": ["GEC Modasa", "GECM"],
      "url": "https://gecmodasa.ac.in",
      "logo": "https://gecmodasa.ac.in/logos/logo.png",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Shamlaji Road",
        "addressLocality": "Modasa",
        "addressRegion": "Gujarat",
        "postalCode": "383315",
        "addressCountry": "IN"
      },
      "sameAs": [
        "https://www.facebook.com/GECModasaOfficial",
        "https://www.linkedin.com/school/gecmodasa/"
      ]
    }
    </script>
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= $root_path ?>css/global.css?v=<?= file_exists(__DIR__ . '/../css/global.css') ? filemtime(__DIR__ . '/../css/global.css') : time() ?>">
<?php if (isset($extra_css)): ?>
    <?php if (is_array($extra_css)): ?>
        <?php foreach ($extra_css as $css_file): ?>
    <link rel="stylesheet" href="<?= $root_path . htmlspecialchars($css_file); ?>?v=<?= file_exists(__DIR__ . '/../' . $css_file) ? filemtime(__DIR__ . '/../' . $css_file) : time() ?>">
        <?php endforeach; ?>
    <?php else: ?>
    <link rel="stylesheet" href="<?= $root_path . htmlspecialchars($extra_css); ?>?v=<?= file_exists(__DIR__ . '/../' . $extra_css) ? filemtime(__DIR__ . '/../' . $extra_css) : time() ?>">
    <?php endif; ?>
<?php endif; ?>
    <!-- Local Typography & Icons -->
    <link rel="stylesheet" href="<?= $root_path ?>assets/vendor/fonts/fonts.css">
    <link rel="stylesheet" href="<?= $root_path ?>assets/vendor/fontawesome/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="<?= $root_path ?>assets/vendor/fontawesome/css/all.min.css"></noscript>
<?php if (!empty($preload_hero_image)): ?>
    <link rel="preload" as="image" href="<?= $root_path . htmlspecialchars($preload_hero_image); ?>" fetchpriority="high">
<?php endif; ?>
</head>

<body>

    <!-- Header -->
    <header class="site-header" role="banner">
        <!-- Institutional Branding -->
        <div class="hdr-brand">
            <div class="hdr-brand-inner">

                <!-- Logo & Title -->
                <a href="<?= $root_path ?: './' ?>" class="hdr-identity" aria-label="GEC Modasa Home">
                    <img src="<?= $root_path ?>logos/logo.png"
                         alt="GEC Modasa Logo"
                         class="hdr-logo"
                         width="64" height="64">
                    <div class="hdr-nameblock">
                        <span class="hdr-college-name">Government Engineering College, Modasa</span>
                        <span class="hdr-college-sub">Modasa, Gujarat</span>
                    </div>
                </a>

                <!-- Affiliation & Toggle -->
                <div class="hdr-right">
                    <img src="<?= $root_path ?>logos/affiliated.png"
                         alt="Affiliated to GTU | Approved by AICTE | Administered by GOG"
                         width="231"
                         height="90"
                         decoding="async"
                         class="hdr-affil desktop-only">
                    <button class="hdr-hamburger"
                            id="hamburgerBtn"
                            aria-label="Open navigation menu"
                            aria-expanded="false"
                            aria-controls="mainNavLinks">
                        <span class="hbr"></span>
                        <span class="hbr"></span>
                        <span class="hbr"></span>
                    </button>
                </div>

            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="hdr-nav" id="mainNavbar" aria-label="Primary navigation">
        <div class="hdr-nav-inner">
            <ul class="hdr-nav-list" id="mainNavLinks">

                <!-- Navigation Links -->
                <li class="hdr-nav-item">
                    <a href="<?= $root_path ?: './' ?>" class="hdr-nav-link <?= ($active_page === 'home') ? 'active' : '' ?>">
                        <span class="hdr-nav-text">Home</span>
                    </a>
                </li>

                <!-- About Dropdown -->
                <li class="hdr-nav-item has-dropdown">
                    <a href="<?= $root_path ?>about/overview"
                       class="hdr-nav-link <?= in_array($active_page, ['about', 'overview', 'vision-mission', 'principal-message', 'idp', 'facilities', 'newsletters', 'brochure', 'mandatory-disclosure', 'rankings', 'mou']) ? 'active is-active' : '' ?>">
                        <span class="hdr-nav-text">About</span> <i class="fas fa-chevron-down hdr-arrow"></i>
                    </a>
                    <div class="hdr-dropdown">
                        <ul class="hdr-dd-list">
                            <li><a href="<?= $root_path ?>about/overview" class="hdr-dd-link <?= ($active_page === 'overview') ? 'is-active active' : '' ?>">Overview</a></li>
                            <li><a href="<?= $root_path ?>about/vision-mission" class="hdr-dd-link <?= ($active_page === 'vision-mission') ? 'is-active active' : '' ?>">Vision &amp; Mission</a></li>
                            <li><a href="<?= $root_path ?>about/principal-message" class="hdr-dd-link <?= ($active_page === 'principal-message') ? 'is-active active' : '' ?>">Principal's Message</a></li>
                            <li><a href="<?= $root_path ?>about/idp" target="_blank" class="hdr-dd-link <?= ($active_page === 'idp') ? 'is-active active' : '' ?>">IDP</a></li>
                            <li><a href="<?= $root_path ?>about/facilities" class="hdr-dd-link <?= ($active_page === 'facilities') ? 'is-active active' : '' ?>">Facilities</a></li>
                            <li><a href="<?= $root_path ?>about/e-newsletters" class="hdr-dd-link <?= ($active_page === 'newsletters') ? 'is-active active' : '' ?>">E-Newsletter</a></li>
                            <li><a href="<?= $root_path ?>about/brochure" class="hdr-dd-link <?= ($active_page === 'brochure') ? 'is-active active' : '' ?>">Information Brochure</a></li>
                            <li><a href="<?= $root_path ?>about/mandatory-disclosure" class="hdr-dd-link <?= ($active_page === 'mandatory-disclosure') ? 'is-active active' : '' ?>">Mandatory Disclosure</a></li>
                            <li><a href="<?= $root_path ?>about/rankings" class="hdr-dd-link <?= ($active_page === 'rankings') ? 'is-active active' : '' ?>">Rankings</a></li>
                            <li><a href="<?= $root_path ?>about/mou" class="hdr-dd-link <?= ($active_page === 'mou') ? 'is-active active' : '' ?>">MoU</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Administration Dropdown -->
                <li class="hdr-nav-item has-dropdown">
                    <button type="button" class="hdr-nav-link <?= in_array($active_page, ['principal', 'council-of-heads', 'hostel-mess', 'committees']) ? 'active is-active' : '' ?>" aria-haspopup="true" aria-expanded="false">
                        <span class="hdr-nav-text">Administration</span> <i class="fas fa-chevron-down hdr-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <ul class="hdr-dd-list">
                            <li><a href="<?= $root_path ?>administration/principal" class="hdr-dd-link <?= ($active_page === 'principal') ? 'is-active active' : '' ?>">Principal</a></li>
                            <li><a href="<?= $root_path ?>administration/council-of-heads" class="hdr-dd-link <?= ($active_page === 'council-of-heads') ? 'is-active active' : '' ?>">Council of Heads</a></li>
                            <li><a href="<?= $root_path ?>administration/hostel-mess" class="hdr-dd-link <?= ($active_page === 'hostel-mess') ? 'is-active active' : '' ?>">Hostel &amp; Mess</a></li>
                            <li><a href="<?= $root_path ?>administration/committees" class="hdr-dd-link <?= ($active_page === 'committees') ? 'is-active active' : '' ?>">Committees</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Academic Dropdown -->
                <li class="hdr-nav-item has-dropdown">
                    <button type="button" class="hdr-nav-link <?= in_array($active_page, ['academics', 'courses', 'admission', 'academic-calendar', 'central-library']) ? 'active is-active' : '' ?>" aria-haspopup="true" aria-expanded="false">
                        <span class="hdr-nav-text">Academic</span> <i class="fas fa-chevron-down hdr-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <ul class="hdr-dd-list">
                            <li><a href="<?= $root_path ?>academics/courses" class="hdr-dd-link <?= ($active_page === 'courses' || $active_page === 'academics') ? 'is-active active' : '' ?>">Courses</a></li>
                            <li><a href="<?= $root_path ?>academics/admission" class="hdr-dd-link <?= ($active_page === 'admission') ? 'is-active active' : '' ?>">Admission</a></li>
                            <li><a href="<?= $root_path ?>academics/academic-calendar" class="hdr-dd-link <?= ($active_page === 'academic-calendar') ? 'is-active active' : '' ?>">Academic Calendar</a></li>
                            <li><a href="https://syllabus.gtu.ac.in/" target="_blank" rel="noopener noreferrer" class="hdr-dd-link">Syllabus</a></li>
                            <li><a href="<?= $root_path ?>academics/central-library" class="hdr-dd-link <?= ($active_page === 'central-library') ? 'is-active active' : '' ?>">Central Library</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Departments Dropdown -->
                <li class="hdr-nav-item has-dropdown">
                    <a href="<?php echo ($active_page === 'home') ? '#departments' : ($root_path ? $root_path . '#departments' : './#departments'); ?>"
                       class="hdr-nav-link <?= (isset($deptCode) || in_array($active_page, ['departments', 'department'])) ? 'active is-active' : '' ?>">
                        <span class="hdr-nav-text">Departments</span> <i class="fas fa-chevron-down hdr-arrow"></i>
                    </a>
                    <div class="hdr-dropdown">
                        <ul class="hdr-dd-list">
                            <li><a href="<?= $root_path ?>departments/applied-mechanics/" class="hdr-dd-link">Applied Mechanics</a></li>
                            <li><a href="<?= $root_path ?>departments/automobile/" class="hdr-dd-link">Automobile Engineering</a></li>
                            <li><a href="<?= $root_path ?>departments/civil/" class="hdr-dd-link">Civil Engineering</a></li>
                            <li><a href="<?= $root_path ?>departments/computer/" class="hdr-dd-link">Computer Engineering</a></li>
                            <li><a href="<?= $root_path ?>departments/electrical/" class="hdr-dd-link">Electrical Engineering</a></li>
                            <li><a href="<?= $root_path ?>departments/electronics-and-communication/" class="hdr-dd-link">Electronics &amp; Communication</a></li>
                            <li><a href="<?= $root_path ?>departments/information-technology/" class="hdr-dd-link">Information Technology</a></li>
                            <li><a href="<?= $root_path ?>departments/mechanical/" class="hdr-dd-link">Mechanical Engineering</a></li>
                            <li><a href="<?= $root_path ?>departments/science-and-humanities/" class="hdr-dd-link">Science &amp; Humanities</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Activities Dropdown (Categorized Mega Dropdown) -->
                <li class="hdr-nav-item has-dropdown">
                    <a href="<?= $root_path ?>activities/"
                       class="hdr-nav-link <?= in_array($active_page, ['activities', 'college_activities', 'dept_activities', 'faculty_activities', 'ssip_dic_activities', 'rusa_activities', 'gymkhana_activities', 'finishing_school_activities', 'wdc_uba_activities', 'anchor_nodal_activities', 'student_achievements', 'faculty_achievements', 'institute_achievements', 'patents', 'technopreneur_club']) ? 'active is-active' : '' ?>">
                        <span class="hdr-nav-text">Activities</span> <i class="fas fa-chevron-down hdr-arrow"></i>
                    </a>
                    <div class="hdr-dropdown hdr-dropdown-mega">
                        <div class="hdr-mega-grid">
                            <div class="hdr-mega-col">
                                <div class="hdr-dd-heading">CAMPUS ACTIVITIES</div>
                                <ul class="hdr-dd-list">
                                    <li><a href="<?= $root_path ?>activities/college-activities" class="hdr-dd-link <?= ($active_page === 'college_activities') ? 'is-active' : '' ?>">College Activities</a></li>
                                    <li><a href="<?= $root_path ?>activities/departmental-activities" class="hdr-dd-link <?= ($active_page === 'dept_activities') ? 'is-active' : '' ?>">Departmental Activities</a></li>
                                    <li><a href="<?= $root_path ?>activities/faculty-activities" class="hdr-dd-link <?= ($active_page === 'faculty_activities') ? 'is-active' : '' ?>">Faculty Activities</a></li>
                                </ul>
                            </div>
                            <div class="hdr-mega-col">
                                <div class="hdr-dd-heading">CELLS &amp; INITIATIVES</div>
                                <ul class="hdr-dd-list">
                                    <li><a href="<?= $root_path ?>activities/ssip-dic-activities" class="hdr-dd-link <?= ($active_page === 'ssip_dic_activities') ? 'is-active' : '' ?>">SSIP &amp; DIC</a></li>
                                    <li><a href="<?= $root_path ?>activities/rusa-activities" class="hdr-dd-link <?= ($active_page === 'rusa_activities') ? 'is-active' : '' ?>">RUSA</a></li>
                                    <li><a href="<?= $root_path ?>activities/gymkhana-activities" class="hdr-dd-link <?= ($active_page === 'gymkhana_activities') ? 'is-active' : '' ?>">Gymkhana</a></li>
                                    <li><a href="<?= $root_path ?>activities/finishing-school-activities" class="hdr-dd-link <?= ($active_page === 'finishing_school_activities') ? 'is-active' : '' ?>">Finishing School</a></li>
                                    <li><a href="<?= $root_path ?>activities/wdc-uba-activities" class="hdr-dd-link <?= ($active_page === 'wdc_uba_activities') ? 'is-active' : '' ?>">WDC &amp; UBA</a></li>
                                    <li><a href="<?= $root_path ?>activities/anchor-nodal-activities" class="hdr-dd-link <?= ($active_page === 'anchor_nodal_activities') ? 'is-active' : '' ?>">Anchor Nodal</a></li>
                                </ul>
                            </div>
                            <div class="hdr-mega-col">
                                <div class="hdr-dd-heading">ACHIEVEMENTS &amp; CLUBS</div>
                                <ul class="hdr-dd-list">
                                    <li><a href="<?= $root_path ?>activities/student-achievements" class="hdr-dd-link <?= ($active_page === 'student_achievements') ? 'is-active' : '' ?>">Student Achievements</a></li>
                                    <li><a href="<?= $root_path ?>activities/faculty-achievements" class="hdr-dd-link <?= ($active_page === 'faculty_achievements') ? 'is-active' : '' ?>">Faculty Achievements</a></li>
                                    <li><a href="<?= $root_path ?>activities/institute-achievements" class="hdr-dd-link <?= ($active_page === 'institute_achievements') ? 'is-active' : '' ?>">Institute Achievements</a></li>
                                    <li><a href="<?= $root_path ?>activities/patents" class="hdr-dd-link <?= ($active_page === 'patents') ? 'is-active' : '' ?>">Patents</a></li>
                                    <li><a href="<?= $root_path ?>activities/technopreneur-club" class="hdr-dd-link <?= ($active_page === 'technopreneur_club') ? 'is-active' : '' ?>">Technopreneur Club</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Student Corner Dropdown -->
                <li class="hdr-nav-item has-dropdown">
                    <button type="button"
                            class="hdr-nav-link <?= in_array($active_page, ['student-section', 'student_section', 'student-rules', 'student-chapters', 'enrollment-details', 'scholarships', 'grievance-portal', 'hostel-admission']) ? 'active is-active' : '' ?>"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span class="hdr-nav-text">Student Corner</span> <i class="fas fa-chevron-down hdr-arrow" aria-hidden="true"></i>
                    </button>
                    <div class="hdr-dropdown">
                        <ul class="hdr-dd-list">
                            <li><a href="<?= $root_path ?>student-corner/student-section" class="hdr-dd-link <?= ($active_page === 'student-section') ? 'is-active active' : '' ?>">Student Section</a></li>
                            <li><a href="<?= $root_path ?>student-corner/student-rules" class="hdr-dd-link <?= ($active_page === 'student-rules') ? 'is-active active' : '' ?>">General Rules &amp; Regulations</a></li>
                            <li><a href="<?= $root_path ?>student-corner/student-chapters" class="hdr-dd-link <?= ($active_page === 'student-chapters') ? 'is-active active' : '' ?>">Student Chapters &amp; Clubs</a></li>
                            <li><a href="<?= $root_path ?>student-corner/enrollment-details" class="hdr-dd-link <?= ($active_page === 'enrollment-details') ? 'is-active active' : '' ?>">Enrollment Details</a></li>
                            <li><a href="<?= $root_path ?>student-corner/scholarships" class="hdr-dd-link <?= ($active_page === 'scholarships') ? 'is-active active' : '' ?>">Scholarships</a></li>
                            <li><a href="https://www.students.gtu.ac.in/Default.aspx" target="_blank" rel="noopener noreferrer" class="hdr-dd-link">Grade History Card</a></li>
                            <li><a href="https://sbcollect.sbi.bank.in/sbicollect/icollecthome.htm" target="_blank" rel="noopener noreferrer" class="hdr-dd-link">Online Fees Payment</a></li>
                            <li><a href="<?= $root_path ?>student-corner/grievance-portal" class="hdr-dd-link <?= ($active_page === 'grievance-portal') ? 'is-active active' : '' ?>">Grievance Portal</a></li>
                            <li><a href="<?= $root_path ?>student-corner/hostel-admission" class="hdr-dd-link <?= ($active_page === 'hostel-admission') ? 'is-active active' : '' ?>">Hostel Admission</a></li>
                        </ul>
                    </div>
                </li>

                <li class="hdr-nav-item">
                    <button type="button"
                            class="hdr-nav-link"
                            aria-disabled="true"
                            disabled>
                        <span class="hdr-nav-text">Placement</span>
                    </button>
                </li>

                <li class="hdr-nav-item">
                    <a href="<?= $root_path ?>contact"
                       class="hdr-nav-link <?= ($active_page === 'contact') ? 'active' : '' ?>">
                        <span class="hdr-nav-text">Contact Us</span>
                    </a>
                </li>

                <li class="hdr-nav-item">
                    <a href="<?= $root_path ?>developers"
                       class="hdr-nav-link <?= ($active_page === 'developers') ? 'active' : '' ?>">
                        <span class="hdr-nav-text">Developers Team</span>
                    </a>
                </li>

            </ul>
        </div>
    </nav>

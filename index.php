<?php
$page_title = "Government Engineering College, Modasa";
$active_page = "home";
$extra_css = "css/home.css";
$extra_js = "js/home.js";

// Database connection & Application Cache Layer
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/cache_helper.php';
$pdo = getDBConnection();

// Fetch content via Cache-Aside (15m TTL + stale fallback on DB outage)
$homeBundle = gecmCacheRemember('homepage_bundle', 900, function () use ($pdo) {
    if (!$pdo) {
        return null;
    }
    try {
        return [
            'heroSlides'      => $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll(),
            'newsTickers'     => $pdo->query("SELECT * FROM news_ticker WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll(),
            'noticesList'     => $pdo->query("SELECT * FROM notices WHERE is_active = 1 ORDER BY publish_date DESC, id DESC")->fetchAll(),
            'recentEvents'    => $pdo->query("SELECT * FROM events WHERE is_active = 1 ORDER BY event_date DESC, id DESC LIMIT 4")->fetchAll(),
            'latestShots'     => $pdo->query("SELECT * FROM latest_shots WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll(),
            'departmentsList' => $pdo->query("SELECT * FROM departments WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll(),
            'alumniList'      => $pdo->query("SELECT * FROM alumni WHERE is_active = 1 ORDER BY display_order ASC, id ASC")->fetchAll()
        ];
    } catch (Exception $e) {
        error_log("DB Query Error: " . $e->getMessage());
        return null;
    }
});

$heroSlides      = is_array($homeBundle) ? ($homeBundle['heroSlides'] ?? null) : null;
$newsTickers     = is_array($homeBundle) ? ($homeBundle['newsTickers'] ?? null) : null;
$noticesList     = is_array($homeBundle) ? ($homeBundle['noticesList'] ?? null) : null;
$recentEvents    = is_array($homeBundle) ? ($homeBundle['recentEvents'] ?? null) : null;
$latestShots     = is_array($homeBundle) ? ($homeBundle['latestShots'] ?? null) : null;
$departmentsList = is_array($homeBundle) ? ($homeBundle['departmentsList'] ?? null) : null;
$alumniList      = is_array($homeBundle) ? ($homeBundle['alumniList'] ?? null) : null;

// Fallback hero banner slides
if (empty($heroSlides)) {
    $heroSlides = [
        ['image_url' => 'images/hero_campus_1.jpg', 'label' => 'Main Campus & Admin Block', 'title' => 'Welcome to <br> Government Engineering College, Modasa', 'subtitle' => 'Affiliated to Gujarat Technological University (GTU) • Approved by AICTE, New Delhi']
    ];
}

// Fallback news tickers
if ($newsTickers === null) {
    $newsTickers = [
        ['message' => 'Admission open for BE First Year 2024-25.'],
        ['message' => 'Mid-Semester Exams schedule has been released. Check notice board for details.'],
        ['message' => 'State Level Hackathon 2024 registrations are now open!']
    ];
}

// Fallback notices
if ($noticesList === null) {
    $noticesList = [
        ['publish_date' => '2024-10-15', 'title' => 'Guidelines for AICTE Pragati & Saksham Scholarship Schemes 2024-25', 'badge' => 'New', 'link_url' => '#'],
        ['publish_date' => '2024-10-10', 'title' => 'Timetable for B.E. Semester 5 Mid-Semester Examination', 'badge' => 'None', 'link_url' => '#'],
        ['publish_date' => '2024-10-02', 'title' => 'Result Declaration: BE Sem-6 Regular Summer 2024', 'badge' => 'None', 'link_url' => '#'],
        ['publish_date' => '2024-09-28', 'title' => 'Academic Calendar for Odd Semester 2024-25', 'badge' => 'None', 'link_url' => '#'],
        ['publish_date' => '2024-09-20', 'title' => 'Submission of Scholarship Forms for SC/ST Students', 'badge' => 'Urgent', 'link_url' => '#'],
        ['publish_date' => '2024-09-15', 'title' => 'Hostel Admission Merit List Announced for First Year Students', 'badge' => 'None', 'link_url' => '#'],
        ['publish_date' => '2024-09-10', 'title' => 'GTU TechFest 2024 Participation Registration Open', 'badge' => 'None', 'link_url' => '#'],
        ['publish_date' => '2024-09-05', 'title' => 'Revised Syllabus for Engineering Mechanics (Civil Dept)', 'badge' => 'None', 'link_url' => '#']
    ];
}

// Fallback events (latest 4 for homepage showcase)
if ($recentEvents === null) {
    $recentEvents = [
        [
            'id' => 1,
            'image_url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'State Level Hackathon: Innovation Sprint',
            'description' => 'A premier 36-hour non-stop innovation hackathon held at GEC Modasa campus.',
            'view_url' => '#'
        ],
        [
            'id' => 2,
            'image_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Annual Technical Symposium: TechFest',
            'description' => 'Flagship inter-college technical symposium featuring 50+ competitions.',
            'view_url' => '#'
        ],
        [
            'id' => 3,
            'image_url' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Annual Convocation Ceremony',
            'description' => 'Graduation ceremony celebrating the passing out batch of engineers.',
            'view_url' => '#'
        ],
        [
            'id' => 4,
            'image_url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Prarambh: Annual Cultural Festival',
            'description' => 'Vibrant multi-cultural celebration showcasing theater, music, and dance.',
            'view_url' => '#'
        ]
    ];
}

// Fallback gallery shots
if ($latestShots === null) {
    $latestShots = [
        [
            'image_url' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Robotics & Innovation',
            'description' => 'Students demonstrating autonomous robotics and IoT prototypes.'
        ],
        [
            'image_url' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Annual Sports Meet',
            'description' => 'Inter-department athletics championship and cricket tournament.'
        ],
        [
            'image_url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Prarambh Youth Fest',
            'description' => 'Vibrant stage performances, music, drama, and celebrations.'
        ]
    ];
}

// Fallback alumni
if ($alumniList === null) {
    $alumniList = [
        [
            'photo_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80',
            'name' => 'Rahul Sharma',
            'branch' => 'Computer Engg.',
            'graduation_year' => '2015',
            'company' => 'Google, USA'
        ],
        [
            'photo_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80',
            'name' => 'Priya Patel',
            'branch' => 'Information Technology',
            'graduation_year' => '2018',
            'company' => 'Microsoft, India'
        ],
        [
            'photo_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80',
            'name' => 'Amit Verma',
            'branch' => 'Mechanical Engg.',
            'graduation_year' => '2014',
            'company' => 'Tata Motors, Pune'
        ],
        [
            'photo_url' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80',
            'name' => 'Sneha Joshi',
            'branch' => 'Civil Engg.',
            'graduation_year' => '2019',
            'company' => 'L&T Construction'
        ],
        [
            'photo_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80',
            'name' => 'Kiran Mehta',
            'branch' => 'Electrical Engg.',
            'graduation_year' => '2016',
            'company' => 'Siemens Energy'
        ]
    ];
}

// Fallback departments
if ($departmentsList === null) {
    $departmentsList = [
        ['id' => 1, 'name' => 'Computer Engineering', 'code' => 'CE', 'icon_class' => 'fas fa-laptop-code', 'learn_more_url' => 'departments/computer/'],
        ['id' => 2, 'name' => 'Information Technology', 'code' => 'IT', 'icon_class' => 'fas fa-network-wired', 'learn_more_url' => 'departments/information-technology/'],
        ['id' => 3, 'name' => 'Mechanical Engineering', 'code' => 'ME', 'icon_class' => 'fas fa-cogs', 'learn_more_url' => 'departments/mechanical/'],
        ['id' => 4, 'name' => 'Automobile Engineering', 'code' => 'AE', 'icon_class' => 'fas fa-car', 'learn_more_url' => 'departments/automobile/'],
        ['id' => 5, 'name' => 'Civil Engineering', 'code' => 'CIVIL', 'icon_class' => 'fas fa-building', 'learn_more_url' => 'departments/civil/'],
        ['id' => 6, 'name' => 'Electrical Engineering', 'code' => 'EE', 'icon_class' => 'fas fa-bolt', 'learn_more_url' => 'departments/electrical/'],
        ['id' => 7, 'name' => 'Electronics & Comm.', 'code' => 'EC', 'icon_class' => 'fas fa-microchip', 'learn_more_url' => 'departments/electronics-and-communication/'],
        ['id' => 8, 'name' => 'Applied Mechanics', 'code' => 'AM', 'icon_class' => 'fas fa-drafting-compass', 'learn_more_url' => 'departments/applied-mechanics/'],
        ['id' => 9, 'name' => 'Science & Humanities', 'code' => 'SH', 'icon_class' => 'fas fa-atom', 'learn_more_url' => 'departments/science-and-humanities/'],
    ];
}

// Department logos mapping
$deptLogos = [
    'Computer Engineering'   => 'logos/computer-department.png',
    'Information Technology' => 'logos/it-department.png',
    'Mechanical Engineering' => 'logos/mechanical-department.png',
    'Automobile Engineering' => 'logos/automobile-department.png',
    'Civil Engineering'      => 'logos/civil-department.png',
    'Electrical Engineering' => 'logos/electrical-department.png',
    'Electronics & Comm.'    => 'logos/ec-department.png',
];

include_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section id="about" class="hero govt-hero" aria-label="Campus Showcase">
    <!-- Hero Slides -->
    <div class="hero-slider" id="heroSlider">
        <?php foreach ($heroSlides as $i => $slide):
            $imgUrl = $slide['image_url'] ?? '';
            if (!empty($imgUrl) && !file_exists(__DIR__ . '/' . $imgUrl)) {
                if (str_ends_with($imgUrl, '.webp') && file_exists(__DIR__ . '/' . preg_replace('/\.webp$/i', '.jpg', $imgUrl))) {
                    $imgUrl = preg_replace('/\.webp$/i', '.jpg', $imgUrl);
                } elseif (str_ends_with($imgUrl, '.jpg') && file_exists(__DIR__ . '/' . preg_replace('/\.jpg$/i', '.webp', $imgUrl))) {
                    $imgUrl = preg_replace('/\.jpg$/i', '.webp', $imgUrl);
                }
            }
        ?>
            <div class="hero-slide <?= ($i === 0) ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($imgUrl) ?>');"
                data-label="<?= htmlspecialchars($slide['label'] ?? '') ?>"></div>
        <?php endforeach; ?>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1 class="hero-title fade-in-up delay-1"><?= $heroSlides[0]['title'] ?? 'Welcome to <br> Government Engineering College, Modasa' ?></h1>
        <p class="hero-subtitle fade-in-up delay-2"><?= htmlspecialchars($heroSlides[0]['subtitle'] ?? 'Affiliated to Gujarat Technological University (GTU) • Approved by AICTE, New Delhi') ?></p>

        <div class="hero-buttons fade-in-up delay-3">
            <a href="<?= htmlspecialchars($heroSlides[0]['virtual_tour_url'] ?? '#') ?>" class="btn btn-primary"><i class="fas fa-street-view"></i> Virtual Tour</a>
        </div>
    </div>

    <!-- Slider Controls -->
    <button class="hero-nav hero-prev" id="heroPrevBtn" aria-label="Previous Slide">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="hero-nav hero-next" id="heroNextBtn" aria-label="Next Slide">
        <i class="fas fa-chevron-right"></i>
    </button>

    <!-- Slider Indicators -->
    <div class="hero-indicators" id="heroIndicators">
        <?php foreach ($heroSlides as $i => $slide): ?>
            <button class="hero-dot <?= ($i === 0) ? 'active' : '' ?>" data-index="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- News Ticker -->
<div class="news-ticker-container">
    <div class="ticker-title">Updates</div>
    <div class="ticker-content">
        <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
            <?php if (!empty($newsTickers)): ?>
            <?php foreach ($newsTickers as $tick): ?>
                <span><?= htmlspecialchars($tick['message']) ?></span>
            <?php endforeach; ?>
            <?php else: ?>
                <span>Welcome to Government Engineering College, Modasa (GEC Modasa).</span>
            <?php endif; ?>
        </marquee>
    </div>
</div>

<!-- Notices & Events Grid -->
<section id="events" class="section container two-col-layout">
    <div class="notice-board">
        <div class="section-header">
            <h4>Notice Board</h4>
            <a href="#" class="view-all">View All</a>
        </div>
        <div class="notice-scroll-container">
            <?php if (!empty($noticesList)): ?>
            <div class="notice-marquee<?= (count($noticesList) > 4) ? ' is-scrolling' : '' ?>">
                <?php
                // Helper function to render notice rows
                $renderNoticeItems = function($notices) {
                    foreach ($notices as $row) {
                        $dateTs = !empty($row['publish_date']) ? strtotime($row['publish_date']) : time();
                        $day = date('d', $dateTs);
                        $month = date('M', $dateTs);
                        $badge = $row['badge'] ?? 'None';
                        $link = (!empty($row['link_url']) && $row['link_url'] !== '#') ? htmlspecialchars($row['link_url']) : '#';
                        $target = ($link !== '#') ? ' target="_blank"' : '';
                        echo '<li>';
                        echo '<div class="date"><span class="day">' . $day . '</span><span class="month">' . $month . '</span></div>';
                        echo '<div class="notice-text">';
                        echo '<a href="' . $link . '"' . $target . '>' . htmlspecialchars($row['title']) . '</a>';
                        if ($badge === 'New') {
                            echo '<span class="badge new">New</span>';
                        } elseif ($badge === 'Urgent') {
                            echo '<span class="badge new">Urgent</span>';
                        }
                        echo '</div>';
                        echo '</li>';
                    }
                };
                ?>
                <ul class="notice-list">
                    <?php $renderNoticeItems($noticesList); ?>
                </ul>
                <?php if (count($noticesList) > 4): ?>
                <ul class="notice-list" aria-hidden="true">
                    <?php $renderNoticeItems($noticesList); ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Events -->
    <div class="recent-events-card">
        <div class="section-header">
            <h4>Recent Events</h4>
            <a href="college-activities" class="view-all">All Events</a>
        </div>
        <div class="events-slider-container">
            <?php if (!empty($recentEvents)): ?>
            <div class="events-slider" id="eventsSlider">
                <?php foreach ($recentEvents as $ev): 
                    $evId = !empty($ev['id']) ? $ev['id'] : '';
                    $evLink = $evId ? 'college-activities.php?event=' . urlencode($evId) : 'college-activities.php';
                ?>
                <div class="event-slide">
                    <img src="<?= htmlspecialchars($ev['image_url']) ?>" alt="<?= htmlspecialchars($ev['title']) ?>" onerror="this.src='images/hero_campus_1.jpg'">
                    <div class="slide-content">
                        <h4><?= htmlspecialchars($ev['title']) ?></h4>
                        <p><?= htmlspecialchars($ev['description']) ?></p>
                        <a href="<?= htmlspecialchars($evLink) ?>" class="view-full-btn">View Full <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="slider-dots" id="sliderDots">
                <!-- Dynamic Indicators -->
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Gallery -->
    <div class="latest-shots-card">
        <div class="section-header">
            <h4>Latest Shots</h4>
            <a href="#" class="view-all">View Gallery</a>
        </div>
        <div class="shots-slider-container">
            <div class="shots-slider" id="shotsSlider">
                <?php foreach ($latestShots as $shot): ?>
                <div class="shot-slide">
                    <div class="shot-img-wrapper">
                        <img src="<?= htmlspecialchars($shot['image_url']) ?>" alt="<?= htmlspecialchars($shot['title']) ?>">
                    </div>
                    <div class="shot-content">
                        <h4><?= htmlspecialchars($shot['title']) ?></h4>
                        <p><?= htmlspecialchars($shot['description']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="slider-dots" id="shotsSliderDots">
                <!-- Dynamic Indicators -->
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section id="departments" class="section dept-section">
    <div class="full-width-container">
        <div class="dept-header">
            <span class="dept-kicker">Academic Excellence</span>
            <h2 class="dept-heading">Our Departments</h2>
            <p class="dept-lead">Explore undergraduate and postgraduate engineering programs shaping skilled professionals across nine core disciplines.</p>
        </div>
        <div class="dept-wrapper" id="deptWrapper">
            <button type="button" class="scroll-btn dept-btn left-btn" id="deptLeftBtn" aria-label="Previous Department">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="dept-grid" id="deptGrid">
                <?php
                $deptUrlMap = [
                    'CE'    => 'departments/computer/',
                    'IT'    => 'departments/information-technology/',
                    'EE'    => 'departments/electrical/',
                    'ME'    => 'departments/mechanical/',
                    'AE'    => 'departments/automobile/',
                    'CIVIL' => 'departments/civil/',
                    'AM'    => 'departments/applied-mechanics/',
                    'EC'    => 'departments/electronics-and-communication/',
                    'SH'    => 'departments/science-and-humanities/'
                ];
                $deptColorMap = [
                    'IT'    => 'dept-it',
                    'CE'    => 'dept-ce',
                    'EE'    => 'dept-ee',
                    'EC'    => 'dept-ec',
                    'AE'    => 'dept-ae',
                    'CIVIL' => 'dept-civil',
                    'ME'    => 'dept-me',
                    'AM'    => 'dept-am',
                    'SH'    => 'dept-sh'
                ];

                foreach ($departmentsList as $deptIndex => $dept):
                    $deptCode = strtoupper(trim($dept['code'] ?? ''));
                    $deptName = trim($dept['name'] ?? '');
                    $colorClass = $deptColorMap[$deptCode] ?? 'dept-default';
                    $featuredClass = ($deptIndex === 1) ? ' is-featured' : '';
                    $resolvedUrl = (!empty($dept['learn_more_url']) && $dept['learn_more_url'] !== '#')
                        ? $dept['learn_more_url']
                        : ($deptUrlMap[$deptCode] ?? '#');
                ?>
                <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="dept-card <?= $colorClass . $featuredClass ?>" <?= ($resolvedUrl === '#') ? 'tabindex="-1" aria-disabled="true" onclick="return false;"' : '' ?> style="cursor: <?= ($resolvedUrl !== '#') ? 'pointer' : 'default' ?>;">
                    <div class="dept-icon">
                        <?php if (!empty($deptLogos[$dept['name']]) && file_exists(__DIR__ . '/' . $deptLogos[$dept['name']])): ?>
                            <img src="<?= htmlspecialchars($deptLogos[$dept['name']]) ?>" alt="<?= htmlspecialchars($dept['name']) ?> Icon" class="dept-img-icon">
                        <?php else: ?>
                            <i class="<?= htmlspecialchars($dept['icon_class'] ?? 'fas fa-graduation-cap') ?>"></i>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($dept['name']) ?></h3>
                </a>
                <?php endforeach; ?>
            </div>
            <button type="button" class="scroll-btn dept-btn right-btn" id="deptRightBtn" aria-label="Next Department">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</section>

<?php if (!empty($alumniList)): ?>
<!-- Alumni Section -->
<section id="alumni" class="section alumni-section">
    <div class="full-width-container">
        <div class="alumni-header">
            <span class="alumni-kicker">Alumni Network</span>
            <h2 class="alumni-heading">Our Proud Alumni</h2>
            <p class="alumni-lead">Graduates of Government Engineering College, Modasa leading innovation across global technology, research, and industry.</p>
        </div>

        <div class="alumni-wrapper" id="alumniWrapper">
            <button type="button" class="scroll-btn alumni-nav-btn left-btn" id="alumniLeftBtn" aria-label="Previous Alumni">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="alumni-carousel" id="alumniCarousel" tabindex="0" aria-label="Notable alumni showcase">
                <?php foreach ($alumniList as $alumnus):
                    $rawPhoto = trim((string)($alumnus['photo_url'] ?? ''));
                    if ($rawPhoto === '') {
                        $photoSrc = 'images/avatar_placeholder.svg';
                    } elseif (strpos($rawPhoto, 'http://') === 0 || strpos($rawPhoto, 'https://') === 0 || strpos($rawPhoto, '//') === 0) {
                        $photoSrc = $rawPhoto;
                    } else {
                        $photoSrc = ltrim(str_replace(['../', '..\\'], '', $rawPhoto), '/');
                    }
                    $branch = trim((string)($alumnus['branch'] ?? ''));
                    $gradYear = trim((string)($alumnus['graduation_year'] ?? ''));
                    $company = trim((string)($alumnus['company'] ?? ''));
                ?>
                <article class="alumni-card">
                    <div class="alumni-avatar">
                        <img src="<?= htmlspecialchars($photoSrc) ?>"
                             alt="<?= htmlspecialchars($alumnus['name'] ?? 'GECM Alumnus') ?>"
                             loading="lazy"
                             width="88"
                             height="88"
                             onerror="this.onerror=null;this.src='images/avatar_placeholder.svg';">
                    </div>
                    <h3 class="alumni-name"><?= htmlspecialchars($alumnus['name'] ?? '') ?></h3>
                    <?php if ($branch !== '' || ($gradYear !== '' && (int)$gradYear > 0)): ?>
                    <p class="alumni-batch">
                        <?php if ($branch !== ''): ?>
                        <span class="alumni-branch"><?= htmlspecialchars($branch) ?></span>
                        <?php endif; ?>
                        <?php if ($branch !== '' && $gradYear !== '' && (int)$gradYear > 0): ?>
                        <span class="alumni-meta-dot" aria-hidden="true"></span>
                        <?php endif; ?>
                        <?php if ($gradYear !== '' && (int)$gradYear > 0): ?>
                        <span class="alumni-year">Batch <?= htmlspecialchars($gradYear) ?></span>
                        <?php endif; ?>
                    </p>
                    <?php endif; ?>
                    <?php if ($company !== ''): ?>
                    <div class="alumni-company-box">
                        <i class="fas fa-briefcase alumni-company-icon" aria-hidden="true"></i>
                        <span class="alumni-company"><?= htmlspecialchars($company) ?></span>
                    </div>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
            <button type="button" class="scroll-btn alumni-nav-btn right-btn" id="alumniRightBtn" aria-label="Next Alumni">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
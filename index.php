<?php
$page_title = "Government Engineering College, Modasa";
$active_page = "home";
$extra_css = "css/home.css";
$extra_js = "js/home.js";

// Database connection & Application Cache Layer
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/cache_helper.php';
$pdo = getDBConnection();

// Fetch content via Cache-Aside (2m TTL + instant admin invalidation + stale fallback on DB outage)
$homeBundle = gecmCacheRemember('homepage_bundle', 120, function () use ($pdo) {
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

// Fallback alumni (official GEC Modasa Notable Alumni)
if ($alumniList === null) {
    $alumniList = [
        [
            'photo_url' => 'uploads/alumni/balmukund_patel.jpg',
            'name' => 'Shri Balmukund N. Patel',
            'branch' => 'Mechanical Engg.',
            'graduation_year' => '1998',
            'company' => 'Indian Administrative Service (IAS)'
        ],
        [
            'photo_url' => 'uploads/alumni/rp_patel.jpg',
            'name' => 'Shri R. P. Patel',
            'branch' => 'Civil Engg.',
            'graduation_year' => '1998',
            'company' => 'Indian Administrative Service (IAS)'
        ],
        [
            'photo_url' => 'uploads/alumni/nikunj_patel.jpg',
            'name' => 'Mr. Nikunj Patel',
            'branch' => '',
            'graduation_year' => '',
            'company' => 'Founder & CEO, APS - Australian Premium Solar'
        ],
        [
            'photo_url' => 'uploads/alumni/Prakash_Patel.jpg',
            'name' => 'Mr. Prakash Tulsibhai Patel',
            'branch' => 'Electrical Engg.',
            'graduation_year' => '1997',
            'company' => 'Executive Engineer (Elect), Ahmedabad Electrical Division, Road & Building Dept.'
        ],
        [
            'photo_url' => 'uploads/alumni/Chintan_Joshi.jpg',
            'name' => 'Mr. Chintan Joshi',
            'branch' => '',
            'graduation_year' => '',
            'company' => 'Technical Program Manager at Google | Ex-Flipkart, Thales & Eightfold.ai'
        ],
        [
            'photo_url' => 'uploads/alumni/Ashish_Soni.jpg',
            'name' => 'Mr. Ashish Soni',
            'branch' => '',
            'graduation_year' => '',
            'company' => 'Scientist/Engineer, Space Applications Centre, ISRO, Ahmedabad'
        ],
        [
            'photo_url' => 'uploads/alumni/Sanjay_Upadhyay.jpeg',
            'name' => 'Dr. Sanjay H. Upadhyay',
            'branch' => '',
            'graduation_year' => '',
            'company' => 'Professor, IIT Roorkee'
        ],
        [
            'photo_url' => 'uploads/alumni/Jaimin_Rami.jpg',
            'name' => 'Mr. Jaimin Rami',
            'branch' => 'Mechanical Engg.',
            'graduation_year' => '',
            'company' => 'Scientist & Head of Vibration Testing Facility, SAC, ISRO'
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

$preload_hero_image = '';
if (!empty($heroSlides[0]['image_url'])) {
    $firstHeroImg = $heroSlides[0]['image_url'];
    if (!file_exists(__DIR__ . '/' . $firstHeroImg)) {
        if (str_ends_with($firstHeroImg, '.webp') && file_exists(__DIR__ . '/' . preg_replace('/\.webp$/i', '.jpg', $firstHeroImg))) {
            $firstHeroImg = preg_replace('/\.webp$/i', '.jpg', $firstHeroImg);
        } elseif (str_ends_with($firstHeroImg, '.jpg') && file_exists(__DIR__ . '/' . preg_replace('/\.jpg$/i', '.webp', $firstHeroImg))) {
            $firstHeroImg = preg_replace('/\.jpg$/i', '.webp', $firstHeroImg);
        }
    }
    $preload_hero_image = $firstHeroImg;
}

include_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<?php
$splitHeroTitle = static function ($rawTitle) {
    $parts = preg_split('/<br\s*\/?>/i', (string)$rawTitle);
    $cleanParts = [];
    if (is_array($parts)) {
        foreach ($parts as $part) {
            $trimmed = trim(html_entity_decode(strip_tags($part), ENT_QUOTES, 'UTF-8'));
            if ($trimmed !== '') {
                $cleanParts[] = $trimmed;
            }
        }
    }
    if (count($cleanParts) >= 2 && strlen($cleanParts[0]) <= 32) {
        return [
            'welcome'  => $cleanParts[0],
            'headline' => implode(' ', array_slice($cleanParts, 1))
        ];
    }
    $plain = trim(html_entity_decode(strip_tags((string)$rawTitle), ENT_QUOTES, 'UTF-8'));
    if (preg_match('/^(welcome(?:\s+to)?)\s+(.+)$/i', $plain, $matches)) {
        return [
            'welcome'  => trim($matches[1]),
            'headline' => trim($matches[2])
        ];
    }
    return [
        'welcome'  => '',
        'headline' => $plain
    ];
};

$defaultHeroTitle    = $heroSlides[0]['title'] ?? 'Welcome to <br> Government Engineering College, Modasa';
$defaultHeroSubtitle = $heroSlides[0]['subtitle'] ?? 'Affiliated to Gujarat Technological University (GTU) • Approved by AICTE, New Delhi';
$defaultHeroTourUrl  = $heroSlides[0]['virtual_tour_url'] ?? '#';
$initialHeroText     = $splitHeroTitle($defaultHeroTitle);
?>
<main id="main-content">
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
            $slideRawTitle = !empty(trim((string)($slide['title'] ?? ''))) ? $slide['title'] : $defaultHeroTitle;
            $slideParts    = $splitHeroTitle($slideRawTitle);
            $slideSub      = !empty(trim((string)($slide['subtitle'] ?? ''))) ? $slide['subtitle'] : $defaultHeroSubtitle;
            $slideTour     = !empty(trim((string)($slide['virtual_tour_url'] ?? ''))) ? $slide['virtual_tour_url'] : $defaultHeroTourUrl;
        ?>
            <div class="hero-slide <?= ($i === 0) ? 'active' : '' ?>"
                data-label="<?= htmlspecialchars($slide['label'] ?? '') ?>"
                data-welcome="<?= htmlspecialchars($slideParts['welcome']) ?>"
                data-title="<?= htmlspecialchars($slideParts['headline']) ?>"
                data-subtitle="<?= htmlspecialchars($slideSub) ?>"
                data-tour-url="<?= htmlspecialchars($slideTour) ?>">
                <img src="<?= htmlspecialchars($imgUrl) ?>"
                     alt=""
                     aria-hidden="true"
                     class="hero-slide-img"
                     width="1600"
                     height="900"
                     <?= ($i === 0) ? 'fetchpriority="high" loading="eager" decoding="sync"' : 'loading="lazy" decoding="async"' ?>>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content" id="heroContent">
        <p class="hero-welcome-text" id="heroWelcomeText"<?= ($initialHeroText['welcome'] === '') ? ' style="display: none;"' : '' ?>><?= htmlspecialchars($initialHeroText['welcome']) ?></p>
        <h1 class="hero-title" id="heroTitle"><?= htmlspecialchars($initialHeroText['headline']) ?></h1>
        <p class="hero-subtitle" id="heroSubtitle"><?= htmlspecialchars($defaultHeroSubtitle) ?></p>

        <!-- Virtual Tour button commented out for later use
        <div class="hero-buttons" id="heroButtons">
            <a href="<?= htmlspecialchars($defaultHeroTourUrl) ?>" id="heroTourBtn" class="btn btn-primary"><i class="fas fa-street-view"></i> Virtual Tour</a>
        </div>
        -->
    </div>

    <!-- Slider Controls -->
    <button type="button" class="hero-nav hero-prev" id="heroPrevBtn" aria-label="Previous Slide">
        <i class="fas fa-chevron-left" aria-hidden="true"></i>
    </button>
    <button type="button" class="hero-nav hero-next" id="heroNextBtn" aria-label="Next Slide">
        <i class="fas fa-chevron-right" aria-hidden="true"></i>
    </button>

    <!-- Slider Indicators -->
    <div class="hero-indicators" id="heroIndicators">
        <?php foreach ($heroSlides as $i => $slide): ?>
            <button type="button" class="hero-dot <?= ($i === 0) ? 'active' : '' ?>" data-index="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- News Ticker -->
<div class="news-ticker-container">
    <div class="ticker-title">Updates</div>
    <div class="ticker-content">
        <div class="ticker-track" role="region" aria-label="Latest Updates">
            <div class="ticker-strip">
                <?php if (!empty($newsTickers)): ?>
                <?php foreach ($newsTickers as $tick): ?>
                    <span><?= htmlspecialchars($tick['message']) ?></span>
                <?php endforeach; ?>
                <?php else: ?>
                    <span>Welcome to Government Engineering College, Modasa (GEC Modasa).</span>
                <?php endif; ?>
            </div>
            <div class="ticker-strip" aria-hidden="true">
                <?php if (!empty($newsTickers)): ?>
                <?php foreach ($newsTickers as $tick): ?>
                    <span><?= htmlspecialchars($tick['message']) ?></span>
                <?php endforeach; ?>
                <?php else: ?>
                    <span>Welcome to Government Engineering College, Modasa (GEC Modasa).</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Notices & Events Grid -->
<section id="events" class="section events-hub-section">
    <div class="container">
        <div class="events-hub-header">
            <span class="events-hub-kicker">Campus Highlights</span>
            <h2 class="events-hub-heading">Notices &amp; Events</h2>
            <p class="events-hub-lead">Stay updated with official circulars, upcoming campus activities, and glimpses of life at GEC Modasa.</p>
        </div>
        <div class="two-col-layout">
    <div class="notice-board">
        <div class="section-header">
            <h3>Notice Board</h3>
            <button type="button" class="view-all" id="openNoticesModalBtn" aria-haspopup="dialog" aria-controls="noticesModal">View All</button>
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
                        $rawLink = trim((string)($row['link_url'] ?? ''));
                        $hasLink = ($rawLink !== '' && $rawLink !== '#');
                        echo '<li>';
                        echo '<div class="date"><span class="day">' . $day . '</span><span class="month">' . $month . '</span></div>';
                        echo '<div class="notice-text">';
                        if ($hasLink) {
                            echo '<a href="' . htmlspecialchars($rawLink) . '" target="_blank" rel="noopener noreferrer">' . htmlspecialchars($row['title']) . '</a>';
                        } else {
                            echo '<span class="notice-plain-title">' . htmlspecialchars($row['title']) . '</span>';
                        }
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
            <h3>Recent Events</h3>
            <a href="activities/college-activities" class="view-all">All Events</a>
        </div>
        <div class="events-slider-container">
            <?php if (!empty($recentEvents)): ?>
            <div class="events-slider" id="eventsSlider">
                <?php foreach ($recentEvents as $ev): 
                    $evId = !empty($ev['id']) ? $ev['id'] : '';
                    $evLink = $evId ? 'activities/college-activities.php?event=' . urlencode($evId) : 'activities/college-activities.php';
                    $evImg = trim((string)($ev['image_url'] ?? ''));
                    if ($evImg !== '' && strpos($evImg, 'http') !== 0 && !file_exists(__DIR__ . '/' . ltrim($evImg, '/'))) {
                        $evImg = '';
                    }
                ?>
                <div class="event-slide">
                    <?php if ($evImg !== ''): ?>
                        <div class="event-media">
                            <img src="<?= htmlspecialchars($evImg) ?>" alt="<?= htmlspecialchars($ev['title']) ?>" loading="lazy" decoding="async" onerror="this.parentElement.classList.add('event-media--empty'); this.remove();">
                        </div>
                    <?php else: ?>
                        <div class="event-media event-media--empty" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="slide-content">
                        <h4><?= htmlspecialchars($ev['title']) ?></h4>
                        <p><?= htmlspecialchars($ev['description']) ?></p>
                        <a href="<?= htmlspecialchars($evLink) ?>" class="view-full-btn" aria-label="View event details for <?= htmlspecialchars($ev['title']) ?>">View Event Details <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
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
            <h3>Latest Shots</h3>
            <button type="button" class="view-all" id="openGalleryModalBtn" aria-haspopup="dialog" aria-controls="galleryModal">View Gallery</button>
        </div>
        <div class="shots-slider-container">
            <div class="shots-slider" id="shotsSlider">
                <?php if (!empty($latestShots)): ?>
                <?php foreach ($latestShots as $shotIdx => $shot): ?>
                <div class="shot-slide" data-shot-index="<?= (int)$shotIdx ?>" role="button" tabindex="0" aria-label="View <?= htmlspecialchars($shot['title']) ?> in gallery">
                    <div class="shot-img-wrapper">
                        <img src="<?= htmlspecialchars($shot['image_url']) ?>" alt="<?= htmlspecialchars($shot['title']) ?>" loading="lazy" decoding="async" onerror="this.src='images/hero_campus_1.jpg'">
                    </div>
                    <div class="shot-content">
                        <h4><?= htmlspecialchars($shot['title']) ?></h4>
                        <p><?= htmlspecialchars($shot['description']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="slider-dots" id="shotsSliderDots">
                <!-- Dynamic Indicators -->
            </div>
        </div>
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

                if (is_array($departmentsList) && count($departmentsList) > 1) {
                    $deptDisplayOrder = [
                        'CE'    => 1,
                        'ME'    => 2,
                        'AE'    => 3,
                        'IT'    => 4,
                        'EE'    => 5,
                        'SH'    => 6,
                        'CIVIL' => 7,
                        'EC'    => 8,
                        'AM'    => 9
                    ];
                    usort($departmentsList, static function ($a, $b) use ($deptDisplayOrder) {
                        $codeA = strtoupper(trim((string)($a['code'] ?? '')));
                        $codeB = strtoupper(trim((string)($b['code'] ?? '')));
                        $posA = $deptDisplayOrder[$codeA] ?? 99;
                        $posB = $deptDisplayOrder[$codeB] ?? 99;
                        if ($posA !== $posB) {
                            return $posA <=> $posB;
                        }
                        return strcasecmp(trim((string)($a['name'] ?? '')), trim((string)($b['name'] ?? '')));
                    });
                }

                foreach ($departmentsList as $deptIndex => $dept):
                    $deptCode = strtoupper(trim($dept['code'] ?? ''));
                    $deptName = trim($dept['name'] ?? '');
                    $colorClass = $deptColorMap[$deptCode] ?? 'dept-default';
                    $waveAltClass = ($deptIndex % 2 === 1) ? ' wave-alt' : '';
                    $resolvedUrl = (!empty($dept['learn_more_url']) && $dept['learn_more_url'] !== '#')
                        ? $dept['learn_more_url']
                        : ($deptUrlMap[$deptCode] ?? '#');
                ?>
                <a href="<?= htmlspecialchars($resolvedUrl) ?>" class="dept-card <?= $colorClass . $waveAltClass ?>" <?= ($resolvedUrl === '#') ? 'tabindex="-1" aria-disabled="true" onclick="return false;"' : '' ?> style="cursor: <?= ($resolvedUrl !== '#') ? 'pointer' : 'default' ?>;">
                    <svg class="dept-card-waves" viewBox="0 0 320 240" preserveAspectRatio="none" aria-hidden="true">
                        <g class="wave-group-tl">
                            <path class="wave-mid" d="M 0 0 L 205 0 C 178 26 134 32 96 52 C 58 72 26 98 0 124 Z" />
                            <path class="wave-deep" d="M 0 0 L 168 0 C 146 42 108 56 72 74 C 42 89 18 110 0 142 Z" />
                            <path class="wave-light" d="M 0 0 L 126 0 C 118 32 88 46 56 64 C 30 78 12 96 0 116 Z" />
                        </g>
                        <g class="wave-group-br">
                            <path class="wave-mid" d="M 320 240 L 112 240 C 142 214 186 208 224 188 C 262 168 294 142 320 114 Z" />
                            <path class="wave-deep" d="M 320 240 L 148 240 C 172 198 212 184 248 166 C 278 151 302 128 320 96 Z" />
                            <path class="wave-light" d="M 320 240 L 194 240 C 206 210 236 196 268 178 C 292 164 308 144 320 124 Z" />
                        </g>
                    </svg>
                    <div class="dept-icon">
                        <?php if (!empty($deptLogos[$dept['name']]) && file_exists(__DIR__ . '/' . $deptLogos[$dept['name']])): ?>
                            <img src="<?= htmlspecialchars($deptLogos[$dept['name']]) ?>" alt="<?= htmlspecialchars($dept['name']) ?> Icon" class="dept-img-icon" width="54" height="54" loading="lazy" decoding="async">
                        <?php else: ?>
                            <i class="<?= htmlspecialchars($dept['icon_class'] ?? 'fas fa-graduation-cap') ?>"></i>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($dept['name']) ?></h3>
                    <span class="dept-explore-hint" aria-hidden="true">Explore <i class="fas fa-arrow-right"></i></span>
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
                    <?php
                    $displayBranch = ($branch !== '') ? $branch : 'GEC Modasa';
                    $displayBadge  = ($gradYear !== '' && (int)$gradYear > 0) ? ('Batch ' . $gradYear) : 'Notable Alumnus';
                    ?>
                    <p class="alumni-batch">
                        <span class="alumni-branch"><?= htmlspecialchars($displayBranch) ?></span>
                        <span class="alumni-meta-dot" aria-hidden="true"></span>
                        <span class="alumni-year"><?= htmlspecialchars($displayBadge) ?></span>
                    </p>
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
</main>

<!-- All Notices Popup Modal -->
<div class="home-modal-backdrop" id="noticesModal" role="dialog" aria-modal="true" aria-labelledby="noticesModalTitle" hidden>
    <div class="home-modal-dialog home-modal-notices">
        <div class="home-modal-header">
            <div class="home-modal-title-wrap">
                <h3 class="home-modal-title" id="noticesModalTitle">All Official Notices &amp; Circulars</h3>
                <span class="home-modal-count" id="noticesModalCount"><?= is_array($noticesList) ? count($noticesList) : 0 ?> Notices</span>
            </div>
            <button type="button" class="home-modal-close" data-modal-close="noticesModal" aria-label="Close notices popup">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="home-modal-toolbar">
            <div class="home-modal-search-box">
                <i class="fas fa-search" aria-hidden="true"></i>
                <input type="search" id="noticesModalSearch" placeholder="Search notices by title or date..." aria-label="Search notices">
            </div>
        </div>
        <div class="home-modal-body">
            <?php if (!empty($noticesList)): ?>
            <ul class="home-modal-notice-list" id="noticesModalList">
                <?php foreach ($noticesList as $row):
                    $dateTs = !empty($row['publish_date']) ? strtotime($row['publish_date']) : time();
                    $day = date('d', $dateTs);
                    $month = date('M', $dateTs);
                    $year = date('Y', $dateTs);
                    $fullDate = date('d M Y', $dateTs);
                    $badge = $row['badge'] ?? 'None';
                    $rawLink = trim((string)($row['link_url'] ?? ''));
                    $hasLink = ($rawLink !== '' && $rawLink !== '#');
                ?>
                <li class="home-modal-notice-item" data-search="<?= htmlspecialchars(strtolower(($row['title'] ?? '') . ' ' . $fullDate . ' ' . $badge)) ?>">
                    <div class="home-modal-notice-date">
                        <span class="day"><?= $day ?></span>
                        <span class="month"><?= $month ?></span>
                        <span class="year"><?= $year ?></span>
                    </div>
                    <div class="home-modal-notice-info">
                        <?php if ($hasLink): ?>
                        <a href="<?= htmlspecialchars($rawLink) ?>" target="_blank" rel="noopener noreferrer" class="home-modal-notice-link">
                            <span><?= htmlspecialchars($row['title']) ?></span>
                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                        <?php else: ?>
                        <span class="home-modal-notice-title"><?= htmlspecialchars($row['title']) ?></span>
                        <?php endif; ?>
                        <div class="home-modal-notice-meta">
                            <span>Published: <?= htmlspecialchars($fullDate) ?></span>
                            <?php if ($badge === 'New'): ?>
                            <span class="badge new">New</span>
                            <?php elseif ($badge === 'Urgent'): ?>
                            <span class="badge urgent">Urgent</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="home-modal-empty" id="noticesModalEmpty" hidden>No notices match your search.</p>
            <?php else: ?>
            <p class="home-modal-empty">No official notices available right now.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Campus Gallery Popup Modal -->
<div class="home-modal-backdrop" id="galleryModal" role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle" hidden>
    <div class="home-modal-dialog home-modal-gallery">
        <div class="home-modal-header">
            <div class="home-modal-title-wrap">
                <button type="button" class="home-modal-back" id="galleryBackBtn" hidden aria-label="Back to gallery grid">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> All Photos
                </button>
                <h3 class="home-modal-title" id="galleryModalTitle">Campus Gallery: Latest Shots</h3>
                <span class="home-modal-count" id="galleryModalCount"><?= is_array($latestShots) ? count($latestShots) : 0 ?> Photos</span>
            </div>
            <button type="button" class="home-modal-close" data-modal-close="galleryModal" aria-label="Close gallery popup">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="home-modal-body">
            <?php if (!empty($latestShots)): ?>
            <div class="home-gallery-grid" id="galleryModalGrid">
                <?php foreach ($latestShots as $idx => $shot): ?>
                <button type="button"
                        class="home-gallery-card"
                        data-gallery-index="<?= (int)$idx ?>"
                        data-image="<?= htmlspecialchars($shot['image_url']) ?>"
                        data-title="<?= htmlspecialchars($shot['title']) ?>"
                        data-description="<?= htmlspecialchars($shot['description'] ?? '') ?>">
                    <div class="home-gallery-thumb">
                        <img src="<?= htmlspecialchars($shot['image_url']) ?>" alt="<?= htmlspecialchars($shot['title']) ?>" loading="lazy" decoding="async" onerror="this.src='images/hero_campus_1.jpg'">
                    </div>
                    <div class="home-gallery-caption">
                        <h4><?= htmlspecialchars($shot['title']) ?></h4>
                        <p><?= htmlspecialchars($shot['description'] ?? '') ?></p>
                    </div>
                </button>
                <?php endforeach; ?>
            </div>
            <div class="home-gallery-viewer" id="galleryModalViewer" hidden>
                <div class="home-gallery-stage">
                    <button type="button" class="home-gallery-nav prev" id="galleryPrevBtn" aria-label="Previous photo">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <img id="galleryViewerImg" src="" alt="" onerror="this.src='images/hero_campus_1.jpg'">
                    <button type="button" class="home-gallery-nav next" id="galleryNextBtn" aria-label="Next photo">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="home-gallery-viewer-info">
                    <span class="home-gallery-viewer-counter" id="galleryViewerCounter"></span>
                    <h4 id="galleryViewerTitle"></h4>
                    <p id="galleryViewerDesc"></p>
                </div>
            </div>
            <?php else: ?>
            <p class="home-modal-empty">No campus photos available right now.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
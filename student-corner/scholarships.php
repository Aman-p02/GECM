<?php
$page_title = "Scholarships | Government Engineering College, Modasa";
$page_description = "Explore state and national scholarship schemes, institutional coordinators, committee members, and application guidelines at GEC Modasa.";
$active_page = 'scholarships';
$root_path = '../';
$extra_css = 'css/scholarships.css';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = $pdo ?? getDBConnection();

// Fetch active scholarship committee members from Admin Panel table
$committeeMembers = [];
$academicYear = '2025-26';

if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM scholarship_committee WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
        $committeeMembers = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        if (!empty($committeeMembers[0]['academic_year'])) {
            $academicYear = $committeeMembers[0]['academic_year'];
        }
    } catch (Exception $e) {
        $committeeMembers = [];
    }
}

// Default official committee data matching GEC Modasa records
if (empty($committeeMembers)) {
    $committeeMembers = [
        [
            'category' => 'Convener & Leadership',
            'faculty_name' => 'Prof. D. R. Tarachandani (Asso. Prof and Head, AM Dept.)',
            'role_duties' => 'Convener',
            'cabin_no' => 'Main Building'
        ],
        [
            'category' => 'Convener & Leadership',
            'faculty_name' => 'Prof. M. M. Bhunga (Asst. Prof, AM Dept)',
            'role_duties' => "Co-Convener\nMOMA Scholarship / NSP Scholarship\nSEBC Scholarship",
            'cabin_no' => '1217'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. V. A. Rathod (Asst. Prof, IT Dept)',
            'role_duties' => "SEBC/EBC (1st Year) / PM-Yashashvi\nM.E Comp Scholarship",
            'cabin_no' => '8216'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Sumit Banker (Asst. Prof, EE Dept)',
            'role_duties' => 'SEBC/EBC (1st Year) / BCK-79 / BCK-80',
            'cabin_no' => '7201'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Parul A. Bhura (Asst. Prof, CE Dept)',
            'role_duties' => 'SEBC/EBC (2nd Year) / PM-Yashashvi',
            'cabin_no' => '8112'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Sachin Ganchi (Asst. Prof, ME Dept)',
            'role_duties' => 'SEBC/EBC (2nd Year) / BCK-79 / BCK-80',
            'cabin_no' => '2108'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Shilpa A. Rana (Asst. Prof, EC Dept)',
            'role_duties' => 'SEBC/EBC (3rd Year) / PM-Yashashvi',
            'cabin_no' => '4117'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Sanket Bhatiya (Asst. Prof, ME Dept)',
            'role_duties' => 'SEBC/EBC (3rd Year) / BCK-79 / BCK-80',
            'cabin_no' => '6218-B'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Dron H. Chaudhari (Asst. Prof, Civil Dept)',
            'role_duties' => "SEBC/EBC (4th Year) / PM-Yashashvi\nM.E Civil Scholarship",
            'cabin_no' => '1220'
        ],
        [
            'category' => 'Co In-charge (SEBC Scholarship)',
            'faculty_name' => 'Prof. Dinesh B. Sathawara (Asst. Prof, AM Dept)',
            'role_duties' => 'SEBC/EBC (4th Year) / BCK-79 / BCK-80',
            'cabin_no' => '1130'
        ],
        [
            'category' => 'Co In-charge (SC / ST Scholarship)',
            'faculty_name' => 'Prof. H. I. Chaudhary (Asst. Prof, ME Dept)',
            'role_duties' => 'SC Scholarship / ST Scholarship',
            'cabin_no' => '6219-B'
        ],
        [
            'category' => 'Co In-charge (MYSY / CMSS Scholarship)',
            'faculty_name' => 'Prof. S. R. Patel (Asst. Prof, CE Dept)',
            'role_duties' => 'MYSY / CMSS Scholarship',
            'cabin_no' => 'CE-8115'
        ],
        [
            'category' => 'Co In-charge (MYSY / CMSS Scholarship)',
            'faculty_name' => 'Prof. N. V. Nagekar (Asst. Prof, CE Dept)',
            'role_duties' => 'MYSY / CMSS Scholarship',
            'cabin_no' => 'CE-8217'
        ],
        [
            'category' => 'Co In-charge (PMSS & Other Scholarship)',
            'faculty_name' => 'Prof. C. K. Bariya (Asst. Prof, EE Dept)',
            'role_duties' => 'PMSSS / Shram Vibhag / ONGC / Other Scholarships',
            'cabin_no' => '7201'
        ]
    ];
}

// Group committee members by category
$groupedCommittee = [];
foreach ($committeeMembers as $member) {
    $cat = $member['category'] ?? 'General Committee';
    $groupedCommittee[$cat][] = $member;
}

// Official Scholarship Portals
$scholarshipPortals = [
    [
        'title' => 'Digital Gujarat Portal',
        'kicker' => 'STATE PORTAL',
        'icon' => 'fa-landmark',
        'url' => 'https://www.digitalgujarat.gov.in/'
    ],
    [
        'title' => 'NSP Portal',
        'kicker' => 'NATIONAL SCHOLARSHIP PORTAL',
        'icon' => 'fa-globe',
        'url' => 'https://scholarships.gov.in/'
    ],
    [
        'title' => 'PMSSS',
        'kicker' => 'AICTE J&K AND LADAKH SCHEME',
        'icon' => 'fa-graduation-cap',
        'url' => 'https://www.aicte-india.org/bureaus/pms-jk'
    ],
    [
        'title' => 'Shram Vibhag',
        'kicker' => 'SANMAN GUJARAT PORTAL',
        'icon' => 'fa-hands-helping',
        'url' => 'https://sanman.gujarat.gov.in/'
    ],
    [
        'title' => 'MYSY',
        'kicker' => 'MUKHYAMANTRI YUVA SWAVALAMBAN',
        'icon' => 'fa-award',
        'url' => 'https://mysy.guj.nic.in/'
    ],
    [
        'title' => 'PM-USP',
        'kicker' => 'CENTRAL SECTOR SCHEME',
        'icon' => 'fa-university',
        'url' => 'https://scholarships.gov.in/'
    ]
];
?>

<div class="sch-page" id="mainContent">

    <!-- Page Hero Banner -->
    <header class="sch-hero">
        <div class="sch-container">
            <div class="sch-hero-intro sch-reveal">
                <span class="sch-kicker">STUDENT CORNER</span>
                <h1 class="sch-heading">Scholarships at GEC Modasa</h1>
                <p class="sch-lead">
                    Supporting students from diverse socio-economic backgrounds with state and national scholarship schemes, assisted by dedicated faculty coordinators for document verification and timely submission.
                </p>
            </div>

            <!-- Scannable Available Schemes Overview -->
            <div class="sch-schemes-grid">
                <div class="sch-scheme-box sch-reveal">
                    <div class="sch-scheme-head">
                        <span class="sch-scheme-icon"><i class="fas fa-award" aria-hidden="true"></i></span>
                        <h2 class="sch-scheme-title">Major State &amp; National Schemes</h2>
                    </div>
                    <div class="sch-scheme-tags">
                        <span class="sch-scheme-tag">MYSY</span>
                        <span class="sch-scheme-tag">Digital Gujarat (SC / ST / SEBC / EWS)</span>
                        <span class="sch-scheme-tag">PM-YASASVI</span>
                        <span class="sch-scheme-tag">BCK-79 / 80</span>
                        <span class="sch-scheme-tag">Shramyogi</span>
                        <span class="sch-scheme-tag">National Scholarship Portal (NSP)</span>
                    </div>
                </div>

                <div class="sch-scheme-box sch-reveal">
                    <div class="sch-scheme-head">
                        <span class="sch-scheme-icon"><i class="fas fa-graduation-cap" aria-hidden="true"></i></span>
                        <h2 class="sch-scheme-title">Special Schemes &amp; Coordinator Support</h2>
                    </div>
                    <div class="sch-scheme-tags">
                        <span class="sch-scheme-tag">PMSSS (J&amp;K &amp; Ladakh)</span>
                        <span class="sch-scheme-tag">Pragati (For Girls)</span>
                        <span class="sch-scheme-tag">AICTE-Swanath</span>
                    </div>
                    <p class="sch-scheme-note">
                        Faculty coordinators below assist with application, document verification, and deadlines. Official portal links are provided in the guidelines section.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="sch-container">

        <!-- Scholarship Committee Table Card -->
        <section class="sch-card sch-reveal" aria-label="Scholarship Committee Table">
            <div class="sch-card-header">
                <div class="sch-card-head-left">
                    <div class="sch-card-icon"><i class="fas fa-users-cog" aria-hidden="true"></i></div>
                    <div>
                        <span class="sch-card-kicker">COORDINATORS DIRECTORY</span>
                        <h2 class="sch-card-title">Scholarship Committee - Academic Year <?= htmlspecialchars($academicYear) ?></h2>
                    </div>
                </div>
                <span class="sch-count-badge"><?= count($committeeMembers) ?> Coordinators</span>
            </div>

            <!-- Desktop & Tablet Table -->
            <div class="sch-table-wrapper">
                <table class="sch-table">
                    <thead>
                        <tr>
                            <th style="width: 38%;">Name of Faculty/Staff</th>
                            <th style="width: 44%;">Role/Duties</th>
                            <th style="width: 18%;">Cabin No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupedCommittee as $groupName => $members): ?>
                            <?php if ($groupName !== 'Convener & Leadership' && $groupName !== 'General Committee'): ?>
                                <tr class="sch-group-row sch-reveal">
                                    <td colspan="3"><?= htmlspecialchars($groupName) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($members as $mem): ?>
                                <tr class="sch-reveal">
                                    <td>
                                        <div class="sch-faculty-name"><?= htmlspecialchars($mem['faculty_name']) ?></div>
                                    </td>
                                    <td>
                                        <div class="sch-role-text"><?= nl2br(htmlspecialchars($mem['role_duties'])) ?></div>
                                    </td>
                                    <td>
                                        <span class="sch-cabin-badge"><?= htmlspecialchars($mem['cabin_no']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Stacked Coordinator Cards (<= 680px) -->
            <div class="sch-mobile-list" aria-label="Scholarship Committee Mobile View">
                <?php foreach ($groupedCommittee as $groupName => $members): ?>
                    <?php if ($groupName !== 'Convener & Leadership' && $groupName !== 'General Committee'): ?>
                        <div class="sch-mobile-group sch-reveal"><?= htmlspecialchars($groupName) ?></div>
                    <?php endif; ?>

                    <?php foreach ($members as $mem): ?>
                        <div class="sch-mobile-card sch-reveal">
                            <div class="sch-mobile-top">
                                <div class="sch-faculty-name"><?= htmlspecialchars($mem['faculty_name']) ?></div>
                                <span class="sch-cabin-badge"><?= htmlspecialchars($mem['cabin_no']) ?></span>
                            </div>
                            <div class="sch-role-text"><?= nl2br(htmlspecialchars($mem['role_duties'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Guidelines for following Scholarships Section -->
        <section aria-label="Guidelines for Scholarships">
            <div class="sch-section-head sch-reveal">
                <span class="sch-kicker">OFFICIAL PORTALS</span>
                <h2 class="sch-section-heading">Guidelines for following Scholarships</h2>
            </div>

            <div class="sch-portals-grid">
                <?php foreach ($scholarshipPortals as $portal): ?>
                    <a href="<?= htmlspecialchars($portal['url']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="sch-portal-card sch-reveal"
                       title="Open <?= htmlspecialchars($portal['title']) ?> official portal">
                        <div class="sch-portal-top">
                            <div class="sch-portal-icon"><i class="fas <?= $portal['icon'] ?>" aria-hidden="true"></i></div>
                            <div>
                                <span class="sch-portal-kicker"><?= htmlspecialchars($portal['kicker']) ?></span>
                                <h3 class="sch-portal-title"><?= htmlspecialchars($portal['title']) ?></h3>
                            </div>
                        </div>
                        <div class="sch-portal-footer">
                            <span class="sch-portal-action">
                                <span>Visit Portal</span>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

    </main>

</div>

<script>
(function () {
    const pageRoot = document.getElementById('mainContent');
    if (!pageRoot) return;

    const revealItems = Array.from(pageRoot.querySelectorAll('.sch-reveal'));
    if (!revealItems.length) return;

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
        revealItems.forEach(function (el) {
            el.classList.add('is-revealed');
        });
        return;
    }

    pageRoot.classList.add('sch-anim-ready');

    const vh = window.innerHeight || document.documentElement.clientHeight;
    let initialDelayIdx = 0;

    const observer = new IntersectionObserver(function (entries, obs) {
        let batchIdx = 0;
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            const target = entry.target;
            const delay = Math.min(batchIdx * 55, 330);
            batchIdx += 1;
            setTimeout(function () {
                target.classList.add('is-revealed');
            }, delay);
            obs.unobserve(target);
        });
    }, {
        root: null,
        rootMargin: '0px 0px -24px 0px',
        threshold: 0.04
    });

    revealItems.forEach(function (el) {
        const style = window.getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (style.display === 'none' || (rect.width === 0 && rect.height === 0)) {
            el.classList.add('is-revealed');
            return;
        }
        if (rect.top < vh - 20 && rect.bottom > 0) {
            const delay = Math.min(40 + initialDelayIdx * 70, 380);
            initialDelayIdx += 1;
            setTimeout(function () {
                el.classList.add('is-revealed');
            }, delay);
        } else {
            observer.observe(el);
        }
    });
})();
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>

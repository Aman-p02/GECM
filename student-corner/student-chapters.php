<?php
$page_title = "Student Chapters | Government Engineering College, Modasa";
$active_page = 'student-chapters';
$root_path = '../';
$extra_css = 'css/student-chapters.css';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = $pdo ?? getDBConnection();
$projectRootDir = dirname(__DIR__);
$studentForms = gecmGetStudentFormsMap($pdo ?? null);

$isteListPdf = gecmResolveStudentFormPdf($studentForms, 'chapter_iste_list_pdf', $projectRootDir);

// Load optional chapter images & descriptions managed via Admin -> Student Chapters
$dbChaptersByKey = [
    'iste' => null,
    'iei-mech' => null,
    'iei-civil' => null
];
$extraChapters = [];

if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM student_chapters WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        foreach ($rows as $row) {
            $titleLower = strtolower(trim((string)($row['title'] ?? '')));
            if (strpos($titleLower, 'iste') !== false && !$dbChaptersByKey['iste']) {
                $dbChaptersByKey['iste'] = $row;
            } elseif (strpos($titleLower, 'iei') !== false && strpos($titleLower, 'mech') !== false && !$dbChaptersByKey['iei-mech']) {
                $dbChaptersByKey['iei-mech'] = $row;
            } elseif (strpos($titleLower, 'iei') !== false && strpos($titleLower, 'civil') !== false && !$dbChaptersByKey['iei-civil']) {
                $dbChaptersByKey['iei-civil'] = $row;
            } else {
                $extraChapters[] = $row;
            }
        }
    } catch (Exception $e) {
        // Table may not exist yet before first Admin visit; fallback gracefully
    }
}

function gecmResolveChapterImage(?array $row, string $fallbackRelPath, string $rootDir): ?string {
    if ($row && !empty($row['image_url'])) {
        $raw = trim((string)$row['image_url']);
        if (strpos($raw, 'http://') === 0 || strpos($raw, 'https://') === 0) {
            return $raw;
        }
        $rel = ltrim($raw, '/');
        if (is_file(rtrim($rootDir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel))) {
            return $rel;
        }
    }
    if ($fallbackRelPath !== '') {
        $rel = ltrim($fallbackRelPath, '/');
        if (is_file(rtrim($rootDir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel))) {
            return $rel;
        }
    }
    return null;
}

$isteImage = gecmResolveChapterImage($dbChaptersByKey['iste'], 'images/chapters/iste_certificate.jpg', $projectRootDir);
$ieiMechImage = gecmResolveChapterImage($dbChaptersByKey['iei-mech'], 'images/chapters/iei_mechanical.jpg', $projectRootDir);
$ieiCivilImage = gecmResolveChapterImage($dbChaptersByKey['iei-civil'], 'images/chapters/iei_civil.jpg', $projectRootDir);

$defaultIsteDesc = 'ISTE - The Indian Society for Technical Education is a national, professional, non-profit Society registered under the Indian Societies Registration Act of 1860. First started in 1941 as the Association of Principals of Technical Institutions (APTI), it was converted into "Indian Society for Technical Education" in 1968 with a view to enlarge its activities to advance the cause of Technology education.';
$defaultIeiMechDesc = "IEI Chapter - Mechanical Engineering Department - The Institution of Engineers (India) or IEI is the largest multidisciplinary professional body that encompasses 15 engineering disciplines and gives engineers a global platform to share professional interest. IEI has served the engineering fraternity for over nine decades. It provides a vast array of technical, professional and supporting services to the Government, Industries and the Engineering fraternity. The Institution has established R&D Centers at various locations in the country and also provides grant-in-aid to its members to conduct research and development on engineering subjects.\n\nThe Gujarat State Centre has been one of the active Centers of The Institution of Engineers (India) which is engaged successfully translating the objectives and ideals of IEI into practice.\n\n31 students from the Mechanical engineering Department have registered in this chapter.";
$defaultIeiCivilDesc = "IEI Chapter - Civil Engineering Department. The Institution of Engineers (India) or IEI is the largest multidisciplinary professional body that encompasses 15 engineering disciplines and gives engineers a global platform to share professional interest. IEI has served the engineering fraternity for over nine decades. It provides a vast array of technical, professional and supporting services to the Government, Industries and the Engineering fraternity. The Institution has established R&D Centers at various locations in the country and also provides grant-in-aid to its members to conduct research and development on engineering subjects.\n\nThe Gujarat State Centre has been one of the active Centers of The Institution of Engineers (India) which is engaged successfully translating the objectives and ideals of IEI into practice.\n\n40 students from the Civil engineering Department have registered in this chapter.";

$isteDesc = ($dbChaptersByKey['iste'] && trim((string)$dbChaptersByKey['iste']['description']) !== '')
    ? trim((string)$dbChaptersByKey['iste']['description'])
    : $defaultIsteDesc;
$ieiMechDesc = ($dbChaptersByKey['iei-mech'] && trim((string)$dbChaptersByKey['iei-mech']['description']) !== '')
    ? trim((string)$dbChaptersByKey['iei-mech']['description'])
    : $defaultIeiMechDesc;
$ieiCivilDesc = ($dbChaptersByKey['iei-civil'] && trim((string)$dbChaptersByKey['iei-civil']['description']) !== '')
    ? trim((string)$dbChaptersByKey['iei-civil']['description'])
    : $defaultIeiCivilDesc;
?>

<div class="chapters-page" id="mainContent">

    <!-- Sticky Sub-Navigation Bar (Matching Central Library & Departments) -->
    <nav class="chapters-subnav-bar" id="chaptersSubNav" aria-label="Student Chapters Navigation">
        <div class="chapters-nav-inner">
            <ul class="chapters-nav-list" role="tablist">
                <li class="chapters-nav-item active">
                    <button type="button" class="chapters-nav-link active" data-tab="iste" role="tab" aria-selected="true">
                        <span class="chapters-nav-text">ISTE</span>
                    </button>
                </li>
                <li class="chapters-nav-item">
                    <button type="button" class="chapters-nav-link" data-tab="iei-mech" role="tab" aria-selected="false">
                        <span class="chapters-nav-text">IEI (Mechanical)</span>
                    </button>
                </li>
                <li class="chapters-nav-item">
                    <button type="button" class="chapters-nav-link" data-tab="iei-civil" role="tab" aria-selected="false">
                        <span class="chapters-nav-text">IEI (Civil)</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Tab Content Container -->
    <main class="dept-main-content">
        <div class="dept-container">

            <!-- TAB 1: ISTE -->
            <section class="dept-tab-pane active" id="tab-iste" role="tabpanel">
                <div class="dept-about-hero dept-reveal">
                    <span class="dept-kicker">STUDENT CORNER</span>
                    <h1 class="dept-heading">Student Chapters</h1>
                    <p class="dept-tagline">
                        Professional engineering societies and institutional student chapters fostering technical leadership, innovation, and industry readiness.
                    </p>
                </div>

                <div class="chapters-split-layout">
                    <!-- Left: Certificate / Chapter Image -->
                    <div class="chapters-photo-card dept-reveal">
                        <?php if ($isteImage):
                            $isteSrc = (strpos($isteImage, 'http') === 0) ? $isteImage : ($root_path . $isteImage);
                        ?>
                            <div class="chapters-photo-trigger" tabindex="0" role="button" aria-label="View full ISTE Certificate image" data-lightbox-src="<?= htmlspecialchars($isteSrc) ?>" data-lightbox-caption="ISTE Institutional Membership Certificate (GJ-08)">
                                <img src="<?= htmlspecialchars($isteSrc) ?>" alt="ISTE Institutional Membership Certificate - Government Engineering College Modasa" class="chapters-photo-img">
                            </div>
                            <div class="chapters-photo-caption">
                                <h3 class="chapters-photo-title">ISTE Institutional Membership Certificate (GJ-08)</h3>
                            </div>
                        <?php else: ?>
                            <div class="chapters-photo-placeholder" aria-label="Reserved space for ISTE Certificate image">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                <span>ISTE Membership Certificate Photo</span>
                                <small>Upload chapter image from Admin Panel (Student Chapters) with title containing "ISTE".</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right: Details & Enrolled Students PDF -->
                    <div class="chapters-content-col">
                        <div class="dept-section-header dept-reveal">
                            <span class="dept-section-kicker">INDIAN SOCIETY FOR TECHNICAL EDUCATION</span>
                            <h2>ISTE Chapter</h2>
                        </div>

                        <div class="dept-story-body dept-reveal">
                            <p><?= nl2br(htmlspecialchars($isteDesc)) ?></p>
                        </div>

                        <!-- Admin Connected PDF: List of student Enrolled for ISTE Chapter -->
                        <div class="chapters-list-card dept-reveal">
                            <div class="chapters-list-info">
                                <div class="chapters-list-icon"><i class="fas fa-file-pdf" aria-hidden="true"></i></div>
                                <div>
                                    <span class="chapters-list-kicker">OFFICIAL MEMBER LIST</span>
                                    <h3 class="chapters-list-title">List of student Enrolled for ISTE Chapter</h3>
                                </div>
                            </div>
                            <?php if ($isteListPdf): ?>
                                <a href="<?= htmlspecialchars($root_path . $isteListPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="chapters-pdf-btn">
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                    <span>View Enrolled Students List</span>
                                </a>
                            <?php else: ?>
                                <button type="button" class="chapters-pdf-btn is-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Chapters">
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                    <span>View Enrolled Students List</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: IEI (MECHANICAL) -->
            <section class="dept-tab-pane" id="tab-iei-mech" role="tabpanel">
                <div class="chapters-split-layout">
                    <div class="chapters-photo-card dept-reveal">
                        <?php if ($ieiMechImage):
                            $mechSrc = (strpos($ieiMechImage, 'http') === 0) ? $ieiMechImage : ($root_path . $ieiMechImage);
                        ?>
                            <div class="chapters-photo-trigger" tabindex="0" role="button" aria-label="View full IEI Mechanical Certificate image" data-lightbox-src="<?= htmlspecialchars($mechSrc) ?>" data-lightbox-caption="IEI (Mechanical) Students' Chapter Certificate (383315/GECM/MC)">
                                <img src="<?= htmlspecialchars($mechSrc) ?>" alt="IEI Mechanical Students Chapter Certificate" class="chapters-photo-img">
                            </div>
                            <div class="chapters-photo-caption">
                                <h3 class="chapters-photo-title">IEI (Mechanical) Students' Chapter Certificate (383315/GECM/MC)</h3>
                            </div>
                        <?php else: ?>
                            <div class="chapters-photo-placeholder" aria-label="Reserved space for IEI Mechanical Certificate image">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                <span>IEI (Mechanical) Chapter Certificate Photo</span>
                                <small>Upload chapter image from Admin Panel (Student Chapters) with title containing "IEI Mechanical".</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="chapters-content-col">
                        <div class="dept-section-header dept-reveal">
                            <span class="dept-section-kicker">THE INSTITUTION OF ENGINEERS (INDIA)</span>
                            <h2>IEI (Mechanical)</h2>
                        </div>

                        <div class="dept-story-body dept-reveal">
                            <p><?= nl2br(htmlspecialchars($ieiMechDesc)) ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 3: IEI (CIVIL) -->
            <section class="dept-tab-pane" id="tab-iei-civil" role="tabpanel">
                <div class="chapters-split-layout">
                    <div class="chapters-photo-card dept-reveal">
                        <?php if ($ieiCivilImage):
                            $civilSrc = (strpos($ieiCivilImage, 'http') === 0) ? $ieiCivilImage : ($root_path . $ieiCivilImage);
                        ?>
                            <div class="chapters-photo-trigger" tabindex="0" role="button" aria-label="View full IEI Civil Certificate image" data-lightbox-src="<?= htmlspecialchars($civilSrc) ?>" data-lightbox-caption="IEI (Civil) Students' Chapter Certificate (383315/GECM/CV)">
                                <img src="<?= htmlspecialchars($civilSrc) ?>" alt="IEI Civil Students Chapter Certificate" class="chapters-photo-img">
                            </div>
                            <div class="chapters-photo-caption">
                                <h3 class="chapters-photo-title">IEI (Civil) Students' Chapter Certificate (383315/GECM/CV)</h3>
                            </div>
                        <?php else: ?>
                            <div class="chapters-photo-placeholder" aria-label="Reserved space for IEI Civil Certificate image">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                <span>IEI (Civil) Chapter Certificate Photo</span>
                                <small>Upload chapter image from Admin Panel (Student Chapters) with title containing "IEI Civil".</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="chapters-content-col">
                        <div class="dept-section-header dept-reveal">
                            <span class="dept-section-kicker">THE INSTITUTION OF ENGINEERS (INDIA)</span>
                            <h2>IEI (Civil)</h2>
                        </div>

                        <div class="dept-story-body dept-reveal">
                            <p><?= nl2br(htmlspecialchars($ieiCivilDesc)) ?></p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Lightbox Modal -->
    <div class="chapters-lightbox" id="chaptersLightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="chapters-lightbox-backdrop" id="chaptersLightboxBackdrop"></div>
        <div class="chapters-lightbox-dialog">
            <button type="button" class="chapters-lightbox-close" id="chaptersLightboxClose" aria-label="Close Lightbox">&times;</button>
            <div class="chapters-lightbox-media">
                <img src="" alt="" id="chaptersLightboxImg">
            </div>
            <div class="chapters-lightbox-info">
                <p class="chapters-lightbox-caption" id="chaptersLightboxCaption"></p>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navItems = document.querySelectorAll('.chapters-nav-list .chapters-nav-item');
    const navLinks = document.querySelectorAll('.chapters-nav-list .chapters-nav-link');
    const tabPanes = document.querySelectorAll('.dept-tab-pane');

    function updateSubnavTop() {
        const isMobile = window.innerWidth <= 991;
        if (isMobile) {
            document.documentElement.style.setProperty('--site-main-nav-height', '0px');
        } else {
            const mainNav = document.querySelector('.hdr-nav') || document.querySelector('.navbar');
            const h = mainNav ? mainNav.offsetHeight : 52;
            document.documentElement.style.setProperty('--site-main-nav-height', h + 'px');
        }
    }
    updateSubnavTop();
    window.addEventListener('resize', updateSubnavTop);

    function switchTab(targetTab) {
        navItems.forEach(item => item.classList.remove('active'));
        navLinks.forEach(link => {
            link.classList.remove('active');
            link.setAttribute('aria-selected', 'false');
        });
        tabPanes.forEach(pane => pane.classList.remove('active'));

        const activeBtn = document.querySelector('.chapters-nav-link[data-tab="' + targetTab + '"]');
        if (activeBtn) {
            activeBtn.classList.add('active');
            activeBtn.setAttribute('aria-selected', 'true');
            if (activeBtn.parentElement) activeBtn.parentElement.classList.add('active');
        }

        const activePane = document.getElementById('tab-' + targetTab);
        if (activePane) {
            activePane.classList.add('active');
            setupRevealElements(activePane);
        }
    }

    navLinks.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-tab');
            switchTab(target);
            if (history.pushState) {
                history.pushState(null, null, '#' + target);
            }
        });
    });

    const hashMap = { 'iste': 'iste', 'ieimech': 'iei-mech', 'iei-mech': 'iei-mech', 'ieicivil': 'iei-civil', 'iei-civil': 'iei-civil' };
    const hash = window.location.hash.replace('#', '').toLowerCase();
    if (hash && hashMap[hash]) {
        switchTab(hashMap[hash]);
    }

    // Lightbox setup
    const lightbox = document.getElementById('chaptersLightbox');
    const lightboxImg = document.getElementById('chaptersLightboxImg');
    const lightboxCaption = document.getElementById('chaptersLightboxCaption');
    const lightboxClose = document.getElementById('chaptersLightboxClose');
    const lightboxBackdrop = document.getElementById('chaptersLightboxBackdrop');

    function openLightbox(src, caption) {
        if (!lightbox || !lightboxImg) return;
        lightboxImg.src = src;
        lightboxImg.alt = caption || '';
        if (lightboxCaption) lightboxCaption.textContent = caption || '';
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.chapters-photo-trigger').forEach(trigger => {
        trigger.addEventListener('click', function () {
            openLightbox(this.getAttribute('data-lightbox-src'), this.getAttribute('data-lightbox-caption'));
        });
        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(this.getAttribute('data-lightbox-src'), this.getAttribute('data-lightbox-caption'));
            }
        });
    });

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightboxBackdrop) lightboxBackdrop.addEventListener('click', closeLightbox);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
            closeLightbox();
        }
    });

    // Scroll reveal
    let revealObserver = null;
    if ('IntersectionObserver' in window) {
        revealObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            rootMargin: '0px 0px -20px 0px',
            threshold: 0.02
        });
    }

    function setupRevealElements(container) {
        if (!container) return;
        const targets = container.querySelectorAll('.dept-reveal');
        const vh = window.innerHeight || document.documentElement.clientHeight;
        let idx = 0;
        targets.forEach(el => {
            if (el.classList.contains('is-revealed')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top < vh - 20 && rect.bottom > 0) {
                setTimeout(() => el.classList.add('is-revealed'), 50 + idx * 60);
                idx += 1;
                if (revealObserver) revealObserver.unobserve(el);
            } else if (revealObserver) {
                revealObserver.observe(el);
            } else {
                el.classList.add('is-revealed');
            }
        });
    }

    const initialPane = document.querySelector('.dept-tab-pane.active');
    if (initialPane) setupRevealElements(initialPane);
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

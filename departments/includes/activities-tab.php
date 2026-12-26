<?php
/**
 * Shared Dynamic Activities Component for Department Pages
 *
 * Requirements:
 * - $deptCode (string): e.g. 'IT', 'CE', 'CIVIL', 'ME', 'AE', 'AM', etc.
 * - $deptName (string): e.g. 'Information Technology'
 * - $root_path (string): relative path to root, e.g. '../../'
 */

if (!isset($pdo) || !$pdo) {
    if (file_exists(__DIR__ . '/../../includes/db.php')) {
        require_once __DIR__ . '/../../includes/db.php';
        $pdo = getDBConnection();
    } elseif (file_exists(__DIR__ . '/../includes/db.php')) {
        require_once __DIR__ . '/../includes/db.php';
        $pdo = getDBConnection();
    }
}

if (!function_exists('gecmFetchDeptTabCached')) {
    require_once __DIR__ . '/../../includes/cache_helper.php';
}
if (!function_exists('getActivityImages')) {
    require_once __DIR__ . '/../../includes/cell_activities_helper.php';
}

$deptCode = $deptCode ?? 'CE';
$deptName = $deptName ?? 'Department';
$root_path = $root_path ?? '../../';

$activitiesOffline = false;
$deptActivities = gecmFetchDeptTabCached('dept_activities', $deptCode, $pdo ?? null, function (PDO $conn, string $code) {
    $stmt = $conn->prepare("
        SELECT * FROM department_activities 
        WHERE dept_code = ? AND is_active = 1 
        ORDER BY COALESCE(activity_date, DATE(created_at)) DESC, id DESC
    ");
    $stmt->execute([$code]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}, $activitiesOffline);

$deptActYears = [];
foreach ($deptActivities as $actRow) {
    $yrSource = !empty($actRow['activity_date']) ? $actRow['activity_date'] : ($actRow['created_at'] ?? '');
    if (!empty($yrSource)) {
        $yrVal = date('Y', strtotime($yrSource));
        if (!in_array($yrVal, $deptActYears, true)) {
            $deptActYears[] = $yrVal;
        }
    }
}
rsort($deptActYears);
?>

<!-- Tab: Activities & Events -->
<section class="dept-tab-pane" id="tab-activities">
    <div class="dept-section-header">
        <span class="dept-section-kicker">STUDENT ENGAGEMENT &amp; EXPERIENTIAL LEARNING</span>
        <h2>Department Activities</h2>
        <p>Workshops, technical symposiums, industrial visits, expert lectures, and student enrichment programs conducted by <?= htmlspecialchars($deptName) ?>.</p>
    </div>

    <div class="dept-activities-wrapper">
        <?php if (empty($deptActivities)): ?>
            <div style="background: var(--dept-bg-subtle, #f8fafc); border: 1px solid var(--dept-border, #e2e8f0); border-radius: 6px; padding: 48px 24px; text-align: center; color: var(--dept-muted, #64748b); margin-top: 24px;">
                <i class="fas fa-calendar-alt" style="font-size: 36px; color: var(--dept-muted, #94a3b8); margin-bottom: 12px; display: block;"></i>
                <p style="font-size: 15px; margin: 0 0 6px 0; font-weight: 600; color: #1e293b;"><?= $activitiesOffline ? 'Database Connection Unavailable' : 'Department Activities Updating' ?></p>
                <p style="font-size: 13.5px; margin: 0; color: var(--dept-muted, #64748b);"><?= $activitiesOffline ? 'MySQL service is currently offline. Saved activities will reappear automatically once the database is running.' : 'No recent activities or events have been published for this department yet.' ?></p>
            </div>
        <?php else: ?>
            <!-- Year Filter & Total Count Toolbar -->
            <div class="dept-act-toolbar">
                <div class="dept-act-filter-group">
                    <label class="dept-act-filter-label" for="deptActYearFilter">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                        <span>Filter by Year</span>
                    </label>
                    <select id="deptActYearFilter" class="dept-act-year-select" aria-label="Filter department activities by year">
                        <option value="ALL">All Years (<?= count($deptActivities) ?>)</option>
                        <?php foreach ($deptActYears as $yrOpt): ?>
                            <option value="<?= htmlspecialchars($yrOpt) ?>"><?= htmlspecialchars($yrOpt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="dept-act-count-pill" aria-live="polite">
                    Showing <strong id="deptActVisibleCount"><?= count($deptActivities) ?></strong> of <strong><?= count($deptActivities) ?></strong> activities
                </div>
            </div>

            <!-- Editorial Activities Grid -->
            <div class="dept-activities-grid" id="deptActivitiesGrid">
                <?php foreach ($deptActivities as $act):
                    $images = getActivityImages($act, $root_path);
                    $photoSrc = !empty($images[0]) ? $images[0] : '';
                    $modalId = 'actModal_' . $act['id'];
                    $sliderId = 'deptTabSlider_' . $act['id'];
                    $yrSrc = !empty($act['activity_date']) ? $act['activity_date'] : ($act['created_at'] ?? '');
                    $actYear = !empty($yrSrc) ? date('Y', strtotime($yrSrc)) : '';
                ?>
                    <article class="activity-card" data-year="<?= htmlspecialchars($actYear) ?>">
                        <?php if ($photoSrc !== ''): ?>
                            <div class="activity-card-media" style="cursor: pointer;" onclick="openActivityModal('<?= $modalId ?>')">
                                <img src="<?= htmlspecialchars($photoSrc) ?>" alt="<?= htmlspecialchars($act['title']) ?>" loading="lazy" onerror="this.parentElement.classList.add('activity-card-media--empty'); this.remove();">
                                <?php if (count($images) > 1): ?>
                                    <span class="activity-card-photo-count" title="<?= count($images) ?> Photos">
                                        <i class="far fa-images"></i> <?= count($images) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="activity-card-media activity-card-media--empty" style="cursor: pointer;" onclick="openActivityModal('<?= $modalId ?>')" aria-hidden="true"></div>
                        <?php endif; ?>

                        <div class="activity-card-body">
                            <?php if (!empty($act['activity_date'])): ?>
                                <span class="activity-date">
                                    <?= date('M d, Y', strtotime($act['activity_date'])) ?>
                                </span>
                            <?php endif; ?>

                            <h3 class="activity-title"><?= htmlspecialchars($act['title']) ?></h3>

                            <p class="activity-desc">
                                <?= nl2br(htmlspecialchars(mb_strimwidth($act['description'], 0, 160, '...'))) ?>
                            </p>

                            <div class="activity-card-footer">
                                <button type="button" class="activity-btn-view" onclick="openActivityModal('<?= $modalId ?>')">
                                    <span>View Details</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                                <?php if (!empty($act['external_url']) && $act['external_url'] !== '#'): ?>
                                    <a href="<?= htmlspecialchars($act['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="act-card-link-mini dept-link-<?= strtolower($deptCode) ?>" title="View Document">
                                        <i class="fas fa-external-link-alt"></i> <span>View</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>

                    <!-- Full Details Modal for this Activity -->
                    <div class="activity-modal-backdrop" id="<?= $modalId ?>" role="dialog" aria-modal="true" aria-labelledby="<?= $modalId ?>_title">
                        <div class="activity-modal-dialog">
                            <div class="activity-modal-header">
                                <h3 class="activity-modal-title" id="<?= $modalId ?>_title"><?= htmlspecialchars($act['title']) ?></h3>
                                <button type="button" class="activity-modal-close" onclick="closeActivityModal('<?= $modalId ?>')" aria-label="Close dialog">&times;</button>
                            </div>
                            <?php if (!empty($images)): ?>
                                <?php if (count($images) === 1): ?>
                                    <div class="activity-modal-media">
                                        <img src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($act['title']) ?>">
                                    </div>
                                <?php else: ?>
                                    <div class="dept-act-slider" id="<?= $sliderId ?>" data-slide-idx="0">
                                        <div class="dept-act-slider-track">
                                            <?php foreach ($images as $idx => $imgUrl): ?>
                                                <div class="dept-act-slide <?= ($idx === 0) ? 'is-active' : '' ?>">
                                                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($act['title']) ?> - Photo <?= $idx + 1 ?>" loading="lazy">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="dept-act-slider-arrow dept-act-slider-prev" onclick="moveDeptActSlide('<?= $sliderId ?>', -1)" aria-label="Previous Photo">
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                        <button type="button" class="dept-act-slider-arrow dept-act-slider-next" onclick="moveDeptActSlide('<?= $sliderId ?>', 1)" aria-label="Next Photo">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                        <div class="dept-act-slider-counter">1 / <?= count($images) ?></div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            <div class="activity-modal-body">
                                <?php if (!empty($act['activity_date'])): ?>
                                    <div class="activity-modal-date">
                                        <i class="far fa-calendar-alt"></i> <?= date('F d, Y', strtotime($act['activity_date'])) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="activity-modal-text">
                                    <?= htmlspecialchars($act['description']) ?>
                                </div>
                            </div>
                            <?php if (!empty($act['external_url']) && $act['external_url'] !== '#'): ?>
                                <div class="activity-modal-footer">
                                    <a href="<?= htmlspecialchars($act['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="act-modal-link-mini dept-link-<?= strtolower($deptCode) ?>" title="View Document">
                                        <i class="fas fa-external-link-alt"></i> <span>View</span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal Helper Scripts for Activities -->
<script>
    function moveDeptActSlide(sliderId, delta) {
        var wrap = document.getElementById(sliderId);
        if (!wrap) return;
        var slides = wrap.querySelectorAll('.dept-act-slide');
        if (slides.length <= 1) return;
        var cur = parseInt(wrap.getAttribute('data-slide-idx') || '0', 10);
        var next = (cur + delta + slides.length) % slides.length;
        wrap.setAttribute('data-slide-idx', String(next));
        slides.forEach(function (s, i) { s.classList.toggle('is-active', i === next); });
        var counter = wrap.querySelector('.dept-act-slider-counter');
        if (counter) counter.textContent = (next + 1) + ' / ' + slides.length;
    }
    function openActivityModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
    }
    function closeActivityModal(modalId) {
        var modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    }
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('activity-modal-backdrop')) {
            e.target.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            var openModals = document.querySelectorAll('.activity-modal-backdrop.is-open');
            openModals.forEach(function(m) {
                m.classList.remove('is-open');
            });
            document.body.style.overflow = '';
        }
    });
    (function () {
        var yearSelect = document.getElementById('deptActYearFilter');
        var grid = document.getElementById('deptActivitiesGrid');
        var countEl = document.getElementById('deptActVisibleCount');
        if (!yearSelect || !grid) return;

        var cards = Array.prototype.slice.call(grid.querySelectorAll('.activity-card'));
        yearSelect.addEventListener('change', function () {
            var selected = yearSelect.value || 'ALL';
            var visible = 0;
            cards.forEach(function (card) {
                var cardYear = card.getAttribute('data-year') || '';
                var show = (selected === 'ALL' || cardYear === selected);
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (countEl) countEl.textContent = String(visible);
        });
    })();
</script>

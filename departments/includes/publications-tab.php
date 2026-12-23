<?php
/**
 * Shared Dynamic Publications Component for Department Pages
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

$deptCode = $deptCode ?? 'CE';
$deptName = $deptName ?? 'Department';
$root_path = $root_path ?? '../../';

$yearCounts = [];
$pubsOffline = false;
$deptPublications = gecmFetchDeptTabCached('dept_publications', $deptCode, $pdo ?? null, function (PDO $conn, string $code) {
    $stmt = $conn->prepare("
        SELECT * FROM department_publications 
        WHERE dept_code = ? AND is_active = 1 
        ORDER BY display_order ASC, pub_year DESC, id DESC
    ");
    $stmt->execute([$code]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}, $pubsOffline);

$totalPubs = count($deptPublications);
foreach ($deptPublications as $p) {
    $yr = '';
    if (!empty($p['pub_year']) && preg_match('/\b(20\d\d|19\d\d)\b/', $p['pub_year'], $my)) {
        $yr = $my[1];
    } elseif (!empty($p['pub_date']) && preg_match('/\b(20\d\d|19\d\d)\b/', $p['pub_date'], $md)) {
        $yr = $md[1];
    } elseif (!empty($p['pub_year']) && is_numeric(trim($p['pub_year']))) {
        $yr = trim($p['pub_year']);
    }
    if (!empty($yr)) {
        $yearCounts[$yr] = ($yearCounts[$yr] ?? 0) + 1;
    }
}
krsort($yearCounts);
?>

<!-- Tab: Research Publications -->
<section class="dept-tab-pane" id="tab-publications">
    <div class="dept-section-header">
        <span class="dept-section-kicker">SCHOLARLY OUTPUT</span>
        <h2>Faculty Publications</h2>
        <p>Research contributions, journal articles, and conference proceedings published by <?= htmlspecialchars($deptName) ?> faculty and research scholars.</p>
    </div>

    <?php if (empty($deptPublications)): ?>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 48px 24px; text-align: center; color: #64748b; margin-top: 24px;">
            <i class="fas fa-book-open" style="font-size: 38px; color: #94a3b8; margin-bottom: 14px; display: block;"></i>
            <p style="font-size: 16px; margin: 0 0 6px 0; font-weight: 600; color: #334155;"><?= $pubsOffline ? 'Database Connection Unavailable' : 'Publications Updating' ?></p>
            <p style="font-size: 14px; margin: 0; color: #64748b;"><?= $pubsOffline ? 'MySQL service is currently offline. Saved publications will reappear automatically once the database is running.' : 'No research publications have been recorded for this department yet.' ?></p>
        </div>
    <?php else: ?>
        <!-- Publications Filter Toolbar -->
        <div class="dept-pub-toolbar">
            <div class="dept-pub-filter-wrap">
                <label for="pubYearFilter_<?= htmlspecialchars($deptCode) ?>" class="dept-pub-filter-label">
                    <i class="fas fa-calendar-alt"></i> Filter by Year:
                </label>
                <div class="dept-pub-select-box">
                    <select id="pubYearFilter_<?= htmlspecialchars($deptCode) ?>" class="dept-pub-select" aria-label="Filter publications by year" onchange="filterDeptPubs(this.value, '<?= htmlspecialchars($deptCode) ?>')">
                        <option value="all">All Years (<?= $totalPubs ?>)</option>
                        <?php foreach ($yearCounts as $yr => $cnt): ?>
                            <option value="<?= htmlspecialchars($yr) ?>"><?= htmlspecialchars($yr) ?> (<?= $cnt ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fas fa-chevron-down dept-pub-arrow"></i>
                </div>
            </div>
            <div class="dept-pub-badge" id="pubCountBadge_<?= htmlspecialchars($deptCode) ?>">
                Showing <strong><?= $totalPubs ?></strong> publications
            </div>
        </div>

        <div class="dept-citations-list" id="pubList_<?= htmlspecialchars($deptCode) ?>">
            <!-- Empty filter state notice -->
            <div class="dept-pub-empty" id="pubEmptyState_<?= htmlspecialchars($deptCode) ?>" style="display: none;">
                <i class="far fa-folder-open"></i>
                No publications found for the selected year.
            </div>

            <?php foreach ($deptPublications as $pub): 
                $yrAttr = '';
                if (!empty($pub['pub_year']) && preg_match('/\b(20\d\d|19\d\d)\b/', $pub['pub_year'], $my)) {
                    $yrAttr = $my[1];
                } elseif (!empty($pub['pub_date']) && preg_match('/\b(20\d\d|19\d\d)\b/', $pub['pub_date'], $md)) {
                    $yrAttr = $md[1];
                } elseif (!empty($pub['pub_year']) && is_numeric(trim($pub['pub_year']))) {
                    $yrAttr = trim($pub['pub_year']);
                }
            ?>
                <!-- Publication Item -->
                <div class="dept-citation-item" data-year="<?= htmlspecialchars($yrAttr) ?>">
                    <h3 class="dept-citation-title">
                        <?php if (!empty($pub['paper_url'])): ?>
                            <a href="<?= htmlspecialchars($pub['paper_url']) ?>" target="_blank" rel="noopener noreferrer">
                                <?= htmlspecialchars($pub['title']) ?>
                            </a>
                        <?php else: ?>
                            <?= htmlspecialchars($pub['title']) ?>
                        <?php endif; ?>
                    </h3>

                    <div class="dept-citation-meta">
                        <span class="dept-citation-authors">
                            <i class="fas fa-user"></i>
                            <span><?= htmlspecialchars($pub['authors']) ?></span>
                        </span>

                        <span class="dept-citation-date" title="Year: <?= htmlspecialchars($yrAttr) ?>">
                            <i class="far fa-calendar-alt"></i>
                            <span><?= htmlspecialchars($yrAttr ?: ($pub['pub_year'] ?: '-')) ?></span>
                        </span>
                    </div>

                    <?php if (!empty($pub['journal_details'])): ?>
                        <div class="dept-citation-journal">
                            <?= htmlspecialchars($pub['journal_details']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Filter Script -->
<script>
function filterDeptPubs(selectedYear, deptCode) {
    const sel = (selectedYear || 'all').toString().trim();
    const list = (deptCode ? document.getElementById('pubList_' + deptCode) : null) 
                 || document.getElementById('pubList') 
                 || document.querySelector('.dept-citations-list');
    if (!list) return;

    const items = list.querySelectorAll('.dept-citation-item');
    const emptyState = (deptCode ? document.getElementById('pubEmptyState_' + deptCode) : null) 
                       || document.getElementById('pubEmptyState') 
                       || list.querySelector('.dept-pub-empty');
    const countBadge = (deptCode ? document.getElementById('pubCountBadge_' + deptCode) : null) 
                       || document.getElementById('pubCountBadge') 
                       || document.querySelector('.dept-pub-badge');
    
    let visible = 0;
    const total = items.length;

    items.forEach(item => {
        const itemYear = (item.getAttribute('data-year') || '').trim();
        if (sel === 'all' || itemYear === sel) {
            item.style.removeProperty('display');
            item.classList.remove('is-filtered-out');
            item.classList.add('is-revealed');
            visible++;
        } else {
            item.style.setProperty('display', 'none', 'important');
            item.classList.add('is-filtered-out');
        }
    });

    if (emptyState) {
        if (visible === 0) {
            emptyState.style.setProperty('display', 'block', 'important');
        } else {
            emptyState.style.setProperty('display', 'none', 'important');
        }
    }

    if (countBadge) {
        if (sel === 'all') {
            countBadge.innerHTML = `Showing <strong>${total}</strong> publications`;
        } else {
            countBadge.innerHTML = `Showing <strong>${visible}</strong> of <strong>${total}</strong> publications (${sel})`;
        }
    }
}
window.filterDeptPubs = filterDeptPubs;
window.filterPublicationsByYear = function(yr) {
    filterDeptPubs(yr, '<?= htmlspecialchars($deptCode) ?>');
};
</script>

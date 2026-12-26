<?php
$page_title = "Enrollment Details | Government Engineering College, Modasa";
$page_description = "Official GTU-affiliated Student Enrollment Summary and branch-wise approved enrollment registers for Government Engineering College, Modasa.";
$active_page = 'enrollment-details';
$root_path = '../';
$extra_css = 'css/enrollment-details.css';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

function getBranchIcon($branchName, $programType = 'UG') {
    $name = strtolower($branchName);
    if ($programType === 'PG') return 'fa-graduation-cap';
    if (strpos($name, 'computer') !== false) return 'fa-laptop-code';
    if (strpos($name, 'information') !== false || strpos($name, 'it') !== false) return 'fa-network-wired';
    if (strpos($name, 'mechanical') !== false) return 'fa-cogs';
    if (strpos($name, 'civil') !== false) return 'fa-building';
    if (strpos($name, 'electrical') !== false) return 'fa-bolt';
    if (strpos($name, 'electronic') !== false || strpos($name, 'ec') !== false) return 'fa-microchip';
    if (strpos($name, 'automobile') !== false) return 'fa-car';
    return 'fa-book-reader';
}

$ugBranches = [
    ['code' => 'AE',   'name' => 'Automobile Engineering',                    'type' => 'UG'],
    ['code' => 'CE',   'name' => 'Civil Engineering',                         'type' => 'UG'],
    ['code' => 'COMP', 'name' => 'Computer Engineering',                      'type' => 'UG'],
    ['code' => 'EE',   'name' => 'Electrical Engineering',                    'type' => 'UG'],
    ['code' => 'EC',   'name' => 'Electronics and Communication Engineering', 'type' => 'UG'],
    ['code' => 'IT',   'name' => 'Information Technology',                    'type' => 'UG'],
    ['code' => 'ME',   'name' => 'Mechanical Engineering',                    'type' => 'UG'],
];

$pgCompOnly = [
    ['code' => 'COMP_PG', 'name' => 'Computer Engineering (PG)', 'type' => 'PG'],
];

$pgBoth = [
    ['code' => 'CE_PG',   'name' => 'Civil Engineering (PG)',    'type' => 'PG'],
    ['code' => 'COMP_PG', 'name' => 'Computer Engineering (PG)', 'type' => 'PG'],
];

// Baseline academic years & branches matching official Student Enrollment Summary
$enrollmentGroups = [
    '2025-26' => [],
    '2024-25' => [],
    '2023-24' => [],
    '2022-23' => [],
    '2021-22' => [],
    '2020-21' => [],
    '2019-20' => [],
    '2018-19' => [],
    '2017-18' => [],
    '2016-17' => [],
];

foreach (array_keys($enrollmentGroups) as $yr) {
    $list = $ugBranches;
    if ($yr === '2025-26') {
        $list = array_merge($ugBranches, $pgCompOnly);
    } elseif (in_array($yr, ['2024-25', '2023-24', '2022-23', '2021-22', '2020-21'], true)) {
        $list = array_merge($ugBranches, $pgBoth);
    }
    foreach ($list as $b) {
        $enrollmentGroups[$yr][$b['code']] = [
            'academic_year' => $yr,
            'branch_code'   => $b['code'],
            'branch_name'   => $b['name'],
            'program_type'  => $b['type'],
            'file_path'     => null,
            'is_active'     => 1
        ];
    }
}

// Overlay records uploaded via Admin Panel -> Student Enrollment
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM student_enrollments ORDER BY academic_year DESC, display_order ASC, id ASC");
        $dbRows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        foreach ($dbRows as $row) {
            $yr = trim((string)($row['academic_year'] ?? ''));
            if ($yr === '') continue;
            $code = trim((string)($row['branch_code'] ?? ''));
            $name = trim((string)($row['branch_name'] ?? ''));
            $key = $code !== '' ? $code : strtoupper(preg_replace('/[^a-zA-Z0-9]+/', '_', $name));

            if (!isset($enrollmentGroups[$yr])) {
                $enrollmentGroups[$yr] = [];
            }

            if ((int)($row['is_active'] ?? 1) === 0) {
                unset($enrollmentGroups[$yr][$key]);
                continue;
            }

            $enrollmentGroups[$yr][$key] = [
                'academic_year' => $yr,
                'branch_code'   => $code,
                'branch_name'   => $name,
                'program_type'  => $row['program_type'] ?? 'UG',
                'file_path'     => $row['file_path'] ?? null,
                'is_active'     => 1
            ];
        }
    } catch (Exception $e) {
        // Fallback gracefully to default year/branch map if DB table is not created yet
    }
}

// Remove empty years and sort newest academic year first
$enrollmentGroups = array_filter($enrollmentGroups, static function ($items) {
    return !empty($items);
});
krsort($enrollmentGroups, SORT_NATURAL);
?>

<div class="enrollment-page" id="mainContent">

    <!-- Seamless Page Hero -->
    <header class="enrollment-page-header">
        <div class="enrollment-container">
            <span class="enr-kicker">STUDENT CORNER</span>
            <h1 class="enrollment-page-title">Enrollment Details</h1>
            <p class="enr-lead">
                Student Enrollment Summary registers organized by academic year and department, approved by Gujarat Technological University (GTU).
            </p>
        </div>
    </header>

    <!-- Program & Year Filter Toolbar -->
    <div class="enrollment-filter-bar">
        <div class="enrollment-filter-card">
            <div class="enr-segmented" id="programSegmented" role="tablist" aria-label="Filter by Degree Program">
                <button type="button" class="enr-seg-btn is-active" data-program="all" role="tab" aria-selected="true">All Programs</button>
                <button type="button" class="enr-seg-btn" data-program="UG" role="tab" aria-selected="false">B.E. (UG)</button>
                <button type="button" class="enr-seg-btn" data-program="PG" role="tab" aria-selected="false">M.E. (PG)</button>
            </div>

            <div class="enr-year-select-wrap">
                <i class="far fa-calendar-alt enr-select-icon" aria-hidden="true"></i>
                <select id="yearFilterSelect" class="enr-year-select" aria-label="Filter by Academic Year">
                    <option value="all">All Academic Years (<?= count($enrollmentGroups) ?>)</option>
                    <?php foreach (array_keys($enrollmentGroups) as $yrKey): ?>
                        <option value="<?= htmlspecialchars($yrKey) ?>">Academic Year <?= htmlspecialchars($yrKey) ?></option>
                    <?php endforeach; ?>
                </select>
                <i class="fas fa-chevron-down enr-select-chevron" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <main class="enrollment-container" id="enrollmentSectionsWrap">

        <div class="enr-empty-state" id="enrNoMatchState">
            <h3 class="enr-empty-title">No matching enrollment records found</h3>
            <p class="enr-empty-text">Try selecting another academic year or clearing the search filter.</p>
        </div>

        <?php foreach ($enrollmentGroups as $academicYear => $items): ?>
            <section class="enrollment-year-block" data-year-section="<?= htmlspecialchars($academicYear) ?>">
                <div class="enrollment-year-header">
                    <h2 class="enrollment-year-title">
                        <span class="enr-year-icon"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
                        <span>Enrollment Year <?= htmlspecialchars($academicYear) ?></span>
                    </h2>
                    <span class="enrollment-year-badge">
                        <?= count($items) ?> Branches
                    </span>
                </div>

                <div class="enrollment-grid">
                    <?php foreach ($items as $item):
                        $iconClass = getBranchIcon($item['branch_name'], $item['program_type']);
                        $progLabel = ($item['program_type'] === 'PG') ? 'M.E. (PG)' : 'B.E. (UG)';
                        $hasRealPdf = !empty($item['file_path']) && is_file(__DIR__ . '/../' . ltrim((string)$item['file_path'], '/'));
                    ?>
                        <?php if ($hasRealPdf): ?>
                            <a href="<?= htmlspecialchars($root_path . ltrim((string)$item['file_path'], '/')) ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="enr-branch-card"
                               data-program-type="<?= htmlspecialchars($item['program_type']) ?>"
                               data-branch-name="<?= strtolower(htmlspecialchars($item['branch_name'] . ' ' . $academicYear)) ?>"
                               aria-label="<?= htmlspecialchars($item['branch_name']) ?> (<?= htmlspecialchars($academicYear) ?>) Enrollment PDF">
                                <div class="enr-card-top">
                                    <div class="enr-card-icon"><i class="fas <?= $iconClass ?>" aria-hidden="true"></i></div>
                                    <div class="enr-card-meta">
                                        <h3 class="enr-branch-name"><?= htmlspecialchars($item['branch_name']) ?></h3>
                                        <span class="enr-program-tag"><?= $progLabel ?></span>
                                    </div>
                                </div>
                                <div class="enr-card-footer">
                                    <span class="enr-pdf-btn">
                                        <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                        <span>View PDF</span>
                                    </span>
                                </div>
                            </a>
                        <?php else: ?>
                            <div class="enr-branch-card is-pending"
                                 data-program-type="<?= htmlspecialchars($item['program_type']) ?>"
                                 data-branch-name="<?= strtolower(htmlspecialchars($item['branch_name'] . ' ' . $academicYear)) ?>"
                                 title="Upload PDF from Admin Panel -> Student Enrollment">
                                <div class="enr-card-top">
                                    <div class="enr-card-icon"><i class="fas <?= $iconClass ?>" aria-hidden="true"></i></div>
                                    <div class="enr-card-meta">
                                        <h3 class="enr-branch-name"><?= htmlspecialchars($item['branch_name']) ?></h3>
                                        <span class="enr-program-tag"><?= $progLabel ?></span>
                                    </div>
                                </div>
                                <div class="enr-card-footer">
                                    <span class="enr-pdf-pending">
                                        <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                        <span>PDF Pending Upload</span>
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const programBtns = document.querySelectorAll('#programSegmented .enr-seg-btn');
    const yearSelect = document.getElementById('yearFilterSelect');
    const yearBlocks = document.querySelectorAll('.enrollment-year-block');
    const noMatchState = document.getElementById('enrNoMatchState');

    let activeProgram = 'all';
    let activeYear = 'all';

    function applyFilters() {
        let totalVisibleBlocks = 0;

        yearBlocks.forEach(function (block) {
            const blockYear = block.getAttribute('data-year-section');
            const yearMatches = (activeYear === 'all' || activeYear === blockYear);

            if (!yearMatches) {
                block.style.display = 'none';
                return;
            }

            const cards = block.querySelectorAll('.enr-branch-card');
            let visibleInBlock = 0;

            cards.forEach(function (card) {
                const prog = card.getAttribute('data-program-type') || 'UG';
                const progMatches = (activeProgram === 'all' || activeProgram === prog);

                if (progMatches) {
                    card.style.display = 'flex';
                    visibleInBlock++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleInBlock > 0) {
                block.style.display = 'block';
                totalVisibleBlocks++;
            } else {
                block.style.display = 'none';
            }
        });

        if (noMatchState) {
            noMatchState.classList.toggle('is-visible', totalVisibleBlocks === 0);
        }
    }

    programBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            programBtns.forEach(function (b) {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('is-active');
            this.setAttribute('aria-selected', 'true');
            activeProgram = this.getAttribute('data-program') || 'all';
            applyFilters();
        });
    });

    if (yearSelect) {
        yearSelect.addEventListener('change', function () {
            activeYear = this.value || 'all';
            applyFilters();
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

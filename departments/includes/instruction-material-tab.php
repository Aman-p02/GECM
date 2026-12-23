<?php
/**
 * Shared Dynamic Instruction Material Component for Department Pages (Direct Google Drive Link Cards).
 */

if (!isset($pdo) || !$pdo) {
    if (file_exists(__DIR__ . '/../../includes/db.php')) {
        require_once __DIR__ . '/../../includes/db.php';
        $pdo = getDBConnection();
    }
}
require_once __DIR__ . '/../../includes/dept_academic_helper.php';

$deptCode = $deptCode ?? 'ME';
$deptName = $deptName ?? 'Department';
$root_path = $root_path ?? '../../';
$matPaneId = $matPaneId ?? 'tab-instruction-material';

$instructionMaterials = [];
$semesterFilterList = [];

if (isset($pdo) && $pdo) {
    ensureDeptAcademicSchema($pdo);
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM department_instruction_materials
            WHERE dept_code = ? AND is_active = 1
            ORDER BY display_order ASC, id DESC
        ");
        $stmt->execute([$deptCode]);
        $instructionMaterials = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($instructionMaterials as $mat) {
            $sem = trim((string)($mat['semester'] ?? ''));
            if ($sem !== '' && !in_array($sem, $semesterFilterList, true)) {
                $semesterFilterList[] = $sem;
            }
        }
    } catch (Exception $e) {
        error_log("Instruction Material Query Error ($deptCode): " . $e->getMessage());
    }
}
?>

<!-- Tab: Instruction Material -->
<section class="dept-tab-pane" id="<?= htmlspecialchars($matPaneId) ?>">
    <div class="dept-section-header">
        <span class="dept-section-kicker">CURRICULUM &amp; COURSEWARE</span>
        <h2>Instruction Material</h2>
        <p>Subject-wise lecture notes, laboratory manuals, assignment sheets, and question banks prepared by faculty members.</p>
    </div>

    <?php if (empty($instructionMaterials)): ?>
        <div class="dept-doc-card">
            <div class="dept-doc-empty">
                <i class="fas fa-book-open dept-doc-icon"></i>
                <h3>Course Materials &amp; Lecture Handouts</h3>
                <p>Detailed syllabus units, instructional slides, and lab guides will be uploaded soon. Please check back shortly or contact the department academic coordinator.</p>
                <span class="dept-doc-badge"><i class="fas fa-clock"></i> Updating for Current Session</span>
            </div>
        </div>
    <?php else: ?>
        <?php if (count($semesterFilterList) > 1): ?>
            <div class="dept-board-toolbar" style="margin-bottom: 18px;">
                <div class="dept-board-filter-wrap">
                    <label for="matSemFilter_<?= htmlspecialchars($deptCode) ?>" class="dept-board-filter-label">
                        <i class="fas fa-filter"></i> Filter by Semester:
                    </label>
                    <div class="dept-board-select-box">
                        <select id="matSemFilter_<?= htmlspecialchars($deptCode) ?>" class="dept-board-select" onchange="filterDeptMaterials(this.value, '<?= htmlspecialchars($deptCode) ?>')">
                            <option value="all">All Semesters (<?= count($instructionMaterials) ?>)</option>
                            <?php foreach ($semesterFilterList as $semOpt): ?>
                                <option value="<?= htmlspecialchars($semOpt) ?>"><?= htmlspecialchars($semOpt) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-chevron-down dept-board-arrow"></i>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="dept-resources-grid" id="matGrid_<?= htmlspecialchars($deptCode) ?>">
            <?php foreach ($instructionMaterials as $mat):
                $rawTarget = trim((string)($mat['file_path'] ?? ''));
                if ($rawTarget === '') {
                    continue;
                }
                if (preg_match('#^https?://#i', $rawTarget) || strpos($rawTarget, '//') === 0) {
                    $driveHref = gecmSanitizeDirectLink($rawTarget);
                    if ($driveHref === '') {
                        continue;
                    }
                } else {
                    $driveHref = $root_path . ltrim($rawTarget, '/');
                }
                $subjectLine = trim((string)$mat['subject_name']) . (!empty($mat['subject_code']) ? ' (' . trim((string)$mat['subject_code']) . ')' : '');
            ?>
                <a href="<?= htmlspecialchars($driveHref) ?>" target="_blank" rel="noopener noreferrer" class="dept-resource-card" data-semester="<?= htmlspecialchars($mat['semester'] ?? 'All Semesters') ?>">
                    <div class="dept-resource-icon"><i class="fab fa-google-drive"></i></div>
                    <div class="dept-resource-body">
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 6px;">
                            <span class="dept-tag-ug"><?= htmlspecialchars($mat['semester'] ?? 'All') ?></span>
                            <span class="dept-badge"><?= htmlspecialchars($mat['material_type'] ?? 'Lecture Notes') ?></span>
                        </div>
                        <h4><?= htmlspecialchars($mat['title']) ?></h4>
                        <p>
                            <strong style="color: #1e293b;"><?= htmlspecialchars($subjectLine) ?></strong>
                            <?php if (!empty($mat['description'])): ?>
                                <br><?= htmlspecialchars($mat['description']) ?>
                            <?php endif; ?>
                        </p>
                        <span class="dept-resource-link">
                            <span>Open Google Drive</span>
                            <i class="fas fa-external-link-alt"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <script>
        function filterDeptMaterials(semVal, code) {
            var grid = document.getElementById('matGrid_' + code);
            if (!grid) return;
            var cards = grid.querySelectorAll('.dept-resource-card');
            cards.forEach(function (card) {
                var cardSem = card.getAttribute('data-semester') || '';
                card.style.display = (semVal === 'all' || cardSem === semVal) ? '' : 'none';
            });
        }
        </script>
    <?php endif; ?>
</section>

<?php
/**
 * Shared Dynamic Instruction Material Component for Department Pages.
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

        <div class="dept-table-wrap">
            <table class="dept-clean-table dept-doc-table" id="matTable_<?= htmlspecialchars($deptCode) ?>">
                <thead>
                    <tr>
                        <th>Subject &amp; Material Title</th>
                        <th>Semester</th>
                        <th>Type</th>
                        <th style="text-align: right;">Document</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($instructionMaterials as $mat):
                        $pdfHref = $root_path . ltrim((string)$mat['file_path'], '/');
                    ?>
                        <tr data-semester="<?= htmlspecialchars($mat['semester'] ?? 'All Semesters') ?>">
                            <td>
                                <strong><?= htmlspecialchars($mat['title']) ?></strong>
                                <div style="font-size: 0.85rem; color: #64748b; margin-top: 2px;">
                                    <?= htmlspecialchars($mat['subject_name']) ?>
                                    <?= !empty($mat['subject_code']) ? ' (' . htmlspecialchars($mat['subject_code']) . ')' : '' ?>
                                </div>
                                <?php if (!empty($mat['description'])): ?>
                                    <div style="font-size: 0.82rem; color: #475569; margin-top: 4px;"><?= htmlspecialchars($mat['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="dept-tag-ug"><?= htmlspecialchars($mat['semester'] ?? 'All') ?></span></td>
                            <td><?= htmlspecialchars($mat['material_type'] ?? 'Lecture Notes') ?></td>
                            <td style="text-align: right;">
                                <a href="<?= htmlspecialchars($pdfHref) ?>" target="_blank" rel="noopener noreferrer" class="dept-btn-download">
                                    <i class="fas fa-file-pdf"></i> Download PDF<?= !empty($mat['file_size']) ? ' (' . htmlspecialchars($mat['file_size']) . ')' : '' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <script>
        function filterDeptMaterials(semVal, code) {
            var table = document.getElementById('matTable_' + code);
            if (!table) return;
            var rows = table.querySelectorAll('tbody tr');
            rows.forEach(function (row) {
                var rowSem = row.getAttribute('data-semester') || '';
                row.style.display = (semVal === 'all' || rowSem === semVal) ? '' : 'none';
            });
        }
        </script>
    <?php endif; ?>
</section>

<?php
/**
 * Shared Dynamic Department Academic Calendar Component (PDF Downloads).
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
$calPaneId = $calPaneId ?? 'tab-academic-calendar';

$deptCalendars = [];
if (isset($pdo) && $pdo) {
    ensureDeptAcademicSchema($pdo);
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM department_academic_calendars
            WHERE dept_code = ? AND is_active = 1
            ORDER BY display_order ASC, academic_year DESC, id DESC
        ");
        $stmt->execute([$deptCode]);
        $deptCalendars = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Department Academic Calendar Query Error ($deptCode): " . $e->getMessage());
    }
}
?>

<!-- Tab: Department Academic Calendar -->
<section class="dept-tab-pane" id="<?= htmlspecialchars($calPaneId) ?>">
    <div class="dept-section-header">
        <span class="dept-section-kicker">TERM DATES &amp; SESSION SCHEDULES</span>
        <h2>Department Academic Calendar</h2>
        <p>Official schedules of academic terms, commencement dates, mid-term examinations, and instructional milestones.</p>
    </div>

    <?php if (empty($deptCalendars)): ?>
        <div class="dept-doc-card">
            <div class="dept-doc-empty">
                <i class="far fa-calendar-alt dept-doc-icon"></i>
                <h3>Academic Calendar Updating</h3>
                <p>No department academic calendar PDFs have been published for <?= htmlspecialchars($deptName) ?> yet.</p>
                <span class="dept-doc-badge"><i class="fas fa-clock"></i> Updating</span>
            </div>
        </div>
    <?php else: ?>
        <div class="dept-table-wrap">
            <table class="dept-clean-table dept-doc-table">
                <thead>
                    <tr>
                        <th>Academic Session</th>
                        <th>Term / Schedule</th>
                        <th>Status</th>
                        <th style="text-align: right;">Document</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deptCalendars as $cal):
                        $slugId = 'cal-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim((string)$cal['term_label'])));
                        $slugId = trim($slugId, '-');
                        $statusLabel = trim((string)($cal['status_label'] ?? 'Active'));
                        $badgeClass = ($statusLabel === 'Active' || $statusLabel === 'Upcoming') ? 'dept-badge-active' : 'dept-badge';
                        $hasPdf = !empty($cal['file_path']);
                        $pdfHref = $hasPdf ? ($root_path . ltrim((string)$cal['file_path'], '/')) : '';
                    ?>
                        <tr id="<?= htmlspecialchars($slugId) ?>">
                            <td><strong>Academic Year <?= htmlspecialchars($cal['academic_year']) ?></strong></td>
                            <td>
                                <span class="dept-tag-ug"><?= htmlspecialchars($cal['term_type']) ?></span>
                                <?= htmlspecialchars($cal['term_label']) ?>
                            </td>
                            <td><span class="<?= $badgeClass ?>"><?= htmlspecialchars($statusLabel) ?></span></td>
                            <td style="text-align: right;">
                                <?php if ($hasPdf): ?>
                                    <a href="<?= htmlspecialchars($pdfHref) ?>" target="_blank" rel="noopener noreferrer" class="dept-btn-download">
                                        <i class="fas fa-file-pdf"></i> Download PDF
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="dept-btn-download" disabled>
                                        <i class="fas fa-file-pdf"></i> Download PDF
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

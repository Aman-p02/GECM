<?php
/**
 * Department Admin - Department Academic Calendar Management (PDF Upload up to 100MB)
 */
require_once __DIR__ . '/includes/auth.php';
checkDeptAdminAuth();

$deptAdmin = getLoggedInDeptAdmin();
if (!$deptAdmin) {
    header('Location: logout.php');
    exit;
}
$deptCode = $deptAdmin['dept_code'];

require_once __DIR__ . '/../includes/dept_academic_helper.php';
require_once __DIR__ . '/../admin/includes/upload_helper.php';

$pdo = getDBConnection();
if ($pdo) {
    ensureDeptAcademicSchema($pdo);
}

$error = '';
$action = $_GET['action'] ?? '';
$editId = (int)($_GET['edit_id'] ?? 0);

// DELETE action (strictly scoped to logged-in department)
if ($action === 'delete' && !empty($_GET['id']) && $pdo) {
    $delId = (int)$_GET['id'];
    try {
        $stmtOld = $pdo->prepare("SELECT file_path FROM department_academic_calendars WHERE id = ? AND dept_code = ?");
        $stmtOld->execute([$delId, $deptCode]);
        $oldPath = (string)($stmtOld->fetchColumn() ?: '');

        $delStmt = $pdo->prepare("DELETE FROM department_academic_calendars WHERE id = ? AND dept_code = ?");
        $delStmt->execute([$delId, $deptCode]);

        if ($oldPath !== '') {
            gecmDeleteDeptAsset($oldPath);
        }

        setDeptFlash('success', 'Academic calendar entry deleted successfully.');
        header('Location: academic-calendar.php');
        exit;
    } catch (Exception $e) {
        $error = 'Delete failed: ' . $e->getMessage();
    }
}

// TOGGLE visibility
if ($action === 'toggle' && !empty($_GET['id']) && $pdo) {
    $toggleId = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("UPDATE department_academic_calendars SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?");
        $stmt->execute([$toggleId, $deptCode]);
        setDeptFlash('success', 'Academic calendar visibility updated.');
        header('Location: academic-calendar.php');
        exit;
    } catch (Exception $e) {
        $error = 'Toggle failed: ' . $e->getMessage();
    }
}

// POST Add or Edit (PDF only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $submitId = (int)($_POST['record_id'] ?? 0);
    $academic_year = trim($_POST['academic_year'] ?? '');
    $term_type = trim($_POST['term_type'] ?? 'EVEN Term');
    $term_label = trim($_POST['term_label'] ?? '');
    $status_label = trim($_POST['status_label'] ?? 'Active');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $currentPdf = trim($_POST['current_pdf'] ?? '');
    $currentSize = trim($_POST['current_size'] ?? '');

    if (!in_array($term_type, ['EVEN Term', 'ODD Term', 'Full Year'], true)) {
        $term_type = 'EVEN Term';
    }
    if (!in_array($status_label, ['Active', 'Archived'], true)) {
        $status_label = 'Active';
    }
    if ($term_label === '' && $academic_year !== '') {
        $term_label = str_replace(' Term', '', $term_type) . ' ' . $academic_year;
    }

    if ($academic_year === '' || $term_label === '') {
        $error = 'Academic Year and Term / Schedule Label are required.';
    } else {
        $pdfPath = $currentPdf;
        $fileSize = $currentSize;

        $hasNewUpload = isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE;
        if ($submitId === 0 && !$hasNewUpload) {
            $error = 'Please upload a PDF file (Max 100MB) for the academic calendar.';
        } elseif ($hasNewUpload) {
            $deptSubdir = 'dept_calendars/' . strtolower($deptCode);
            $upload = handlePdfUpload('pdf_file', $deptSubdir, $currentPdf ?: null);
            if (!$upload['success']) {
                $error = $upload['error'];
            } else {
                $pdfPath = $upload['path'];
                $fileSize = $upload['file_size'] ?? $currentSize;
                if ($currentPdf !== '' && $pdfPath !== $currentPdf) {
                    gecmDeleteDeptAsset($currentPdf);
                }
            }
        }

        if ($error === '') {
            try {
                if ($submitId > 0) {
                    if ($status_label === 'Active') {
                        gecmArchiveOtherDeptCalendars($pdo, $deptCode, $submitId);
                    }
                    $stmt = $pdo->prepare("
                        UPDATE department_academic_calendars
                        SET academic_year = ?, term_type = ?, term_label = ?, status_label = ?,
                            file_path = ?, file_size = ?, display_order = ?, is_active = ?, updated_at = NOW()
                        WHERE id = ? AND dept_code = ?
                    ");
                    $stmt->execute([
                        $academic_year, $term_type, $term_label, $status_label,
                        ($pdfPath !== '' ? $pdfPath : null), ($fileSize !== '' ? $fileSize : null),
                        $display_order, $is_active, $submitId, $deptCode
                    ]);
                    setDeptFlash('success', 'Academic calendar updated successfully.');
                } else {
                    gecmArchiveOtherDeptCalendars($pdo, $deptCode);
                    $status_label = 'Active';
                    $stmt = $pdo->prepare("
                        INSERT INTO department_academic_calendars
                        (dept_code, academic_year, term_type, term_label, status_label, file_path, file_size, display_order, is_active)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $deptCode, $academic_year, $term_type, $term_label, $status_label,
                        ($pdfPath !== '' ? $pdfPath : null), ($fileSize !== '' ? $fileSize : null),
                        $display_order, $is_active
                    ]);
                    setDeptFlash('success', 'New academic calendar uploaded as Active (previous calendars archived).');
                }
                header('Location: academic-calendar.php');
                exit;
            } catch (Exception $e) {
                $error = 'Save failed: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Department Academic Calendar';
$pageHeading = 'Department Academic Calendar';
$activeTab = 'academic-calendar';
require_once __DIR__ . '/includes/header.php';

$editRecord = null;
$calendars = [];
if ($pdo) {
    if ($action === 'edit' && $editId > 0) {
        $editStmt = $pdo->prepare("SELECT * FROM department_academic_calendars WHERE id = ? AND dept_code = ?");
        $editStmt->execute([$editId, $deptCode]);
        $editRecord = $editStmt->fetch(PDO::FETCH_ASSOC);
    }
    $calendars = gecmFetchDeptCalendars($pdo, $deptCode, false);
}
?>

<?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert-danger">
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="card-top">
        <div>
            <h2 class="card-title">Department Academic Calendar (<?= count($calendars) ?>)</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: var(--admin-text-muted);">
                Upload PDF academic calendars for <strong><?= htmlspecialchars($deptName) ?></strong> (Max 100MB per PDF).
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($livePageUrl) ?>#academic-calendar" target="_blank" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-external-link-alt"></i> View on Site
            </a>
            <button type="button" class="btn-add-new" onclick="openCalModal()">
                + Add Calendar PDF
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <?php if (empty($calendars)): ?>
            <div style="text-align: center; padding: 48px 20px; color: var(--admin-text-muted);">
                <p>No department academic calendar entries added yet.</p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Order</th>
                        <th>Academic Year</th>
                        <th>Term / Schedule</th>
                        <th style="width: 110px;">Status</th>
                        <th style="width: 170px;">PDF Document</th>
                        <th style="width: 100px;">Visibility</th>
                        <th style="width: 120px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($calendars as $cal): ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--admin-primary); text-align: center;">#<?= (int)$cal['display_order'] ?></td>
                            <td><strong>Academic Year <?= htmlspecialchars($cal['academic_year']) ?></strong></td>
                            <td>
                                <span class="badge badge-secondary" style="margin-right: 6px;"><?= htmlspecialchars($cal['term_type']) ?></span>
                                <?= htmlspecialchars($cal['term_label']) ?>
                            </td>
                            <td>
                                <?php if ($cal['status_label'] === 'Active'): ?>
                                    <span class="badge badge-success" style="white-space: nowrap;">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary" style="white-space: nowrap;">Archived</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($cal['file_path'])): ?>
                                    <a href="../<?= htmlspecialchars(ltrim($cal['file_path'], '/')) ?>" target="_blank" style="color: var(--admin-primary); font-weight: 600;">
                                        <i class="fas fa-file-pdf" style="color: #dc2626;"></i> View PDF <?= !empty($cal['file_size']) ? '(' . htmlspecialchars($cal['file_size']) . ')' : '' ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 12.5px;">Awaiting PDF upload</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="academic-calendar.php?action=toggle&id=<?= (int)$cal['id'] ?>" title="Click to toggle visibility">
                                    <?php if (!empty($cal['is_active'])): ?>
                                        <span class="badge badge-success">Shown</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Hidden</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="javascript:void(0);" onclick='editCalModal(<?= htmlspecialchars(json_encode($cal), ENT_QUOTES, "UTF-8") ?>)' class="btn-table-action btn-edit" title="Edit / Upload PDF">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="academic-calendar.php?action=delete&id=<?= (int)$cal['id'] ?>" class="btn-table-action btn-delete" title="Delete" onclick="return confirm('Delete this academic calendar entry and its PDF?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL: ADD / EDIT ACADEMIC CALENDAR -->
<div class="modal-overlay" id="calModal">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title" id="calModalTitle">Add Academic Calendar PDF</h3>
            <button type="button" class="btn-close-modal" onclick="closeCalModal()">&times;</button>
        </div>
        <form action="academic-calendar.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="record_id" id="cal_record_id" value="0">
            <input type="hidden" name="current_pdf" id="cal_current_pdf" value="">
            <input type="hidden" name="current_size" id="cal_current_size" value="">

            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="cal_year">Academic Year <span class="required">*</span></label>
                        <input type="text" name="academic_year" id="cal_year" class="form-control" placeholder="e.g. 2025-26" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cal_term_type">Term Type <span class="required">*</span></label>
                        <select name="term_type" id="cal_term_type" class="form-control">
                            <option value="EVEN Term">EVEN Term</option>
                            <option value="ODD Term">ODD Term</option>
                            <option value="Full Year">Full Year</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="cal_term_label">Term / Schedule Label <span class="required">*</span></label>
                        <input type="text" name="term_label" id="cal_term_label" class="form-control" placeholder="e.g. EVEN 2025-26" required>
                    </div>
                    <div class="form-group" id="cal_status_group">
                        <label class="form-label" for="cal_status">Status Badge</label>
                        <select name="status_label" id="cal_status" class="form-control">
                            <option value="Active">Active</option>
                            <option value="Archived">Archived</option>
                        </select>
                    </div>
                </div>
                <div id="cal_auto_status_note" style="font-size: 12px; color: #0284c7; margin: -6px 0 12px; display: none;">
                    Newly added calendar automatically becomes <strong>Active</strong> at the top, and previous calendars become <strong>Archived</strong>.
                </div>

                <div class="form-group">
                    <label class="form-label" for="cal_pdf">Calendar PDF File <span class="required" id="cal_pdf_req">*</span></label>
                    <input type="file" name="pdf_file" id="cal_pdf" class="form-control" accept="application/pdf,.pdf">
                    <div id="cal_current_pdf_preview" style="font-size: 12px; color: #0284c7; margin-top: 6px; display: none;"></div>
                    <small style="color: #64748b; font-size: 11.5px; display: block; margin-top: 4px;">
                        Only PDF (.pdf) allowed. Maximum file size: 100MB.
                    </small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="cal_order">Display Order</label>
                        <input type="number" name="display_order" id="cal_order" class="form-control" value="1" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" id="cal_active" value="1" checked>
                        <span>Display on public department website (Active)</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeCalModal()">Cancel</button>
                <button type="submit" class="btn-add-new" id="calSubmitBtn">Upload &amp; Save Calendar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCalModal() {
    document.getElementById('calModalTitle').textContent = 'Add Academic Calendar PDF';
    document.getElementById('calSubmitBtn').textContent = 'Upload & Save Calendar';
    document.getElementById('cal_record_id').value = '0';
    document.getElementById('cal_current_pdf').value = '';
    document.getElementById('cal_current_size').value = '';
    document.getElementById('cal_year').value = '';
    document.getElementById('cal_term_type').value = 'EVEN Term';
    document.getElementById('cal_term_label').value = '';
    document.getElementById('cal_status').value = 'Active';
    document.getElementById('cal_status_group').style.display = 'none';
    document.getElementById('cal_auto_status_note').style.display = 'block';
    document.getElementById('cal_order').value = '0';
    document.getElementById('cal_pdf').value = '';
    document.getElementById('cal_pdf').required = true;
    document.getElementById('cal_pdf_req').style.display = 'inline';
    document.getElementById('cal_current_pdf_preview').style.display = 'none';
    document.getElementById('cal_active').checked = true;
    document.getElementById('calModal').classList.add('active');
}

function editCalModal(data) {
    document.getElementById('calModalTitle').textContent = 'Edit Academic Calendar';
    document.getElementById('calSubmitBtn').textContent = 'Save Changes';
    document.getElementById('cal_record_id').value = data.id || '0';
    document.getElementById('cal_current_pdf').value = data.file_path || '';
    document.getElementById('cal_current_size').value = data.file_size || '';
    document.getElementById('cal_year').value = data.academic_year || '';
    document.getElementById('cal_term_type').value = data.term_type || 'EVEN Term';
    document.getElementById('cal_term_label').value = data.term_label || '';
    document.getElementById('cal_status').value = (data.status_label === 'Active') ? 'Active' : 'Archived';
    document.getElementById('cal_status_group').style.display = '';
    document.getElementById('cal_auto_status_note').style.display = 'none';
    document.getElementById('cal_order').value = (data.display_order !== undefined) ? data.display_order : 0;
    document.getElementById('cal_pdf').value = '';
    document.getElementById('cal_pdf').required = !data.file_path;
    document.getElementById('cal_pdf_req').style.display = data.file_path ? 'none' : 'inline';

    var prev = document.getElementById('cal_current_pdf_preview');
    if (data.file_path) {
        prev.textContent = 'Current PDF attached: ' + data.file_path + (data.file_size ? ' (' + data.file_size + ')' : '') + '. Leave file empty to keep it.';
        prev.style.display = 'block';
    } else {
        prev.style.display = 'none';
    }
    document.getElementById('cal_active').checked = (data.is_active == 1);
    document.getElementById('calModal').classList.add('active');
}

function closeCalModal() {
    document.getElementById('calModal').classList.remove('active');
}

<?php if ($editRecord): ?>
document.addEventListener('DOMContentLoaded', function() {
    editCalModal(<?= htmlspecialchars(json_encode($editRecord), ENT_QUOTES, 'UTF-8') ?>);
});
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

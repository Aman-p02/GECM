<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload_helper.php';
require_once __DIR__ . '/../includes/dept_academic_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
if ($pdo) {
    ensureDeptAcademicSchema($pdo);
}
$editItem = null;

// Department resolution
$deptCode = strtoupper(trim($_GET['dept'] ?? 'ME'));
$validDepts = [
    'CE'    => 'Computer Engineering',
    'IT'    => 'Information Technology',
    'ME'    => 'Mechanical Engineering',
    'CIVIL' => 'Civil Engineering',
    'EE'    => 'Electrical Engineering',
    'EC'    => 'Electronics & Communication',
    'AE'    => 'Automobile Engineering',
    'AM'    => 'Applied Mechanics',
    'SH'    => 'Science & Humanities'
];
if (!isset($validDepts[$deptCode])) {
    $deptCode = 'ME';
}
$deptName = $validDepts[$deptCode];

$deptFolderMap = [
    'CE'    => 'computer',
    'IT'    => 'information-technology',
    'ME'    => 'mechanical',
    'CIVIL' => 'civil',
    'AE'    => 'automobile',
    'AM'    => 'applied-mechanics',
    'EE'    => 'electrical',
    'EC'    => 'electronics-and-communication',
    'SH'    => 'science-and-humanities'
];
$liveDeptFolder = $deptFolderMap[$deptCode] ?? 'mechanical';
$livePageUrl = "../departments/{$liveDeptFolder}/index.php#academic-calendar";

// POST Add / Edit (PDF only up to 100MB)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP Control Panel.');
        header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
        exit;
    }

    $action = $_POST['action'] ?? '';
    $academic_year = trim($_POST['academic_year'] ?? '');
    $term_type = trim($_POST['term_type'] ?? 'EVEN Term');
    $term_label = trim($_POST['term_label'] ?? '');
    $status_label = trim($_POST['status_label'] ?? 'Active');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (!in_array($term_type, ['EVEN Term', 'ODD Term', 'Full Year'], true)) {
        $term_type = 'EVEN Term';
    }
    if (!in_array($status_label, ['Active', 'Archived'], true)) {
        $status_label = 'Active';
    }
    if ($term_label === '' && $academic_year !== '') {
        $term_label = str_replace(' Term', '', $term_type) . ' ' . $academic_year;
    }

    if ($action === 'add') {
        if ($academic_year === '' || $term_label === '') {
            setFlashMessage('danger', 'Academic Year and Term / Schedule Label are required.');
            header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
            exit;
        }
        if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] === UPLOAD_ERR_NO_FILE) {
            setFlashMessage('danger', 'Please select a PDF file (Max 100MB).');
            header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
            exit;
        }

        $upload = handlePdfUpload('pdf_file', 'dept_calendars/' . strtolower($deptCode));
        if (!$upload['success']) {
            setFlashMessage('danger', $upload['error']);
            header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
            exit;
        }

        // Latest uploaded calendar stays Active on top; archive all previous calendars
        gecmArchiveOtherDeptCalendars($pdo, $deptCode);
        $status_label = 'Active';

        $stmt = $pdo->prepare("
            INSERT INTO department_academic_calendars
            (dept_code, academic_year, term_type, term_label, status_label, file_path, file_size, display_order, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $deptCode, $academic_year, $term_type, $term_label, $status_label,
            $upload['path'], ($upload['file_size'] ?? null), $display_order, $is_active
        ]);
        setFlashMessage('success', 'New Academic Calendar uploaded as Active (previous calendars archived).');
        header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
        exit;
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $existingPdf = trim($_POST['existing_pdf'] ?? '');
        $existingSize = trim($_POST['existing_size'] ?? '');

        if ($id <= 0 || $academic_year === '' || $term_label === '') {
            setFlashMessage('danger', 'Valid ID, Academic Year, and Term Label are required.');
            header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
            exit;
        }

        $pdfPath = $existingPdf;
        $fileSize = $existingSize;

        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = handlePdfUpload('pdf_file', 'dept_calendars/' . strtolower($deptCode), $existingPdf ?: null);
            if (!$upload['success']) {
                setFlashMessage('danger', $upload['error']);
                header('Location: dept-calendar.php?dept=' . urlencode($deptCode) . '&edit=' . $id);
                exit;
            }
            $pdfPath = $upload['path'];
            $fileSize = $upload['file_size'] ?? $existingSize;
            if ($existingPdf !== '' && $pdfPath !== $existingPdf) {
                gecmDeleteDeptAsset($existingPdf);
            }
        }

        if ($status_label === 'Active') {
            gecmArchiveOtherDeptCalendars($pdo, $deptCode, $id);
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
            $display_order, $is_active, $id, $deptCode
        ]);
        setFlashMessage('success', 'Academic calendar updated successfully!');
        header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
        exit;
    }
}

// GET Toggle / Delete / Edit
if (isset($_GET['delete']) && $pdo) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $stmtOld = $pdo->prepare("SELECT file_path FROM department_academic_calendars WHERE id = ? AND dept_code = ?");
        $stmtOld->execute([$id, $deptCode]);
        $oldPath = (string)($stmtOld->fetchColumn() ?: '');

        $pdo->prepare("DELETE FROM department_academic_calendars WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        if ($oldPath !== '') {
            gecmDeleteDeptAsset($oldPath);
        }
        setFlashMessage('success', 'Academic calendar entry deleted!');
    }
    header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
    exit;
}

if (isset($_GET['toggle']) && $pdo) {
    $id = (int)$_GET['toggle'];
    if ($id > 0) {
        $pdo->prepare("UPDATE department_academic_calendars SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        setFlashMessage('info', 'Calendar visibility updated.');
    }
    header('Location: dept-calendar.php?dept=' . urlencode($deptCode));
    exit;
}

if (isset($_GET['edit']) && $pdo) {
    $id = (int)$_GET['edit'];
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM department_academic_calendars WHERE id = ? AND dept_code = ?");
        $stmt->execute([$id, $deptCode]);
        $editItem = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$calendars = [];
if ($pdo) {
    $calendars = gecmFetchDeptCalendars($pdo, $deptCode, false);
}

$current_page = 'dept-calendar';
$page_title = $deptName . ' - Department Academic Calendar';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/dept_subnav.php';
?>

<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <h2 class="card-title"><?= htmlspecialchars($deptName) ?> - Academic Calendar (PDF)</h2>
            <p style="color: #64748b; font-size: 13.5px; margin-top: 4px;">
                Upload official department academic calendar PDF files (Max 100MB).
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($livePageUrl) ?>" target="_blank" class="btn-secondary" style="text-decoration: none; display: flex; align-items: center; gap: 6px; padding: 8px 16px;">
                <i class="fas fa-external-link-alt"></i> View Live Page
            </a>
            <button type="button" class="btn-add-new" onclick="openModal('addCalModal')">
                + Add Calendar PDF
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table" id="calTable">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Academic Year</th>
                    <th>Term / Schedule</th>
                    <th style="width: 110px;">Status Badge</th>
                    <th style="width: 170px;">PDF Document</th>
                    <th style="width: 100px;">Visibility</th>
                    <th style="width: 120px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($calendars)): ?>
                    <tr class="no-records-row">
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No academic calendar entries found for <?= htmlspecialchars($deptName) ?>. Click "+ Add Calendar PDF" above.
                        </td>
                    </tr>
                <?php else: ?>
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
                                    <a href="../<?= htmlspecialchars(ltrim($cal['file_path'], '/')) ?>" target="_blank" style="color: #0284c7; font-weight: 600;">
                                        <i class="fas fa-file-pdf" style="color: #dc2626;"></i> View PDF <?= !empty($cal['file_size']) ? '(' . htmlspecialchars($cal['file_size']) . ')' : '' ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 12.5px;">Awaiting PDF</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="dept-calendar.php?dept=<?= urlencode($deptCode) ?>&toggle=<?= (int)$cal['id'] ?>" class="status-pill <?= !empty($cal['is_active']) ? 'active' : 'inactive' ?>">
                                    <?= !empty($cal['is_active']) ? 'Visible' : 'Hidden' ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="dept-calendar.php?dept=<?= urlencode($deptCode) ?>&edit=<?= (int)$cal['id'] ?>" class="btn-action edit" title="Edit / Upload PDF">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="dept-calendar.php?dept=<?= urlencode($deptCode) ?>&delete=<?= (int)$cal['id'] ?>" class="btn-action delete" title="Delete" onclick="return confirm('Delete this calendar entry and PDF?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: ADD CALENDAR PDF -->
<div class="modal-overlay" id="addCalModal">
    <div class="modal-dialog" style="max-width: 580px;">
        <div class="modal-header">
            <h3 class="modal-title">Add Department Academic Calendar (PDF)</h3>
            <button type="button" class="btn-close-modal" onclick="closeModal('addCalModal')">&times;</button>
        </div>
        <form action="dept-calendar.php?dept=<?= urlencode($deptCode) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="add_cal_year">Academic Year <span class="required">*</span></label>
                        <input type="text" name="academic_year" id="add_cal_year" class="form-control" placeholder="e.g. 2025-26" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add_cal_type">Term Type</label>
                        <select name="term_type" id="add_cal_type" class="form-control">
                            <option value="EVEN Term">EVEN Term</option>
                            <option value="ODD Term">ODD Term</option>
                            <option value="Full Year">Full Year</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add_cal_label">Term / Schedule Label <span class="required">*</span></label>
                    <input type="text" name="term_label" id="add_cal_label" class="form-control" placeholder="e.g. EVEN 2025-26" required>
                    <small style="color: #0284c7; font-size: 11.5px; display: block; margin-top: 4px;">
                        Newly uploaded calendar will automatically be set as <strong>Active</strong> on top, and older ones will move to <strong>Archived</strong>.
                    </small>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add_cal_pdf">Calendar PDF File <span class="required">*</span></label>
                    <input type="file" name="pdf_file" id="add_cal_pdf" class="form-control" accept="application/pdf,.pdf" required>
                    <small style="color: #64748b; font-size: 11.5px;">Only .pdf files allowed. Maximum size: 100MB.</small>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="add_cal_order">Display Order</label>
                        <input type="number" name="display_order" id="add_cal_order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Display on public department website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('addCalModal')">Cancel</button>
                <button type="submit" class="btn-add-new">Upload &amp; Publish PDF</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT CALENDAR PDF -->
<?php if ($editItem): ?>
<div class="modal-overlay active" id="editCalModal">
    <div class="modal-dialog" style="max-width: 580px;">
        <div class="modal-header">
            <h3 class="modal-title">Edit Academic Calendar</h3>
            <a href="dept-calendar.php?dept=<?= urlencode($deptCode) ?>" class="btn-close-modal">&times;</a>
        </div>
        <form action="dept-calendar.php?dept=<?= urlencode($deptCode) ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
            <input type="hidden" name="existing_pdf" value="<?= htmlspecialchars($editItem['file_path'] ?? '') ?>">
            <input type="hidden" name="existing_size" value="<?= htmlspecialchars($editItem['file_size'] ?? '') ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Academic Year <span class="required">*</span></label>
                        <input type="text" name="academic_year" class="form-control" value="<?= htmlspecialchars($editItem['academic_year']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Term Type</label>
                        <select name="term_type" class="form-control">
                            <?php foreach (['EVEN Term', 'ODD Term', 'Full Year'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($editItem['term_type'] === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Term / Schedule Label <span class="required">*</span></label>
                        <input type="text" name="term_label" class="form-control" value="<?= htmlspecialchars($editItem['term_label']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Badge</label>
                        <select name="status_label" class="form-control">
                            <?php foreach (['Active', 'Archived'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($editItem['status_label'] === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload / Replace Calendar PDF <?= empty($editItem['file_path']) ? '(Recommended)' : '(Leave empty to keep current)' ?></label>
                    <?php if (!empty($editItem['file_path'])): ?>
                        <div style="font-size: 12px; color: #0284c7; margin-bottom: 6px;">
                            Current PDF: <a href="../<?= htmlspecialchars(ltrim($editItem['file_path'], '/')) ?>" target="_blank"><?= basename($editItem['file_path']) ?></a> <?= !empty($editItem['file_size']) ? '(' . htmlspecialchars($editItem['file_size']) . ')' : '' ?>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="pdf_file" class="form-control" accept="application/pdf,.pdf">
                    <small style="color: #64748b; font-size: 11.5px;">Only .pdf allowed. Maximum size: 100MB.</small>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= (int)$editItem['display_order'] ?>" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" <?= !empty($editItem['is_active']) ? 'checked' : '' ?>>
                        <span>Display on public department website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <a href="dept-calendar.php?dept=<?= urlencode($deptCode) ?>" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-add-new">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

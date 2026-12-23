<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload_helper.php';
require_once __DIR__ . '/../includes/dept_academic_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
if ($pdo) {
    ensureDeptAcademicSchema($pdo);
}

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
$livePageUrl = "../departments/{$liveDeptFolder}/index.php#instruction-material";

$subTab = $_GET['tab'] ?? 'materials';
if (!in_array($subTab, ['materials', 'resources', 'feedback'], true)) {
    $subTab = 'materials';
}

// POST Handlers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP Control Panel.');
        header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=' . urlencode($subTab));
        exit;
    }

    $formType = $_POST['form_type'] ?? '';

    if ($formType === 'material') {
        $action = $_POST['action'] ?? 'add';
        $semester = trim($_POST['semester'] ?? 'All Semesters');
        $subject_code = trim($_POST['subject_code'] ?? '');
        $subject_name = trim($_POST['subject_name'] ?? '');
        $material_type = trim($_POST['material_type'] ?? 'Lecture Notes');
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $safeDriveUrl = gecmSanitizeDirectLink($_POST['drive_url'] ?? '');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if ($subject_name === '' || $title === '' || $safeDriveUrl === '') {
            setFlashMessage('danger', 'Material Title, Subject Name, and a valid Google Drive HTTP/HTTPS URL are required.');
            header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=materials');
            exit;
        }

        if ($action === 'add') {
            $stmt = $pdo->prepare("
                INSERT INTO department_instruction_materials
                (dept_code, semester, subject_code, subject_name, material_type, title, description, file_path, file_size, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?)
            ");
            $stmt->execute([
                $deptCode, $semester, ($subject_code !== '' ? $subject_code : null), $subject_name,
                $material_type, $title, ($description !== '' ? $description : null),
                $safeDriveUrl, $display_order, $is_active
            ]);
            setFlashMessage('success', 'Instruction material Google Drive link added successfully!');
        } elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE department_instruction_materials
                    SET semester = ?, subject_code = ?, subject_name = ?, material_type = ?, title = ?,
                        description = ?, file_path = ?, file_size = NULL, display_order = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ? AND dept_code = ?
                ");
                $stmt->execute([
                    $semester, ($subject_code !== '' ? $subject_code : null), $subject_name, $material_type, $title,
                    ($description !== '' ? $description : null), $safeDriveUrl,
                    $display_order, $is_active, $id, $deptCode
                ]);
                setFlashMessage('success', 'Instruction material Google Drive link updated successfully!');
            }
        }
        header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=materials');
        exit;

    } elseif ($formType === 'resource') {
        $action = $_POST['action'] ?? 'add';
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $safeUrl = gecmSanitizeDirectLink($_POST['url'] ?? '');
        $link_label = trim($_POST['link_label'] ?? 'Open Resource');
        $icon_class = trim($_POST['icon_class'] ?? 'fas fa-external-link-alt');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $allowedIcons = [
            'fas fa-laptop-code', 'fas fa-flask', 'fas fa-book-reader', 'fas fa-drafting-compass',
            'fas fa-video', 'fas fa-folder-open', 'fas fa-globe', 'fas fa-external-link-alt'
        ];
        if (!in_array($icon_class, $allowedIcons, true)) {
            $icon_class = 'fas fa-external-link-alt';
        }
        if ($link_label === '') {
            $link_label = 'Open Resource';
        }
        if ($title === '' || $safeUrl === '') {
            setFlashMessage('danger', 'Resource Title and valid HTTP/HTTPS Direct Link URL are required.');
            header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=resources');
            exit;
        }

        if ($action === 'add') {
            $stmt = $pdo->prepare("
                INSERT INTO department_learning_resources
                (dept_code, title, description, url, link_label, icon_class, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$deptCode, $title, ($description !== '' ? $description : null), $safeUrl, $link_label, $icon_class, $display_order, $is_active]);
            setFlashMessage('success', 'Learning resource direct link added!');
        } elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE department_learning_resources
                    SET title = ?, description = ?, url = ?, link_label = ?, icon_class = ?,
                        display_order = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ? AND dept_code = ?
                ");
                $stmt->execute([$title, ($description !== '' ? $description : null), $safeUrl, $link_label, $icon_class, $display_order, $is_active, $id, $deptCode]);
                setFlashMessage('success', 'Learning resource updated!');
            }
        }
        header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=resources');
        exit;

    } elseif ($formType === 'feedback') {
        $heading = trim($_POST['heading'] ?? 'Instructional Material Feedback Process');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $process_description = trim($_POST['process_description'] ?? '');
        $rawUrl = trim($_POST['feedback_url'] ?? '');
        $safeUrl = ($rawUrl !== '') ? gecmSanitizeDirectLink($rawUrl) : '';
        $button_label = trim($_POST['button_label'] ?? 'Open Feedback Form');
        $status_note = trim($_POST['status_note'] ?? 'Feedback form links will be activated during the instructional feedback window.');
        $is_form_open = isset($_POST['is_form_open']) ? 1 : 0;

        if ($rawUrl !== '' && $safeUrl === '') {
            setFlashMessage('danger', 'Please provide a valid HTTP/HTTPS feedback link URL.');
            header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=feedback');
            exit;
        }
        if ($is_form_open === 1 && $safeUrl === '') {
            setFlashMessage('danger', 'Please enter a Feedback Form URL before enabling the active feedback button.');
            header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=feedback');
            exit;
        }
        if ($heading === '') {
            $heading = 'Instructional Material Feedback Process';
        }
        if ($button_label === '') {
            $button_label = 'Open Feedback Form';
        }

        $stmt = $pdo->prepare("
            INSERT INTO department_instruction_feedback
            (dept_code, heading, subtitle, process_description, feedback_url, button_label, status_note, is_form_open)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                heading = VALUES(heading),
                subtitle = VALUES(subtitle),
                process_description = VALUES(process_description),
                feedback_url = VALUES(feedback_url),
                button_label = VALUES(button_label),
                status_note = VALUES(status_note),
                is_form_open = VALUES(is_form_open)
        ");
        $stmt->execute([
            $deptCode, $heading, $subtitle, $process_description,
            ($safeUrl !== '' ? $safeUrl : null), $button_label, $status_note, $is_form_open
        ]);
        setFlashMessage('success', 'Feedback link settings saved successfully!');
        header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=feedback');
        exit;
    }
}

// GET Toggle / Delete Handlers
if (isset($_GET['del_mat']) && $pdo) {
    $id = (int)$_GET['del_mat'];
    if ($id > 0) {
        $stmtOld = $pdo->prepare("SELECT file_path FROM department_instruction_materials WHERE id = ? AND dept_code = ?");
        $stmtOld->execute([$id, $deptCode]);
        $oldPath = (string)($stmtOld->fetchColumn() ?: '');
        $pdo->prepare("DELETE FROM department_instruction_materials WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        if ($oldPath !== '') {
            gecmDeleteDeptAsset($oldPath);
        }
        setFlashMessage('success', 'Instruction material deleted!');
    }
    header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=materials');
    exit;
}

if (isset($_GET['tog_mat']) && $pdo) {
    $id = (int)$_GET['tog_mat'];
    if ($id > 0) {
        $pdo->prepare("UPDATE department_instruction_materials SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        setFlashMessage('info', 'Material visibility updated.');
    }
    header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=materials');
    exit;
}

if (isset($_GET['del_res']) && $pdo) {
    $id = (int)$_GET['del_res'];
    if ($id > 0) {
        $pdo->prepare("DELETE FROM department_learning_resources WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        setFlashMessage('success', 'Learning resource deleted!');
    }
    header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=resources');
    exit;
}

if (isset($_GET['tog_res']) && $pdo) {
    $id = (int)$_GET['tog_res'];
    if ($id > 0) {
        $pdo->prepare("UPDATE department_learning_resources SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
        setFlashMessage('info', 'Learning resource visibility updated.');
    }
    header('Location: dept-materials.php?dept=' . urlencode($deptCode) . '&tab=resources');
    exit;
}

// Fetch data
$materials = [];
$resources = [];
$feedbackCfg = [
    'heading' => 'Instructional Material Feedback Process',
    'subtitle' => 'Your constructive feedback helps us elevate course clarity, laboratory exercises, and digital learning outcomes.',
    'process_description' => 'Students are encouraged to provide objective evaluation on content depth, clarity, and relevance.',
    'feedback_url' => '',
    'button_label' => 'Open Feedback Form',
    'status_note' => 'Feedback form links will be activated during the instructional feedback window.',
    'is_form_open' => 0
];
$editMat = null;
$editRes = null;

if ($pdo) {
    $stmtMat = $pdo->prepare("SELECT * FROM department_instruction_materials WHERE dept_code = ? ORDER BY display_order ASC, id DESC");
    $stmtMat->execute([$deptCode]);
    $materials = $stmtMat->fetchAll(PDO::FETCH_ASSOC);

    $stmtRes = $pdo->prepare("SELECT * FROM department_learning_resources WHERE dept_code = ? ORDER BY display_order ASC, id DESC");
    $stmtRes->execute([$deptCode]);
    $resources = $stmtRes->fetchAll(PDO::FETCH_ASSOC);

    $stmtFb = $pdo->prepare("SELECT * FROM department_instruction_feedback WHERE dept_code = ? LIMIT 1");
    $stmtFb->execute([$deptCode]);
    $fbRow = $stmtFb->fetch(PDO::FETCH_ASSOC);
    if ($fbRow) {
        $feedbackCfg = $fbRow;
    }

    if (isset($_GET['edit_mat'])) {
        $subTab = 'materials';
        $st = $pdo->prepare("SELECT * FROM department_instruction_materials WHERE id = ? AND dept_code = ?");
        $st->execute([(int)$_GET['edit_mat'], $deptCode]);
        $editMat = $st->fetch(PDO::FETCH_ASSOC);
    }
    if (isset($_GET['edit_res'])) {
        $subTab = 'resources';
        $st = $pdo->prepare("SELECT * FROM department_learning_resources WHERE id = ? AND dept_code = ?");
        $st->execute([(int)$_GET['edit_res'], $deptCode]);
        $editRes = $st->fetch(PDO::FETCH_ASSOC);
    }
}

$current_page = 'dept-materials';
$page_title = $deptName . ' - Instruction Materials & Resources';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/dept_subnav.php';
?>

<!-- Sub-Tabs within Instruction Material Module -->
<div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($subTab === 'materials') ? 'background: #0f172a; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Instruction Material Links (<?= count($materials) ?>)
    </a>
    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($subTab === 'resources') ? 'background: #0f172a; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Learning Resources Links (<?= count($resources) ?>)
    </a>
    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=feedback" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($subTab === 'feedback') ? 'background: #0f172a; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Feedback Form Link
    </a>
</div>

<?php if ($subTab === 'materials'): ?>
<!-- ==================== TAB 1: INSTRUCTION MATERIAL (GDRIVE LINKS) ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <h2 class="card-title"><?= htmlspecialchars($deptName) ?> - Instruction Material (Google Drive Links)</h2>
            <p style="color: #64748b; font-size: 13.5px; margin-top: 4px;">Add Google Drive folder or file links for course notes, lab manuals, and question banks.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?= htmlspecialchars($livePageUrl) ?>" target="_blank" class="btn-secondary" style="text-decoration: none; display: flex; align-items: center; gap: 6px; padding: 8px 16px;">
                <i class="fas fa-external-link-alt"></i> View Live Page
            </a>
            <button type="button" class="btn-add-new" onclick="openModal('addMatModal')">
                + Add Material Link
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Material Title &amp; Subject</th>
                    <th style="width: 110px;">Semester</th>
                    <th style="width: 140px;">Category</th>
                    <th>Google Drive Link</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 120px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($materials)): ?>
                    <tr class="no-records-row">
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No instruction material Google Drive links added for <?= htmlspecialchars($deptName) ?> yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($materials as $mat):
                        $rawMatUrl = trim((string)($mat['file_path'] ?? ''));
                        $matHref = preg_match('#^https?://#i', $rawMatUrl) ? $rawMatUrl : ('../' . ltrim($rawMatUrl, '/'));
                    ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--admin-primary); text-align: center;">#<?= (int)$mat['display_order'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($mat['title']) ?></strong>
                                <div style="font-size: 12.5px; color: #64748b;">
                                    <?= htmlspecialchars($mat['subject_name']) ?>
                                    <?= !empty($mat['subject_code']) ? ' (' . htmlspecialchars($mat['subject_code']) . ')' : '' ?>
                                </div>
                            </td>
                            <td><span class="badge badge-secondary"><?= htmlspecialchars($mat['semester']) ?></span></td>
                            <td><?= htmlspecialchars($mat['material_type']) ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($matHref) ?>" target="_blank" rel="noopener noreferrer" style="color: #009dff; font-weight: 500; word-break: break-all;">
                                    <?= htmlspecialchars($rawMatUrl) ?> <i class="fas fa-external-link-alt" style="font-size: 11px;"></i>
                                </a>
                            </td>
                            <td>
                                <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials&tog_mat=<?= (int)$mat['id'] ?>" class="status-pill <?= !empty($mat['is_active']) ? 'active' : 'inactive' ?>">
                                    <?= !empty($mat['is_active']) ? 'Visible' : 'Hidden' ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials&edit_mat=<?= (int)$mat['id'] ?>" class="btn-action edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials&del_mat=<?= (int)$mat['id'] ?>" class="btn-action delete" title="Delete" onclick="return confirm('Delete this material link?');">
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

<!-- ADD MATERIAL MODAL -->
<div class="modal-overlay" id="addMatModal">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">Add Instruction Material (Google Drive Link)</h3>
            <button type="button" class="btn-close-modal" onclick="closeModal('addMatModal')">&times;</button>
        </div>
        <form action="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials" method="POST">
            <input type="hidden" name="form_type" value="material">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Material Title <span class="required">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Unit 1 Lecture Notes" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Subject Name <span class="required">*</span></label>
                        <input type="text" name="subject_name" class="form-control" placeholder="e.g. Thermodynamics" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="subject_code" class="form-control" placeholder="e.g. 3131905">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control">
                            <option value="All Semesters">All Semesters</option>
                            <option value="Sem 1">Semester 1</option>
                            <option value="Sem 2">Semester 2</option>
                            <option value="Sem 3">Semester 3</option>
                            <option value="Sem 4">Semester 4</option>
                            <option value="Sem 5">Semester 5</option>
                            <option value="Sem 6">Semester 6</option>
                            <option value="Sem 7">Semester 7</option>
                            <option value="Sem 8">Semester 8</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Material Type</label>
                        <select name="material_type" class="form-control">
                            <option value="Lecture Notes">Lecture Notes</option>
                            <option value="Lab Manual">Lab Manual</option>
                            <option value="Assignment">Assignment Sheet</option>
                            <option value="Question Bank">Question Bank</option>
                            <option value="Presentation">Presentation / Slides</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Google Drive Link (URL) <span class="required">*</span></label>
                    <input type="url" name="drive_url" class="form-control" placeholder="https://drive.google.com/..." required>
                    <small style="color: #64748b; font-size: 11.5px;">Clicking this material on the public website redirects directly to this Google Drive link.</small>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="1" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Display on public website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('addMatModal')">Cancel</button>
                <button type="submit" class="btn-add-new">Save Material Link</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MATERIAL MODAL -->
<?php if ($editMat): ?>
<div class="modal-overlay active" id="editMatModal">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">Edit Instruction Material</h3>
            <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials" class="btn-close-modal">&times;</a>
        </div>
        <form action="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials" method="POST">
            <input type="hidden" name="form_type" value="material">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= (int)$editMat['id'] ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Material Title <span class="required">*</span></label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($editMat['title']) ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Subject Name <span class="required">*</span></label>
                        <input type="text" name="subject_name" class="form-control" value="<?= htmlspecialchars($editMat['subject_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="subject_code" class="form-control" value="<?= htmlspecialchars($editMat['subject_code'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control">
                            <?php foreach (['All Semesters','Sem 1','Sem 2','Sem 3','Sem 4','Sem 5','Sem 6','Sem 7','Sem 8'] as $semOpt): ?>
                                <option value="<?= $semOpt ?>" <?= ($editMat['semester'] === $semOpt) ? 'selected' : '' ?>><?= $semOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Material Type</label>
                        <select name="material_type" class="form-control">
                            <?php foreach (['Lecture Notes','Lab Manual','Assignment','Question Bank','Presentation'] as $typeOpt): ?>
                                <option value="<?= $typeOpt ?>" <?= ($editMat['material_type'] === $typeOpt) ? 'selected' : '' ?>><?= $typeOpt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($editMat['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Google Drive Link (URL) <span class="required">*</span></label>
                    <input type="url" name="drive_url" class="form-control" placeholder="https://drive.google.com/..." value="<?= htmlspecialchars($editMat['file_path'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= (int)$editMat['display_order'] ?>" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" <?= !empty($editMat['is_active']) ? 'checked' : '' ?>>
                        <span>Display on public website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=materials" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-add-new">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php elseif ($subTab === 'resources'): ?>
<!-- ==================== TAB 2: LEARNING RESOURCES (DIRECT LINKS) ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <h2 class="card-title"><?= htmlspecialchars($deptName) ?> - Learning Resources (Direct Links)</h2>
            <p style="color: #64748b; font-size: 13.5px; margin-top: 4px;">
                Add direct links for e-learning portals or drives. Clicking a resource card on the public page redirects straight to its URL.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="../departments/<?= htmlspecialchars($liveDeptFolder) ?>/index.php#learning-resources" target="_blank" class="btn-secondary" style="text-decoration: none; display: flex; align-items: center; gap: 6px; padding: 8px 16px;">
                <i class="fas fa-external-link-alt"></i> View Live Page
            </a>
            <button type="button" class="btn-add-new" onclick="openModal('addResModal')">
                + Add Resource Link
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Resource Title</th>
                    <th>Direct Link URL</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 120px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($resources)): ?>
                    <tr class="no-records-row">
                        <td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">No learning resource links found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($resources as $res): ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--admin-primary); text-align: center;">#<?= (int)$res['display_order'] ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="<?= htmlspecialchars($res['icon_class']) ?>" style="color: #0284c7;"></i>
                                    <div>
                                        <strong><?= htmlspecialchars($res['title']) ?></strong>
                                        <?php if (!empty($res['description'])): ?>
                                            <div style="font-size: 12px; color: #64748b; max-width: 360px;"><?= htmlspecialchars($res['description']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="<?= htmlspecialchars($res['url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #009dff; font-weight: 500; word-break: break-all;">
                                    <?= htmlspecialchars($res['url']) ?> <i class="fas fa-external-link-alt" style="font-size: 11px;"></i>
                                </a>
                            </td>
                            <td>
                                <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources&tog_res=<?= (int)$res['id'] ?>" class="status-pill <?= !empty($res['is_active']) ? 'active' : 'inactive' ?>">
                                    <?= !empty($res['is_active']) ? 'Visible' : 'Hidden' ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources&edit_res=<?= (int)$res['id'] ?>" class="btn-action edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources&del_res=<?= (int)$res['id'] ?>" class="btn-action delete" title="Delete" onclick="return confirm('Delete this resource link?');">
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

<!-- ADD RESOURCE MODAL -->
<div class="modal-overlay" id="addResModal">
    <div class="modal-dialog" style="max-width: 580px;">
        <div class="modal-header">
            <h3 class="modal-title">Add Resource Direct Link</h3>
            <button type="button" class="btn-close-modal" onclick="closeModal('addResModal')">&times;</button>
        </div>
        <form action="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources" method="POST">
            <input type="hidden" name="form_type" value="resource">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Resource Title <span class="required">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. NPTEL & SWAYAM Online Courses" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Direct Link URL <span class="required">*</span></label>
                    <input type="url" name="url" class="form-control" placeholder="https://..." required>
                    <small style="color: #64748b; font-size: 11.5px;">Clicking this resource on the website redirects straight to this URL.</small>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Link Label</label>
                        <input type="text" name="link_label" class="form-control" value="Open Resource">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Card Icon</label>
                        <select name="icon_class" class="form-control">
                            <option value="fas fa-laptop-code">Online Course / Laptop</option>
                            <option value="fas fa-flask">Virtual Lab / Experiment</option>
                            <option value="fas fa-book-reader">Digital Library / Books</option>
                            <option value="fas fa-drafting-compass">CAD / Engineering Tools</option>
                            <option value="fas fa-video">Video Lectures</option>
                            <option value="fas fa-folder-open">Google Drive / Folder</option>
                            <option value="fas fa-globe">Web Portal</option>
                            <option value="fas fa-external-link-alt">External Link</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="1" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Display on public website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('addResModal')">Cancel</button>
                <button type="submit" class="btn-add-new">Save Resource Link</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT RESOURCE MODAL -->
<?php if ($editRes): ?>
<div class="modal-overlay active" id="editResModal">
    <div class="modal-dialog" style="max-width: 580px;">
        <div class="modal-header">
            <h3 class="modal-title">Edit Learning Resource</h3>
            <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources" class="btn-close-modal">&times;</a>
        </div>
        <form action="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources" method="POST">
            <input type="hidden" name="form_type" value="resource">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= (int)$editRes['id'] ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Resource Title <span class="required">*</span></label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($editRes['title']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Direct Link URL <span class="required">*</span></label>
                    <input type="url" name="url" class="form-control" value="<?= htmlspecialchars($editRes['url']) ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Link Label</label>
                        <input type="text" name="link_label" class="form-control" value="<?= htmlspecialchars($editRes['link_label']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Card Icon</label>
                        <select name="icon_class" class="form-control">
                            <?php
                            $iconOpts = [
                                'fas fa-laptop-code' => 'Online Course / Laptop',
                                'fas fa-flask' => 'Virtual Lab / Experiment',
                                'fas fa-book-reader' => 'Digital Library / Books',
                                'fas fa-drafting-compass' => 'CAD / Engineering Tools',
                                'fas fa-video' => 'Video Lectures',
                                'fas fa-folder-open' => 'Google Drive / Folder',
                                'fas fa-globe' => 'Web Portal',
                                'fas fa-external-link-alt' => 'External Link'
                            ];
                            foreach ($iconOpts as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= ($editRes['icon_class'] === $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editRes['description'] ?? '') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= (int)$editRes['display_order'] ?>" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" <?= !empty($editRes['is_active']) ? 'checked' : '' ?>>
                        <span>Display on public website</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <a href="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=resources" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-add-new">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php else: ?>
<!-- ==================== TAB 3: FEEDBACK FORM DIRECT LINK ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <h2 class="card-title"><?= htmlspecialchars($deptName) ?> - Feedback for Instruction Material</h2>
            <p style="color: #64748b; font-size: 13.5px; margin-top: 4px;">
                Set the direct Google Form or feedback portal link for students.
            </p>
        </div>
        <a href="../departments/<?= htmlspecialchars($liveDeptFolder) ?>/index.php#instruction-feedback" target="_blank" class="btn-secondary" style="text-decoration: none; display: flex; align-items: center; gap: 6px; padding: 8px 16px;">
            <i class="fas fa-external-link-alt"></i> View Live Page
        </a>
    </div>

    <div style="padding: 22px 24px;">
        <form action="dept-materials.php?dept=<?= urlencode($deptCode) ?>&tab=feedback" method="POST">
            <input type="hidden" name="form_type" value="feedback">

            <div class="form-group">
                <label class="form-label">Feedback Heading</label>
                <input type="text" name="heading" class="form-control" value="<?= htmlspecialchars($feedbackCfg['heading'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($feedbackCfg['subtitle'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Process Description</label>
                <textarea name="process_description" class="form-control" rows="3"><?= htmlspecialchars($feedbackCfg['process_description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Direct Feedback Form Link (URL)</label>
                    <input type="url" name="feedback_url" class="form-control" placeholder="https://forms.gle/..." value="<?= htmlspecialchars($feedbackCfg['feedback_url'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Button Label</label>
                    <input type="text" name="button_label" class="form-control" value="<?= htmlspecialchars($feedbackCfg['button_label'] ?? 'Open Feedback Form') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Inactive / Closed Window Notice</label>
                <input type="text" name="status_note" class="form-control" value="<?= htmlspecialchars($feedbackCfg['status_note'] ?? '') ?>">
            </div>
            <div class="form-group" style="margin-top: 12px;">
                <label class="form-check">
                    <input type="checkbox" name="is_form_open" value="1" <?= !empty($feedbackCfg['is_form_open']) ? 'checked' : '' ?>>
                    <span>Feedback Window Active (Show clickable direct link button on website)</span>
                </label>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn-add-new"><i class="fas fa-save"></i> Save Feedback Settings</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * Department Admin - Instruction Materials (PDF), Learning Resources (Direct Links),
 * and Feedback for Instruction Material (Direct Link)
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

$sectionTab = $_GET['tab'] ?? 'materials';
if (!in_array($sectionTab, ['materials', 'resources', 'feedback'], true)) {
    $sectionTab = 'materials';
}

$error = '';
$action = $_GET['action'] ?? '';

// -----------------------------------------------------------------------------
// GET DELETE / TOGGLE HANDLERS
// -----------------------------------------------------------------------------
if ($action === 'delete_material' && !empty($_GET['id']) && $pdo) {
    $delId = (int)$_GET['id'];
    try {
        $stmtOld = $pdo->prepare("SELECT file_path FROM department_instruction_materials WHERE id = ? AND dept_code = ?");
        $stmtOld->execute([$delId, $deptCode]);
        $oldPath = (string)($stmtOld->fetchColumn() ?: '');

        $pdo->prepare("DELETE FROM department_instruction_materials WHERE id = ? AND dept_code = ?")->execute([$delId, $deptCode]);
        if ($oldPath !== '') {
            gecmDeleteDeptAsset($oldPath);
        }
        setDeptFlash('success', 'Instruction material deleted.');
        header('Location: instruction-materials.php?tab=materials');
        exit;
    } catch (Exception $e) {
        $error = 'Delete failed: ' . $e->getMessage();
    }
}

if ($action === 'toggle_material' && !empty($_GET['id']) && $pdo) {
    $id = (int)$_GET['id'];
    $pdo->prepare("UPDATE department_instruction_materials SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
    setDeptFlash('success', 'Instruction material visibility updated.');
    header('Location: instruction-materials.php?tab=materials');
    exit;
}

if ($action === 'delete_resource' && !empty($_GET['id']) && $pdo) {
    $delId = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM department_learning_resources WHERE id = ? AND dept_code = ?")->execute([$delId, $deptCode]);
    setDeptFlash('success', 'Learning resource deleted.');
    header('Location: instruction-materials.php?tab=resources');
    exit;
}

if ($action === 'toggle_resource' && !empty($_GET['id']) && $pdo) {
    $id = (int)$_GET['id'];
    $pdo->prepare("UPDATE department_learning_resources SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND dept_code = ?")->execute([$id, $deptCode]);
    setDeptFlash('success', 'Learning resource visibility updated.');
    header('Location: instruction-materials.php?tab=resources');
    exit;
}

// -----------------------------------------------------------------------------
// POST HANDLERS
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $formType = $_POST['form_type'] ?? '';

    if ($formType === 'material') {
        $sectionTab = 'materials';
        $submitId = (int)($_POST['record_id'] ?? 0);
        $semester = trim($_POST['semester'] ?? 'All Semesters');
        $subject_code = trim($_POST['subject_code'] ?? '');
        $subject_name = trim($_POST['subject_name'] ?? '');
        $material_type = trim($_POST['material_type'] ?? 'Lecture Notes');
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $currentPdf = trim($_POST['current_pdf'] ?? '');
        $currentSize = trim($_POST['current_size'] ?? '');

        if ($subject_name === '' || $title === '') {
            $error = 'Subject Name and Material Title are required.';
        } else {
            $pdfPath = $currentPdf;
            $fileSize = $currentSize;
            $hasNewUpload = isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE;

            if ($submitId === 0 && !$hasNewUpload) {
                $error = 'Please upload a PDF file (Max 100MB).';
            } elseif ($hasNewUpload) {
                $deptSubdir = 'dept_materials/' . strtolower($deptCode);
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
                if ($submitId > 0) {
                    $stmt = $pdo->prepare("
                        UPDATE department_instruction_materials
                        SET semester = ?, subject_code = ?, subject_name = ?, material_type = ?, title = ?,
                            description = ?, file_path = ?, file_size = ?, display_order = ?, is_active = ?, updated_at = NOW()
                        WHERE id = ? AND dept_code = ?
                    ");
                    $stmt->execute([
                        $semester, ($subject_code !== '' ? $subject_code : null), $subject_name, $material_type, $title,
                        ($description !== '' ? $description : null), $pdfPath, ($fileSize !== '' ? $fileSize : null),
                        $display_order, $is_active, $submitId, $deptCode
                    ]);
                    setDeptFlash('success', 'Instruction material updated successfully.');
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO department_instruction_materials
                        (dept_code, semester, subject_code, subject_name, material_type, title, description, file_path, file_size, display_order, is_active)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $deptCode, $semester, ($subject_code !== '' ? $subject_code : null), $subject_name, $material_type, $title,
                        ($description !== '' ? $description : null), $pdfPath, ($fileSize !== '' ? $fileSize : null),
                        $display_order, $is_active
                    ]);
                    setDeptFlash('success', 'Instruction material uploaded successfully.');
                }
                header('Location: instruction-materials.php?tab=materials');
                exit;
            }
        }
    } elseif ($formType === 'resource') {
        $sectionTab = 'resources';
        $submitId = (int)($_POST['record_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $safeUrl = gecmSanitizeDirectLink($_POST['url'] ?? '');
        $link_label = trim($_POST['link_label'] ?? 'Visit Resource');
        $icon_class = trim($_POST['icon_class'] ?? 'fas fa-external-link-alt');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $allowedIcons = [
            'fas fa-laptop-code',
            'fas fa-flask',
            'fas fa-book-reader',
            'fas fa-drafting-compass',
            'fas fa-video',
            'fas fa-folder-open',
            'fas fa-globe',
            'fas fa-external-link-alt'
        ];
        if (!in_array($icon_class, $allowedIcons, true)) {
            $icon_class = 'fas fa-external-link-alt';
        }
        if ($link_label === '') {
            $link_label = 'Open Resource';
        }

        if ($title === '' || $safeUrl === '') {
            $error = 'Resource Title and a valid HTTP/HTTPS Direct Link URL are required.';
        } else {
            if ($submitId > 0) {
                $stmt = $pdo->prepare("
                    UPDATE department_learning_resources
                    SET title = ?, description = ?, url = ?, link_label = ?, icon_class = ?,
                        display_order = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ? AND dept_code = ?
                ");
                $stmt->execute([
                    $title, ($description !== '' ? $description : null), $safeUrl, $link_label, $icon_class,
                    $display_order, $is_active, $submitId, $deptCode
                ]);
                setDeptFlash('success', 'Learning resource link updated.');
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO department_learning_resources
                    (dept_code, title, description, url, link_label, icon_class, display_order, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $deptCode, $title, ($description !== '' ? $description : null), $safeUrl, $link_label, $icon_class,
                    $display_order, $is_active
                ]);
                setDeptFlash('success', 'Learning resource direct link added.');
            }
            header('Location: instruction-materials.php?tab=resources');
            exit;
        }
    } elseif ($formType === 'feedback') {
        $sectionTab = 'feedback';
        $heading = trim($_POST['heading'] ?? 'Instructional Material Feedback Process');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $process_description = trim($_POST['process_description'] ?? '');
        $rawFeedbackUrl = trim($_POST['feedback_url'] ?? '');
        $safeFeedbackUrl = ($rawFeedbackUrl !== '') ? gecmSanitizeDirectLink($rawFeedbackUrl) : '';
        $button_label = trim($_POST['button_label'] ?? 'Open Feedback Form');
        $status_note = trim($_POST['status_note'] ?? 'Feedback form links will be activated during the instructional feedback window.');
        $is_form_open = isset($_POST['is_form_open']) ? 1 : 0;

        if ($rawFeedbackUrl !== '' && $safeFeedbackUrl === '') {
            $error = 'Please enter a valid HTTP or HTTPS feedback link URL.';
        } elseif ($is_form_open === 1 && $safeFeedbackUrl === '') {
            $error = 'Please enter the direct feedback link URL before activating the feedback form.';
        } else {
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
                ($safeFeedbackUrl !== '' ? $safeFeedbackUrl : null),
                $button_label, $status_note, $is_form_open
            ]);
            setDeptFlash('success', 'Feedback link settings saved successfully.');
            header('Location: instruction-materials.php?tab=feedback');
            exit;
        }
    }
}

$pageTitle = 'Instruction Materials & Resources';
$pageHeading = 'Instruction Materials & Resources';
$activeTab = 'instruction-materials';
require_once __DIR__ . '/includes/header.php';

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

if ($pdo) {
    $stmtMat = $pdo->prepare("SELECT * FROM department_instruction_materials WHERE dept_code = ? ORDER BY display_order ASC, id DESC");
    $stmtMat->execute([$deptCode]);
    $materials = $stmtMat->fetchAll(PDO::FETCH_ASSOC);

    $stmtRes = $pdo->prepare("SELECT * FROM department_learning_resources WHERE dept_code = ? ORDER BY display_order ASC, id DESC");
    $stmtRes->execute([$deptCode]);
    $resources = $stmtRes->fetchAll(PDO::FETCH_ASSOC);

    $stmtFb = $pdo->prepare("SELECT * FROM department_instruction_feedback WHERE dept_code = ? LIMIT 1");
    $stmtFb->execute([$deptCode]);
    $rowFb = $stmtFb->fetch(PDO::FETCH_ASSOC);
    if ($rowFb) {
        $feedbackCfg = $rowFb;
    }
}
?>

<?php if (!empty($error)): ?>
    <div class="admin-alert admin-alert-danger">
        <span><?= htmlspecialchars($error) ?></span>
    </div>
<?php endif; ?>

<!-- Sub-Navigation Tabs -->
<div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
    <a href="instruction-materials.php?tab=materials" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($sectionTab === 'materials') ? 'background: #1a263d; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Instruction Material PDFs (<?= count($materials) ?>)
    </a>
    <a href="instruction-materials.php?tab=resources" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($sectionTab === 'resources') ? 'background: #1a263d; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Learning Resources Links (<?= count($resources) ?>)
    </a>
    <a href="instruction-materials.php?tab=feedback" class="btn-sm" style="padding: 9px 18px; border-radius: 6px; font-weight: 600; font-size: 13.5px; text-decoration: none; <?= ($sectionTab === 'feedback') ? 'background: #1a263d; color: #ffffff;' : 'background: #ffffff; color: #334155; border: 1px solid #cbd5e1;' ?>">
        Feedback Form Link
    </a>
</div>

<?php if ($sectionTab === 'materials'): ?>
<!-- ==================== TAB 1: INSTRUCTION MATERIAL PDFs ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div>
            <h2 class="card-title">Instruction Material (Lecture Notes, Lab Manuals &amp; Assignments)</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: var(--admin-text-muted);">Upload subject-wise PDF materials for students (Max 100MB per PDF).</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($livePageUrl) ?>#instruction-material" target="_blank" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-external-link-alt"></i> View on Site
            </a>
            <button type="button" class="btn-add-new" onclick="openMatModal()">
                + Upload Material PDF
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <?php if (empty($materials)): ?>
            <div style="text-align: center; padding: 48px 20px; color: var(--admin-text-muted);">
                <p>No instruction material PDFs uploaded yet for <?= htmlspecialchars($deptName) ?>.</p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Order</th>
                        <th>Title &amp; Subject</th>
                        <th style="width: 110px;">Semester</th>
                        <th style="width: 130px;">Category</th>
                        <th style="width: 150px;">PDF</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 120px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materials as $mat): ?>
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
                                <a href="../<?= htmlspecialchars(ltrim($mat['file_path'], '/')) ?>" target="_blank" style="color: var(--admin-primary); font-weight: 600;">
                                    <i class="fas fa-file-pdf" style="color: #dc2626;"></i> View PDF <?= !empty($mat['file_size']) ? '(' . htmlspecialchars($mat['file_size']) . ')' : '' ?>
                                </a>
                            </td>
                            <td>
                                <a href="instruction-materials.php?tab=materials&action=toggle_material&id=<?= (int)$mat['id'] ?>">
                                    <?= !empty($mat['is_active']) ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Hidden</span>' ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="javascript:void(0);" onclick='editMatModal(<?= htmlspecialchars(json_encode($mat), ENT_QUOTES, "UTF-8") ?>)' class="btn-table-action btn-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="instruction-materials.php?tab=materials&action=delete_material&id=<?= (int)$mat['id'] ?>" class="btn-table-action btn-delete" title="Delete" onclick="return confirm('Delete this material PDF?');">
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

<!-- MODAL: ADD / EDIT MATERIAL -->
<div class="modal-overlay" id="matModal">
    <div class="modal-dialog" style="max-width: 620px;">
        <div class="modal-header">
            <h3 class="modal-title" id="matModalTitle">Upload Instruction Material</h3>
            <button type="button" class="btn-close-modal" onclick="closeMatModal()">&times;</button>
        </div>
        <form action="instruction-materials.php?tab=materials" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_type" value="material">
            <input type="hidden" name="record_id" id="mat_record_id" value="0">
            <input type="hidden" name="current_pdf" id="mat_current_pdf" value="">
            <input type="hidden" name="current_size" id="mat_current_size" value="">

            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="mat_title">Material Title <span class="required">*</span></label>
                    <input type="text" name="title" id="mat_title" class="form-control" placeholder="e.g. Unit 1 & 2 Lecture Notes" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="mat_subject">Subject Name <span class="required">*</span></label>
                        <input type="text" name="subject_name" id="mat_subject" class="form-control" placeholder="e.g. Engineering Thermodynamics" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="mat_code">Subject Code</label>
                        <input type="text" name="subject_code" id="mat_code" class="form-control" placeholder="e.g. 3131905">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="mat_sem">Semester</label>
                        <select name="semester" id="mat_sem" class="form-control">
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
                        <label class="form-label" for="mat_type">Material Type</label>
                        <select name="material_type" id="mat_type" class="form-control">
                            <option value="Lecture Notes">Lecture Notes</option>
                            <option value="Lab Manual">Lab Manual</option>
                            <option value="Assignment">Assignment Sheet</option>
                            <option value="Question Bank">Question Bank</option>
                            <option value="Presentation">Presentation / Slides</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="mat_desc">Short Description</label>
                    <textarea name="description" id="mat_desc" class="form-control" rows="2" placeholder="Optional syllabus topics covered..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="mat_pdf">PDF Document <span class="required" id="mat_pdf_req">*</span></label>
                    <input type="file" name="pdf_file" id="mat_pdf" class="form-control" accept="application/pdf,.pdf">
                    <div id="mat_current_pdf_preview" style="font-size: 12px; color: #0284c7; margin-top: 6px; display: none;"></div>
                    <small style="color: #64748b; font-size: 11.5px; display: block; margin-top: 4px;">PDF only. Maximum file size: 100MB.</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="mat_order">Display Order</label>
                        <input type="number" name="display_order" id="mat_order" class="form-control" value="1" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" id="mat_active" value="1" checked>
                        <span>Display on public website (Active)</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeMatModal()">Cancel</button>
                <button type="submit" class="btn-add-new" id="matSubmitBtn">Upload &amp; Save</button>
            </div>
        </form>
    </div>
</div>

<?php elseif ($sectionTab === 'resources'): ?>
<!-- ==================== TAB 2: LEARNING RESOURCES (DIRECT LINKS) ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div>
            <h2 class="card-title">Learning Resources (Direct Link Cards)</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: var(--admin-text-muted);">
                Add direct links for e-learning portals, drives, or video playlists. Clicking a resource card on the website redirects straight to its URL.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($livePageUrl) ?>#learning-resources" target="_blank" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-external-link-alt"></i> View on Site
            </a>
            <button type="button" class="btn-add-new" onclick="openResModal()">
                + Add Resource Link
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <?php if (empty($resources)): ?>
            <div style="text-align: center; padding: 48px 20px; color: var(--admin-text-muted);">
                <p>No learning resources added yet.</p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Order</th>
                        <th>Resource Title</th>
                        <th>Direct Link URL</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 120px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resources as $res): ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--admin-primary); text-align: center;">#<?= (int)$res['display_order'] ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="<?= htmlspecialchars($res['icon_class']) ?>" style="color: #0284c7;"></i>
                                    <div>
                                        <strong><?= htmlspecialchars($res['title']) ?></strong>
                                        <?php if (!empty($res['description'])): ?>
                                            <div style="font-size: 12px; color: #64748b; max-width: 380px;"><?= htmlspecialchars($res['description']) ?></div>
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
                                <a href="instruction-materials.php?tab=resources&action=toggle_resource&id=<?= (int)$res['id'] ?>">
                                    <?= !empty($res['is_active']) ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Hidden</span>' ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div class="table-actions" style="justify-content: flex-end;">
                                    <a href="javascript:void(0);" onclick='editResModal(<?= htmlspecialchars(json_encode($res), ENT_QUOTES, "UTF-8") ?>)' class="btn-table-action btn-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="instruction-materials.php?tab=resources&action=delete_resource&id=<?= (int)$res['id'] ?>" class="btn-table-action btn-delete" title="Delete" onclick="return confirm('Delete this learning resource link?');">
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

<!-- MODAL: ADD / EDIT RESOURCE LINK -->
<div class="modal-overlay" id="resModal">
    <div class="modal-dialog" style="max-width: 580px;">
        <div class="modal-header">
            <h3 class="modal-title" id="resModalTitle">Add Resource Direct Link</h3>
            <button type="button" class="btn-close-modal" onclick="closeResModal()">&times;</button>
        </div>
        <form action="instruction-materials.php?tab=resources" method="POST">
            <input type="hidden" name="form_type" value="resource">
            <input type="hidden" name="record_id" id="res_record_id" value="0">

            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="res_title">Resource Title <span class="required">*</span></label>
                    <input type="text" name="title" id="res_title" class="form-control" placeholder="e.g. NPTEL & SWAYAM Online Courses" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="res_url">Direct Link URL <span class="required">*</span></label>
                    <input type="url" name="url" id="res_url" class="form-control" placeholder="https://..." required>
                    <small style="color: #64748b; font-size: 11.5px;">Users clicking this resource card will be redirected directly to this URL.</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="res_label">Link Label</label>
                        <input type="text" name="link_label" id="res_label" class="form-control" placeholder="e.g. Visit Portal">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="res_icon">Card Icon</label>
                        <select name="icon_class" id="res_icon" class="form-control">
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
                    <label class="form-label" for="res_desc">Short Description</label>
                    <textarea name="description" id="res_desc" class="form-control" rows="3" placeholder="Brief overview of what students will find at this link..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="res_order">Display Order</label>
                        <input type="number" name="display_order" id="res_order" class="form-control" value="1" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" id="res_active" value="1" checked>
                        <span>Display on public website (Active)</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeResModal()">Cancel</button>
                <button type="submit" class="btn-add-new" id="resSubmitBtn">Save Resource Link</button>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
<!-- ==================== TAB 3: FEEDBACK DIRECT LINK SETTINGS ==================== -->
<div class="admin-card">
    <div class="card-top">
        <div>
            <h2 class="card-title">Feedback for Instruction Material (Direct Form Link)</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: var(--admin-text-muted);">
                Add the direct Google Form or feedback portal link for students. When enabled, clicking Feedback on the public page redirects directly to this URL.
            </p>
        </div>
        <a href="<?= htmlspecialchars($livePageUrl) ?>#instruction-feedback" target="_blank" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-external-link-alt"></i> View on Site
        </a>
    </div>

    <div style="padding: 22px 24px;">
        <form action="instruction-materials.php?tab=feedback" method="POST">
            <input type="hidden" name="form_type" value="feedback">

            <div class="form-group">
                <label class="form-label" for="fb_heading">Feedback Card Heading</label>
                <input type="text" name="heading" id="fb_heading" class="form-control" value="<?= htmlspecialchars($feedbackCfg['heading'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="fb_subtitle">Subtitle</label>
                <input type="text" name="subtitle" id="fb_subtitle" class="form-control" value="<?= htmlspecialchars($feedbackCfg['subtitle'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="fb_desc">Process Description</label>
                <textarea name="process_description" id="fb_desc" class="form-control" rows="3"><?= htmlspecialchars($feedbackCfg['process_description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="fb_url">Direct Feedback Form Link (URL)</label>
                    <input type="url" name="feedback_url" id="fb_url" class="form-control" placeholder="https://forms.gle/..." value="<?= htmlspecialchars($feedbackCfg['feedback_url'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="fb_btn">Button Label</label>
                    <input type="text" name="button_label" id="fb_btn" class="form-control" placeholder="e.g. Open Feedback Form" value="<?= htmlspecialchars($feedbackCfg['button_label'] ?? 'Open Feedback Form') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="fb_note">Closed / Inactive Window Notice</label>
                <input type="text" name="status_note" id="fb_note" class="form-control" value="<?= htmlspecialchars($feedbackCfg['status_note'] ?? '') ?>">
            </div>

            <div class="form-group" style="margin-top: 12px;">
                <label class="form-check">
                    <input type="checkbox" name="is_form_open" value="1" <?= !empty($feedbackCfg['is_form_open']) ? 'checked' : '' ?>>
                    <span>Feedback Window Active (Show clickable direct link on website)</span>
                </label>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-add-new">
                    <i class="fas fa-save"></i> Save Feedback Settings
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openMatModal() {
    document.getElementById('matModalTitle').textContent = 'Upload Instruction Material';
    document.getElementById('matSubmitBtn').textContent = 'Upload & Save';
    document.getElementById('mat_record_id').value = '0';
    document.getElementById('mat_current_pdf').value = '';
    document.getElementById('mat_current_size').value = '';
    document.getElementById('mat_title').value = '';
    document.getElementById('mat_subject').value = '';
    document.getElementById('mat_code').value = '';
    document.getElementById('mat_sem').value = 'All Semesters';
    document.getElementById('mat_type').value = 'Lecture Notes';
    document.getElementById('mat_desc').value = '';
    document.getElementById('mat_order').value = '1';
    document.getElementById('mat_pdf').value = '';
    document.getElementById('mat_pdf').required = true;
    document.getElementById('mat_pdf_req').style.display = 'inline';
    document.getElementById('mat_current_pdf_preview').style.display = 'none';
    document.getElementById('mat_active').checked = true;
    document.getElementById('matModal').classList.add('active');
}

function editMatModal(data) {
    document.getElementById('matModalTitle').textContent = 'Edit Instruction Material';
    document.getElementById('matSubmitBtn').textContent = 'Save Changes';
    document.getElementById('mat_record_id').value = data.id || '0';
    document.getElementById('mat_current_pdf').value = data.file_path || '';
    document.getElementById('mat_current_size').value = data.file_size || '';
    document.getElementById('mat_title').value = data.title || '';
    document.getElementById('mat_subject').value = data.subject_name || '';
    document.getElementById('mat_code').value = data.subject_code || '';
    document.getElementById('mat_sem').value = data.semester || 'All Semesters';
    document.getElementById('mat_type').value = data.material_type || 'Lecture Notes';
    document.getElementById('mat_desc').value = data.description || '';
    document.getElementById('mat_order').value = (data.display_order !== undefined) ? data.display_order : 0;
    document.getElementById('mat_pdf').value = '';
    document.getElementById('mat_pdf').required = !data.file_path;
    document.getElementById('mat_pdf_req').style.display = data.file_path ? 'none' : 'inline';

    var prev = document.getElementById('mat_current_pdf_preview');
    if (data.file_path) {
        prev.textContent = 'Current PDF: ' + data.file_path + (data.file_size ? ' (' + data.file_size + ')' : '') + '. Leave empty to keep it.';
        prev.style.display = 'block';
    } else {
        prev.style.display = 'none';
    }
    document.getElementById('mat_active').checked = (data.is_active == 1);
    document.getElementById('matModal').classList.add('active');
}

function closeMatModal() {
    document.getElementById('matModal').classList.remove('active');
}

function openResModal() {
    document.getElementById('resModalTitle').textContent = 'Add Resource Direct Link';
    document.getElementById('resSubmitBtn').textContent = 'Save Resource Link';
    document.getElementById('res_record_id').value = '0';
    document.getElementById('res_title').value = '';
    document.getElementById('res_url').value = '';
    document.getElementById('res_label').value = 'Open Resource';
    document.getElementById('res_icon').value = 'fas fa-laptop-code';
    document.getElementById('res_desc').value = '';
    document.getElementById('res_order').value = '1';
    document.getElementById('res_active').checked = true;
    document.getElementById('resModal').classList.add('active');
}

function editResModal(data) {
    document.getElementById('resModalTitle').textContent = 'Edit Resource Link';
    document.getElementById('resSubmitBtn').textContent = 'Save Changes';
    document.getElementById('res_record_id').value = data.id || '0';
    document.getElementById('res_title').value = data.title || '';
    document.getElementById('res_url').value = data.url || '';
    document.getElementById('res_label').value = data.link_label || 'Open Resource';
    document.getElementById('res_icon').value = data.icon_class || 'fas fa-external-link-alt';
    document.getElementById('res_desc').value = data.description || '';
    document.getElementById('res_order').value = (data.display_order !== undefined) ? data.display_order : 0;
    document.getElementById('res_active').checked = (data.is_active == 1);
    document.getElementById('resModal').classList.add('active');
}

function closeResModal() {
    document.getElementById('resModal').classList.remove('active');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
gecmEnsureStudentFormsTable($pdo);

if (empty($_SESSION['student_forms_csrf'])) {
    $_SESSION['student_forms_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['student_forms_csrf'];
$allowedForms = gecmGetDefaultStudentForms();

function verifyStudentFormsCsrf(): bool {
    $submitted = (string)($_POST['csrf_token'] ?? '');
    $expected = (string)($_SESSION['student_forms_csrf'] ?? '');
    return $submitted !== '' && $expected !== '' && hash_equals($expected, $submitted);
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyStudentFormsCsrf()) {
        setFlashMessage('danger', 'Invalid security token. Please refresh and try again.');
        header('Location: student-section-forms.php');
        exit;
    }

    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP Control Panel.');
        header('Location: student-section-forms.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    $formKey = trim((string)($_POST['form_key'] ?? ''));

    if (!isset($allowedForms[$formKey])) {
        setFlashMessage('danger', 'Invalid form selection.');
        header('Location: student-section-forms.php');
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads/student_forms/';

    if ($action === 'upload_pdf') {
        $file = $_FILES['pdf_file'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            setFlashMessage('danger', 'Please select a valid PDF file to upload.');
            header('Location: student-section-forms.php');
            exit;
        }

        $origName = basename((string)($file['name'] ?? 'document.pdf'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            setFlashMessage('danger', 'Only PDF (.pdf) files are allowed.');
            header('Location: student-section-forms.php');
            exit;
        }

        $maxBytes = 15 * 1024 * 1024;
        if ((int)($file['size'] ?? 0) > $maxBytes) {
            setFlashMessage('danger', 'PDF file exceeds the maximum limit of 15 MB.');
            header('Location: student-section-forms.php');
            exit;
        }

        // Verify real %PDF- magic header
        $fh = @fopen($file['tmp_name'], 'rb');
        $magic = $fh ? fread($fh, 5) : '';
        if ($fh) fclose($fh);
        if ($magic !== '%PDF-') {
            setFlashMessage('danger', 'Uploaded file does not have a valid PDF signature.');
            header('Location: student-section-forms.php');
            exit;
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $htaccessPath = $uploadDir . '.htaccess';
        if (!file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phar|cgi|pl|py|sh|exe)$\">\n    Require all denied\n</FilesMatch>\n");
        }

        // Look up previous file to replace cleanly
        $stmtPrev = $pdo->prepare("SELECT `file_path` FROM `student_section_forms` WHERE `form_key` = ?");
        $stmtPrev->execute([$formKey]);
        $prevRow = $stmtPrev->fetch(PDO::FETCH_ASSOC);

        $safeFilename = $formKey . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.pdf';
        $targetPath = $uploadDir . $safeFilename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            setFlashMessage('danger', 'Could not save uploaded PDF to server.');
            header('Location: student-section-forms.php');
            exit;
        }

        $bytes = (int)($file['size'] ?? 0);
        $sizeStr = ($bytes >= 1048576) ? number_format($bytes / 1048576, 2) . ' MB' : max(1, (int)round($bytes / 1024)) . ' KB';
        $relPath = 'uploads/student_forms/' . $safeFilename;

        $stmtUpd = $pdo->prepare("UPDATE `student_section_forms` SET `file_path` = ?, `file_size` = ?, `original_name` = ? WHERE `form_key` = ?");
        $stmtUpd->execute([$relPath, $sizeStr, $origName, $formKey]);

        if ($prevRow && !empty($prevRow['file_path'])) {
            $oldBase = basename((string)$prevRow['file_path']);
            if ($oldBase !== '' && $oldBase !== $safeFilename && is_file($uploadDir . $oldBase)) {
                @unlink($uploadDir . $oldBase);
            }
        }

        setFlashMessage('success', $allowedForms[$formKey]['form_title'] . ' PDF uploaded and linked to Student Section.');
        header('Location: student-section-forms.php');
        exit;
    }

    if ($action === 'remove_pdf') {
        $stmtPrev = $pdo->prepare("SELECT `file_path` FROM `student_section_forms` WHERE `form_key` = ?");
        $stmtPrev->execute([$formKey]);
        $prevRow = $stmtPrev->fetch(PDO::FETCH_ASSOC);

        $pdo->prepare("UPDATE `student_section_forms` SET `file_path` = NULL, `file_size` = NULL, `original_name` = NULL WHERE `form_key` = ?")
            ->execute([$formKey]);

        if ($prevRow && !empty($prevRow['file_path'])) {
            $oldBase = basename((string)$prevRow['file_path']);
            if ($oldBase !== '' && is_file($uploadDir . $oldBase)) {
                @unlink($uploadDir . $oldBase);
            }
        }

        setFlashMessage('info', $allowedForms[$formKey]['form_title'] . ' PDF removed.');
        header('Location: student-section-forms.php');
        exit;
    }
}

$formsMap = gecmGetStudentFormsMap($pdo);
$current_page = 'student-section-forms';
$page_title = 'Manage Student Section Forms';
require_once __DIR__ . '/includes/header.php';
?>

<?php renderFlashMessage(); ?>

<div class="admin-card">
    <div class="card-top">
        <div class="card-title-group">
            <i class="fas fa-file-pdf" style="color: #C2410C;"></i>
            <div>
                <h2 class="card-title">Student Section Downloadable Forms (PDF)</h2>
                <p style="margin: 2px 0 0; font-size: 13px; color: #64748b;">
                    Upload official PDF forms (GTU Enrollment Cancellation Form, No Due Certificate / NOC Form). Uploaded PDFs automatically show as download links on the Student Section page.
                </p>
            </div>
        </div>
        <div class="card-actions-row">
            <a href="../student-corner/student-section#admission-cancellation" target="_blank" class="btn btn-light btn-sm">
                <i class="fas fa-external-link-alt"></i> View Admission Cancellation Tab
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Form Name</th>
                    <th>Section</th>
                    <th>Current PDF Status</th>
                    <th style="min-width: 340px;">Upload / Replace PDF</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($formsMap as $key => $form):
                    $hasFile = !empty($form['file_path']) && is_file(__DIR__ . '/../' . ltrim((string)$form['file_path'], '/'));
                ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($form['form_title']) ?></strong>
                        </td>
                        <td>
                            <span class="badge badge-light"><?= htmlspecialchars($form['section_name']) ?></span>
                        </td>
                        <td>
                            <?php if ($hasFile): ?>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span class="badge badge-success">Uploaded</span>
                                    <a href="../<?= htmlspecialchars(ltrim((string)$form['file_path'], '/')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-file-pdf"></i> View (<?= htmlspecialchars($form['file_size'] ?: 'PDF') ?>)
                                    </a>
                                    <form method="POST" action="student-section-forms.php" style="display: inline;" onsubmit="return confirm('Remove this PDF form?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <input type="hidden" name="action" value="remove_pdf">
                                        <input type="hidden" name="form_key" value="<?= htmlspecialchars($key) ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Remove PDF">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php if (!empty($form['original_name'])): ?>
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;"><?= htmlspecialchars($form['original_name']) ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge badge-secondary">Not Uploaded</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="student-section-forms.php" enctype="multipart/form-data" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <input type="hidden" name="action" value="upload_pdf">
                                <input type="hidden" name="form_key" value="<?= htmlspecialchars($key) ?>">
                                <input type="file" name="pdf_file" accept=".pdf,application/pdf" required class="form-control" style="flex: 1; min-width: 190px; padding: 6px 8px; font-size: 12.5px;">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-upload"></i> <?= $hasFile ? 'Replace' : 'Upload' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

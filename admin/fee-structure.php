<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/fee_structure_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
gecmEnsureFeeStructureTable($pdo);

if (empty($_SESSION['fee_structure_csrf'])) {
    $_SESSION['fee_structure_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['fee_structure_csrf'];

// Sample Excel-compatible CSV Template Download
if (isset($_GET['download_sample']) && $_GET['download_sample'] === '1') {
    $sampleData = gecmGetDefaultFeeStructure();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="GECM_Fee_Structure_Template.csv"');
    header('X-Content-Type-Options: nosniff');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Government Engineering College, Modasa']);
    fputcsv($out, [$sampleData['term_title'], '', '', '', '', '', 'Date:', $sampleData['term_date']]);
    fputcsv($out, $sampleData['headers']);
    foreach ($sampleData['rows'] as $r) {
        fputcsv($out, $r['cells']);
    }
    fclose($out);
    exit;
}

function verifyFeeCsrf(): bool {
    $submitted = (string)($_POST['csrf_token'] ?? '');
    $expected = (string)($_SESSION['fee_structure_csrf'] ?? '');
    return $submitted !== '' && $expected !== '' && hash_equals($expected, $submitted);
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyFeeCsrf()) {
        setFlashMessage('danger', 'Invalid security token. Please refresh the page and try again.');
        header('Location: fee-structure.php');
        exit;
    }

    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP Control Panel.');
        header('Location: fee-structure.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'upload_excel') {
        $file = $_FILES['fee_excel'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            setFlashMessage('danger', 'Please select a valid Excel (.xlsx) or CSV (.csv) file to upload.');
            header('Location: fee-structure.php');
            exit;
        }

        $origName = basename((string)($file['name'] ?? 'fee_structure.xlsx'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'csv'], true)) {
            setFlashMessage('danger', 'Only .xlsx and .csv files are supported. If you have an old .xls file, please Save As .xlsx in Excel first.');
            header('Location: fee-structure.php');
            exit;
        }

        if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) {
            setFlashMessage('danger', 'Uploaded spreadsheet exceeds the 5 MB limit.');
            header('Location: fee-structure.php');
            exit;
        }

        $overrides = [
            'term_title' => trim((string)($_POST['term_title'] ?? '')),
            'term_date' => trim((string)($_POST['term_date'] ?? '')),
            'norms_note' => trim((string)($_POST['norms_note'] ?? ''))
        ];

        $parsed = gecmExtractFeeStructureFromFile($file['tmp_name'], $ext, $overrides);
        if (empty($parsed['success'])) {
            setFlashMessage('danger', $parsed['error'] ?? 'Could not parse the uploaded spreadsheet.');
            header('Location: fee-structure.php');
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads/fee_structure/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $htaccessPath = $uploadDir . '.htaccess';
        if (!file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phar|cgi|pl|py|sh|exe)$\">\n    Require all denied\n</FilesMatch>\n");
        }

        // Clean up previous uploaded spreadsheets since only the current term is stored
        $oldFiles = $pdo->query("SELECT `source_path` FROM `fee_structures` WHERE `source_path` IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);

        $safeFilename = 'fee_structure_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetFile = $uploadDir . $safeFilename;
        $savedPath = null;
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $savedPath = 'uploads/fee_structure/' . $safeFilename;
        }

        try {
            $pdo->beginTransaction();
            $pdo->exec("DELETE FROM `fee_structures`");
            $stmt = $pdo->prepare("INSERT INTO `fee_structures` (`term_title`, `term_date`, `norms_note`, `headers_json`, `rows_json`, `source_filename`, `source_path`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([
                $parsed['term_title'],
                $parsed['term_date'],
                $parsed['norms_note'],
                json_encode($parsed['headers'], JSON_UNESCAPED_UNICODE),
                json_encode($parsed['rows'], JSON_UNESCAPED_UNICODE),
                $origName,
                $savedPath
            ]);
            $pdo->commit();

            foreach ($oldFiles as $oldRel) {
                $oldBase = basename((string)$oldRel);
                if ($oldBase !== '' && $oldBase !== $safeFilename) {
                    $diskPath = $uploadDir . $oldBase;
                    if (is_file($diskPath)) {
                        @unlink($diskPath);
                    }
                }
            }

            $colCount = count($parsed['headers']);
            $rowCount = count($parsed['rows']);
            setFlashMessage('success', "Fee structure updated cleanly ({$colCount} columns, {$rowCount} rows) for \"" . $parsed['term_title'] . "\".");
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Fee structure DB save error: ' . $e->getMessage());
            setFlashMessage('danger', 'Failed to update fee structure in database.');
        }

        header('Location: fee-structure.php');
        exit;
    }

    if ($action === 'update_meta') {
        $id = (int)($_POST['id'] ?? 0);
        $termTitle = trim((string)($_POST['term_title'] ?? ''));
        $termDate = trim((string)($_POST['term_date'] ?? ''));
        $normsNote = trim((string)($_POST['norms_note'] ?? ''));

        if ($id <= 0 || $termTitle === '') {
            setFlashMessage('danger', 'Valid ID and Term Title are required.');
            header('Location: fee-structure.php');
            exit;
        }

        $stmt = $pdo->prepare("UPDATE `fee_structures` SET `term_title` = ?, `term_date` = ?, `norms_note` = ? WHERE `id` = ?");
        $stmt->execute([$termTitle, $termDate, $normsNote, $id]);
        setFlashMessage('success', 'Fee structure details updated successfully.');
        header('Location: fee-structure.php');
        exit;
    }
}

$activeFee = gecmGetActiveFeeStructure($pdo);

$current_page = 'fee-structure';
$page_title = 'Manage Fee Structure';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.fee-admin-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 24px;
}
.fee-upload-drop {
    border: 1.5px dashed #cbd5e1;
    background: #f8fafc;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 18px;
}
.fee-preview-table th {
    background: #f8fafc !important;
    color: #0f172a !important;
    font-size: 12px !important;
    text-align: center;
    white-space: nowrap;
}
.fee-preview-table th:first-child,
.fee-preview-table td:first-child {
    text-align: left !important;
}
.fee-preview-table td {
    text-align: center;
    font-variant-numeric: tabular-nums;
}
.fee-preview-table tr.fee-row-subtotal td {
    background: #f8fafc;
    font-weight: 700;
    color: #0f172a;
}
.fee-preview-table tr.fee-row-grand td {
    background: #f0fdf4;
    font-weight: 800;
    color: #166534;
}
</style>

<?php renderFlashMessage(); ?>

<div class="fee-admin-grid">

    <!-- Card 1: Upload Excel / CSV (Replaces current Fee Structure directly) -->
    <div class="admin-card">
        <div class="card-top">
            <div class="card-title-group">
                <i class="fas fa-file-excel" style="color: #16a34a;"></i>
                <div>
                    <h2 class="card-title">Upload Term Fee Structure (Excel / CSV)</h2>
                    <p style="margin: 2px 0 0; font-size: 13px; color: #64748b;">
                        Upload the current term spreadsheet (.xlsx or .csv). It replaces the existing fee structure and immediately updates the Student Section page.
                    </p>
                </div>
            </div>
            <div class="card-actions-row">
                <a href="fee-structure.php?download_sample=1" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-download"></i> Sample Template (.csv)
                </a>
                <a href="../student-corner/student-section#fees-structure" target="_blank" class="btn btn-light btn-sm">
                    <i class="fas fa-external-link-alt"></i> View Public Page
                </a>
            </div>
        </div>

        <form method="POST" action="fee-structure.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="action" value="upload_excel">

            <div class="fee-upload-drop">
                <label class="form-label" for="feeExcelInput">Select Excel Spreadsheet (.xlsx) or CSV (.csv) <span class="required">*</span></label>
                <input type="file" id="feeExcelInput" name="fee_excel" accept=".xlsx,.csv" required class="form-control" style="background: #fff;">
                <small style="display: block; margin-top: 8px; color: #64748b; font-size: 12.5px; line-height: 1.5;">
                    Auto-detects the <strong>Type of Fee</strong> header row, all programme columns, <strong>Total Govt. / Non Govt.</strong> rows, and <strong>Grand Total</strong> row (max 5 MB). Legacy binary <code>.xls</code> files should be saved as <code>.xlsx</code> first.
                </small>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label class="form-label" for="uploadTermTitle">Term Title <small style="color: #64748b; font-weight: 400;">(optional, auto-detected if blank)</small></label>
                    <input type="text" id="uploadTermTitle" name="term_title" class="form-control" placeholder="e.g. Fee Structure of Even Term 2025-26">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label" for="uploadTermDate">Date <small style="color: #64748b; font-weight: 400;">(optional)</small></label>
                    <input type="text" id="uploadTermDate" name="term_date" class="form-control" placeholder="e.g. 18/08/2025">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="uploadNormsNote">Government Norms Note <small style="color: #64748b; font-weight: 400;">(optional)</small></label>
                <textarea id="uploadNormsNote" name="norms_note" class="form-control" rows="2"><?= htmlspecialchars($activeFee['norms_note'] ?? '') ?></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload &amp; Update Fee Structure
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Current Live Website Preview & Quick Metadata Edit -->
    <div class="admin-card">
        <div class="card-top">
            <div class="card-title-group">
                <i class="fas fa-table" style="color: #C2410C;"></i>
                <div>
                    <h2 class="card-title">Live Website Preview: <?= htmlspecialchars($activeFee['term_title']) ?></h2>
                    <p style="margin: 2px 0 0; font-size: 13px; color: #64748b;">
                        <?php if (!empty($activeFee['term_date'])): ?>
                            Date: <strong><?= htmlspecialchars($activeFee['term_date']) ?></strong> &bull;
                        <?php endif; ?>
                        <?= count($activeFee['headers']) ?> columns &bull; <?= count($activeFee['rows']) ?> rows
                        <?php if (!empty($activeFee['source_filename'])): ?>
                            &bull; File: <strong><?= htmlspecialchars($activeFee['source_filename']) ?></strong>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <span class="badge badge-success">Live on Website</span>
        </div>

        <?php if (!empty($activeFee['id'])): ?>
        <form method="POST" action="fee-structure.php" style="margin-bottom: 18px; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="action" value="update_meta">
            <input type="hidden" name="id" value="<?= (int)$activeFee['id'] ?>">
            <div class="form-row">
                <div class="form-group" style="flex: 2; margin-bottom: 8px;">
                    <label class="form-label" style="font-size: 12px;">Term Title</label>
                    <input type="text" name="term_title" class="form-control" value="<?= htmlspecialchars($activeFee['term_title']) ?>" required>
                </div>
                <div class="form-group" style="flex: 1; margin-bottom: 8px;">
                    <label class="form-label" style="font-size: 12px;">Date</label>
                    <input type="text" name="term_date" class="form-control" value="<?= htmlspecialchars($activeFee['term_date']) ?>">
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 10px;">
                <label class="form-label" style="font-size: 12px;">Government Norms Note</label>
                <textarea name="norms_note" class="form-control" rows="2"><?= htmlspecialchars($activeFee['norms_note']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-save"></i> Update Text Details
            </button>
        </form>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="admin-table fee-preview-table">
                <thead>
                    <tr>
                        <?php foreach ($activeFee['headers'] as $colHead): ?>
                            <th><?= htmlspecialchars((string)$colHead) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeFee['rows'] as $row):
                        $rowType = $row['type'] ?? 'normal';
                        $rowClass = ($rowType === 'grand_total') ? 'fee-row-grand' : (($rowType === 'subtotal') ? 'fee-row-subtotal' : '');
                        $cells = $row['cells'] ?? [];
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <?php foreach ($activeFee['headers'] as $cIdx => $_unused): ?>
                                <td><?= htmlspecialchars((string)($cells[$cIdx] ?? '')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

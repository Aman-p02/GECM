<?php
/**
 * GEC MODASA - Admin Management for Cells & Initiatives Activities
 * Supports SSIP, DIC, RUSA, Gymkhana, Finishing School, WDC, UBA, and Anchor Nodal
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload_helper.php';
require_once __DIR__ . '/../includes/cell_activities_helper.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';
checkAdminAuth();

$pdo = getDBConnection();
if ($pdo) {
    initCellActivitiesTable($pdo);
    gecmEnsureStudentFormsTable($pdo);
}

if (empty($_SESSION['ssip_pdf_csrf'])) {
    $_SESSION['ssip_pdf_csrf'] = bin2hex(random_bytes(32));
}
$ssipPdfCsrf = $_SESSION['ssip_pdf_csrf'];
$ssipAllowedSections = [
    'SSIP Cell (How to Apply)',
    'SSIP Cell (Approved Lists)',
    'SSIP Cell (Custom Approval Lists)'
];
$ssipCustomSectionName = 'SSIP Cell (Custom Approval Lists)';
$dicAllowedSections = [
    'DIC Cell (MoUs & Documents)',
    'DIC Cell (Custom MoUs)'
];
$dicCustomSectionName = 'DIC Cell (Custom MoUs)';
$ubaAllowedSections = [
    'UBA Cell (Official Documents)',
    'UBA Cell (Custom Documents)'
];
$ubaCustomSectionName = 'UBA Cell (Custom Documents)';
$cellDocAllowedSections = array_merge($ssipAllowedSections, $dicAllowedSections, $ubaAllowedSections);

function gecmUnlinkCellDocFile(?string $oldPath, string $keepFilename = ''): void {
    if (empty($oldPath) || preg_match('#^https?://#i', $oldPath)) {
        return;
    }
    $norm = ltrim(str_replace('\\', '/', $oldPath), '/');
    $base = basename($norm);
    if ($base === '' || $base === $keepFilename) {
        return;
    }
    $allowedDirs = [
        'uploads/student_forms/' => __DIR__ . '/../uploads/student_forms/',
        'uploads/cell_activities/uba/' => __DIR__ . '/../uploads/cell_activities/uba/',
    ];
    foreach ($allowedDirs as $prefix => $dirPath) {
        if (strpos($norm, $prefix) === 0 && is_file($dirPath . $base)) {
            @unlink($dirPath . $base);
            break;
        }
    }
}

function processSsipDocUploadOrUrl(string $formKey, string $uploadDir, ?string $prevFilePath, bool $allowEmpty = false): array {
    $file = $_FILES['doc_file'] ?? ($_FILES['pdf_file'] ?? null);
    $hasUploadedFile = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
    $docUrl = trim((string)($_POST['doc_url'] ?? ''));

    $deleteOldLocalFile = static function (?string $oldPath, string $keepFilename = ''): void {
        gecmUnlinkCellDocFile($oldPath, $keepFilename);
    };

    if ($hasUploadedFile) {
        $origName = basename((string)($file['name'] ?? 'document'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExts = ['pdf', 'xlsx', 'xls', 'csv', 'docx', 'doc', 'pptx', 'ppt'];
        if (!in_array($ext, $allowedExts, true)) {
            return ['ok' => false, 'error' => 'Allowed file types: PDF, Excel (.xlsx, .xls, .csv), Word (.docx, .doc), PowerPoint (.pptx, .ppt).'];
        }
        if ((int)($file['size'] ?? 0) > 15 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Uploaded file exceeds the maximum limit of 15 MB.'];
        }

        $fh = @fopen($file['tmp_name'], 'rb');
        $head = $fh ? fread($fh, 2048) : '';
        if ($fh) fclose($fh);

        $sigValid = false;
        if ($ext === 'pdf') {
            $sigValid = (substr($head, 0, 5) === '%PDF-');
        } elseif (in_array($ext, ['xlsx', 'docx', 'pptx'], true)) {
            $sigValid = (substr($head, 0, 4) === "PK\x03\x04" || substr($head, 0, 4) === "PK\x05\x06");
        } elseif (in_array($ext, ['xls', 'doc', 'ppt'], true)) {
            $sigValid = (substr($head, 0, 8) === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1") || ($ext === 'doc' && substr($head, 0, 5) === "{\\rtf");
        } elseif ($ext === 'csv') {
            $sigValid = ($head !== '' && strpos($head, "\0") === false && stripos($head, '<?php') === false);
        }

        if (!$sigValid) {
            return ['ok' => false, 'error' => 'Uploaded file content does not match the selected document format.'];
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $htaccessPath = $uploadDir . '.htaccess';
        if (!file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phar|cgi|pl|py|sh|exe)$\">\n    Require all denied\n</FilesMatch>\n");
        }

        $safeFilename = $formKey . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $safeFilename)) {
            return ['ok' => false, 'error' => 'Could not save uploaded file to server.'];
        }

        $bytes = (int)($file['size'] ?? 0);
        $sizeStr = ($bytes >= 1048576) ? number_format($bytes / 1048576, 2) . ' MB' : max(1, (int)round($bytes / 1024)) . ' KB';
        $deleteOldLocalFile($prevFilePath, $safeFilename);

        return [
            'ok' => true,
            'empty' => false,
            'file_path' => 'uploads/student_forms/' . $safeFilename,
            'file_size' => $sizeStr,
            'original_name' => $origName,
            'msg' => 'Document uploaded successfully!'
        ];
    }

    if ($docUrl !== '') {
        $scheme = strtolower((string)parse_url($docUrl, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true) || !filter_var($docUrl, FILTER_VALIDATE_URL) || strlen($docUrl) > 500) {
            return ['ok' => false, 'error' => 'Please enter a valid http/https Google Doc, Sheet, or Drive URL (max 500 chars).'];
        }
        $deleteOldLocalFile($prevFilePath);
        return [
            'ok' => true,
            'empty' => false,
            'file_path' => $docUrl,
            'file_size' => 'LINK',
            'original_name' => 'Google Doc / External Link',
            'msg' => 'SSIP document link saved successfully!'
        ];
    }

    if ($allowEmpty) {
        return ['ok' => true, 'empty' => true, 'file_path' => null, 'file_size' => null, 'original_name' => null, 'msg' => 'Approval list created.'];
    }

    return ['ok' => false, 'error' => 'Please upload an Excel/Word/PDF file OR paste a Google Doc/Drive link.'];
}

$categories = [
    'ssip' => [
        'name' => 'SSIP Activities',
        'badge' => 'SSIP 2.0',
        'cell' => 'Student Startup & Innovation Policy',
        'live_url' => '../activities/ssip-dic-activities.php?type=ssip'
    ],
    'dic' => [
        'name' => 'DIC Activities',
        'badge' => 'DIC Modasa',
        'cell' => 'Design Innovation Centre',
        'live_url' => '../activities/ssip-dic-activities.php?type=dic'
    ],
    'rusa' => [
        'name' => 'RUSA Activities',
        'badge' => 'RUSA',
        'cell' => 'Rashtriya Uchchatar Shiksha Abhiyan',
        'live_url' => '../activities/rusa-activities.php'
    ],
    'gymkhana' => [
        'name' => 'Gymkhana Activities',
        'badge' => 'Gymkhana',
        'cell' => 'Gymkhana Sports & Cultural Committee',
        'live_url' => '../activities/gymkhana-activities.php'
    ],
    'finishing_school' => [
        'name' => 'Finishing School Activities',
        'badge' => 'Finishing School',
        'cell' => 'KCG Finishing School Initiative',
        'live_url' => '../activities/finishing-school-activities.php'
    ],
    'wdc' => [
        'name' => 'WDC Activities',
        'badge' => 'WDC Cell',
        'cell' => 'Women Development Cell',
        'live_url' => '../activities/wdc-uba-activities.php?type=wdc'
    ],
    'uba' => [
        'name' => 'UBA Activities',
        'badge' => 'UBA 2.0',
        'cell' => 'Unnat Bharat Abhiyan',
        'live_url' => '../activities/wdc-uba-activities.php?type=uba'
    ],
    'anchor_nodal' => [
        'name' => 'Anchor Nodal Activities',
        'badge' => 'Anchor Nodal',
        'cell' => 'Anchor Nodal Institute Cell',
        'live_url' => '../activities/anchor-nodal-activities.php'
    ]
];

$selectedCategory = strtolower(trim($_GET['category'] ?? 'ssip'));
if ($selectedCategory === 'all' || !isset($categories[$selectedCategory])) {
    $selectedCategory = 'ssip';
}

$editItem = null;

// Handle Form Submissions (Add / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline. Please start MySQL in XAMPP Control Panel.');
        header('Location: cell-activities.php' . ($selectedCategory !== 'all' ? '?category=' . $selectedCategory : ''));
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $category = strtolower(trim($_POST['category'] ?? 'ssip'));
        $title = trim($_POST['title'] ?? '');
        $activity_date = !empty($_POST['activity_date']) ? $_POST['activity_date'] : null;
        $description = trim($_POST['description'] ?? '');
        $external_url = trim($_POST['external_url'] ?? '#');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (!isset($categories[$category])) {
            $category = 'ssip';
        }

        if (empty($title)) {
            setFlashMessage('danger', 'Activity Title cannot be empty.');
            header("Location: cell-activities.php?category={$category}");
            exit;
        }

        // Handle Primary Image Upload
        $photo_url = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload('image_file', 'cell_activities');
            if ($uploadResult['success']) {
                $photo_url = $uploadResult['path'];
            } else {
                setFlashMessage('danger', 'Image upload error: ' . $uploadResult['error']);
                header("Location: cell-activities.php?category={$category}");
                exit;
            }
        } elseif (!empty($_POST['image_url'])) {
            $photo_url = trim($_POST['image_url']);
        }

        // Handle Multiple Gallery Images
        $galleryList = handleMultipleImageUpload('gallery_files', 'cell_activities');
        if (!empty($_POST['gallery_urls'])) {
            $urlLines = preg_split('/[\r\n]+/', $_POST['gallery_urls']);
            foreach ($urlLines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $galleryList[] = $line;
                }
            }
        }
        $galleryList = array_values(array_unique(array_filter(array_map('trim', $galleryList))));
        if ($photo_url === '' && !empty($galleryList)) {
            $photo_url = $galleryList[0];
        }
        $gallery_images = !empty($galleryList) ? json_encode($galleryList) : null;

        try {
            $stmt = $pdo->prepare("
                INSERT INTO cell_activities 
                (category, title, activity_date, image_url, gallery_images, description, external_url, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$category, $title, $activity_date, $photo_url, $gallery_images, $description, $external_url, $display_order, $is_active]);
            gecmCacheInvalidate('cell_activities_');
            setFlashMessage('success', "Activity '{$title}' added successfully!");
        } catch (Exception $e) {
            setFlashMessage('danger', 'Database error: ' . $e->getMessage());
        }

        header("Location: cell-activities.php?category={$category}");
        exit;

    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $category = strtolower(trim($_POST['category'] ?? 'ssip'));
        $title = trim($_POST['title'] ?? '');
        $activity_date = !empty($_POST['activity_date']) ? $_POST['activity_date'] : null;
        $description = trim($_POST['description'] ?? '');
        $external_url = trim($_POST['external_url'] ?? '#');
        $display_order = (int)($_POST['display_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $existing_photo = trim($_POST['existing_photo'] ?? '');

        if (!isset($categories[$category])) {
            $category = 'ssip';
        }

        if ($id <= 0 || empty($title)) {
            setFlashMessage('danger', 'Invalid activity record or title.');
            header("Location: cell-activities.php?category={$category}");
            exit;
        }

        $oldStmt = $pdo->prepare("SELECT image_url, gallery_images FROM cell_activities WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldRow = $oldStmt->fetch(PDO::FETCH_ASSOC);
        $oldCover = trim((string)($oldRow['image_url'] ?? ''));
        $oldGallery = [];
        if (!empty($oldRow['gallery_images'])) {
            $decOld = is_array($oldRow['gallery_images']) ? $oldRow['gallery_images'] : json_decode($oldRow['gallery_images'], true);
            if (is_array($decOld)) $oldGallery = $decOld;
        }
        if ($existing_photo === '' && $oldCover !== '') {
            $existing_photo = $oldCover;
        }

        $removeCover = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';
        $submittedUrl = trim($_POST['image_url'] ?? '');
        $coverCleared = $removeCover || ($existing_photo !== '' && $submittedUrl === '');

        // Handle Gallery Images (Keep checked existing + add new uploads + new URLs)
        $keptGallery = $_POST['keep_gallery'] ?? [];
        if (!is_array($keptGallery)) $keptGallery = [];
        if ($coverCleared && $existing_photo !== '') {
            $keptGallery = array_values(array_filter($keptGallery, function ($g) use ($existing_photo) {
                return trim((string)$g) !== $existing_photo;
            }));
        }
        $newGalleryUploads = handleMultipleImageUpload('gallery_files', 'cell_activities');
        $allGallery = array_merge($keptGallery, $newGalleryUploads);

        if (!empty($_POST['gallery_urls'])) {
            $urlLines = preg_split('/[\r\n]+/', $_POST['gallery_urls']);
            foreach ($urlLines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $allGallery[] = $line;
                }
            }
        }
        $allGallery = array_values(array_unique(array_filter(array_map('trim', $allGallery))));
        $gallery_images = !empty($allGallery) ? json_encode($allGallery) : null;

        $photo_url = $existing_photo;
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleImageUpload('image_file', 'cell_activities', $existing_photo);
            if ($uploadResult['success']) {
                $photo_url = $uploadResult['path'];
            } else {
                setFlashMessage('danger', 'Image upload error: ' . $uploadResult['error']);
                header("Location: cell-activities.php?edit={$id}&category={$category}");
                exit;
            }
        } elseif ($coverCleared) {
            $photo_url = !empty($allGallery) ? $allGallery[0] : '';
        } elseif ($submittedUrl !== '') {
            $photo_url = $submittedUrl;
        } else {
            $photo_url = !empty($allGallery) ? $allGallery[0] : '';
        }

        try {
            $stmtCheck = $pdo->prepare("SELECT id FROM cell_activities WHERE id = ?");
            $stmtCheck->execute([$id]);
            $exists = $stmtCheck->fetchColumn();

            if ($exists) {
                $stmt = $pdo->prepare("
                    UPDATE cell_activities 
                    SET category = ?, title = ?, activity_date = ?, image_url = ?, gallery_images = ?, description = ?, external_url = ?, display_order = ?, is_active = ?
                    WHERE id = ?
                ");
                $stmt->execute([$category, $title, $activity_date, $photo_url, $gallery_images, $description, $external_url, $display_order, $is_active, $id]);

                // Delete locally uploaded files that were removed from this activity and are unused elsewhere
                $oldFiles = array_values(array_unique(array_filter(array_merge([$oldCover], $oldGallery))));
                $newFiles = array_values(array_unique(array_filter(array_merge([$photo_url], $allGallery))));
                $removedFiles = array_diff($oldFiles, $newFiles);
                foreach ($removedFiles as $rf) {
                    if (strpos($rf, 'uploads/') === 0) {
                        $refStmt = $pdo->prepare("SELECT COUNT(*) FROM cell_activities WHERE id != ? AND (image_url = ? OR gallery_images LIKE ?)");
                        $refStmt->execute([$id, $rf, '%' . $rf . '%']);
                        if ((int)$refStmt->fetchColumn() === 0) {
                            gecmSafeDeleteUpload($rf);
                        }
                    }
                }
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO cell_activities 
                    (category, title, activity_date, image_url, gallery_images, description, external_url, display_order, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$category, $title, $activity_date, $photo_url, $gallery_images, $description, $external_url, $display_order, $is_active]);
            }
            gecmCacheInvalidate('cell_activities_');
            setFlashMessage('success', "Activity updated successfully!");
        } catch (Exception $e) {
            setFlashMessage('danger', 'Database error: ' . $e->getMessage());
        }

        header("Location: cell-activities.php?category={$category}");
        exit;
    } elseif (in_array($action, ['upload_ssip_pdf', 'remove_ssip_pdf', 'add_ssip_approval_list', 'delete_ssip_approval_list'], true)) {
        $rawReturnCat = strtolower(trim((string)($_POST['return_category'] ?? 'ssip')));
        $returnCat = in_array($rawReturnCat, ['ssip', 'dic', 'uba'], true) ? $rawReturnCat : 'ssip';
        $redirectBackUrl = 'cell-activities.php?category=' . $returnCat;

        $submittedCsrf = (string)($_POST['csrf_token'] ?? '');
        if ($submittedCsrf === '' || !hash_equals($ssipPdfCsrf, $submittedCsrf)) {
            setFlashMessage('danger', 'Invalid security token. Please refresh and try again.');
            header('Location: ' . $redirectBackUrl);
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads/student_forms/';

        if ($action === 'add_ssip_approval_list') {
            $listTitle = trim((string)($_POST['list_title'] ?? ''));
            if ($listTitle === '' || strlen($listTitle) > 255) {
                setFlashMessage('danger', 'Please enter a valid Document / List Title (max 255 chars).');
                header('Location: ' . $redirectBackUrl);
                exit;
            }

            $defaultSection = ($returnCat === 'dic')
                ? $dicCustomSectionName
                : (($returnCat === 'uba') ? $ubaCustomSectionName : $ssipCustomSectionName);
            $targetSection = trim((string)($_POST['target_section'] ?? $defaultSection));
            if (!in_array($targetSection, $cellDocAllowedSections, true)) {
                $targetSection = $defaultSection;
            }

            $keyPrefix = ($returnCat === 'dic') ? 'dic_mou_' : (($returnCat === 'uba') ? 'uba_doc_' : 'ssip_approval_');
            $newKey = $keyPrefix . bin2hex(random_bytes(5));
            $res = processSsipDocUploadOrUrl($newKey, $uploadDir, null, true);
            if (!$res['ok']) {
                setFlashMessage('danger', $res['error']);
                header('Location: ' . $redirectBackUrl);
                exit;
            }

            $ins = $pdo->prepare("INSERT INTO `student_section_forms` (`form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`) VALUES (?, ?, ?, ?, ?, ?)");
            $ins->execute([$newKey, $listTitle, $targetSection, $res['file_path'], $res['file_size'], $res['original_name']]);

            setFlashMessage('success', "Document '{$listTitle}' added successfully!");
            header('Location: ' . $redirectBackUrl);
            exit;
        }

        $formKey = trim((string)($_POST['form_key'] ?? ''));
        if ($formKey === '' || !preg_match('/^[a-z0-9_]{3,80}$/', $formKey)) {
            setFlashMessage('danger', 'Invalid document selection.');
            header('Location: ' . $redirectBackUrl);
            exit;
        }

        $stmtPrev = $pdo->prepare("SELECT `file_path`, `section_name` FROM `student_section_forms` WHERE `form_key` = ?");
        $stmtPrev->execute([$formKey]);
        $prevRow = $stmtPrev->fetch(PDO::FETCH_ASSOC);

        if (!$prevRow || !in_array($prevRow['section_name'], $cellDocAllowedSections, true)) {
            setFlashMessage('danger', 'Document record not found.');
            header('Location: ' . $redirectBackUrl);
            exit;
        }

        if ($action === 'upload_ssip_pdf') {
            $res = processSsipDocUploadOrUrl($formKey, $uploadDir, $prevRow['file_path'] ?? null, false);
            if (!$res['ok']) {
                setFlashMessage('danger', $res['error']);
                header('Location: ' . $redirectBackUrl);
                exit;
            }

            $pdo->prepare("UPDATE `student_section_forms` SET `file_path` = ?, `file_size` = ?, `original_name` = ? WHERE `form_key` = ?")
                ->execute([$res['file_path'], $res['file_size'], $res['original_name'], $formKey]);

            setFlashMessage('success', $res['msg']);
            header('Location: ' . $redirectBackUrl);
            exit;
        }

        if ($action === 'remove_ssip_pdf' || $action === 'delete_ssip_approval_list') {
            gecmUnlinkCellDocFile($prevRow['file_path'] ?? null);

            if ($action === 'delete_ssip_approval_list') {
                $pdo->prepare("DELETE FROM `student_section_forms` WHERE `form_key` = ?")
                    ->execute([$formKey]);
                setFlashMessage('info', 'Document permanently deleted.');
            } else {
                $pdo->prepare("UPDATE `student_section_forms` SET `file_path` = NULL, `file_size` = NULL, `original_name` = NULL WHERE `form_key` = ?")
                    ->execute([$formKey]);
                setFlashMessage('info', 'Attached file / link cleared.');
            }
            header('Location: ' . $redirectBackUrl);
            exit;
        }
    }
}

// Handle Delete Request
if (isset($_GET['delete'])) {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline.');
        header('Location: cell-activities.php');
        exit;
    }
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        try {
            $imgStmt = $pdo->prepare("SELECT image_url, category FROM cell_activities WHERE id = ?");
            $imgStmt->execute([$id]);
            $row = $imgStmt->fetch();

            if ($row) {
                $delStmt = $pdo->prepare("DELETE FROM cell_activities WHERE id = ?");
                $delStmt->execute([$id]);

                if (!empty($row['image_url']) && strpos($row['image_url'], 'uploads/') === 0) {
                    $physicalFile = __DIR__ . '/../../' . $row['image_url'];
                    if (file_exists($physicalFile)) {
                        @unlink($physicalFile);
                    }
                }
                gecmCacheInvalidate('cell_activities_');
                setFlashMessage('success', 'Activity permanently deleted.');
            }
        } catch (Exception $e) {
            setFlashMessage('danger', 'Delete failed: ' . $e->getMessage());
        }
    }
    header('Location: cell-activities.php' . ($selectedCategory !== 'all' ? '?category=' . $selectedCategory : ''));
    exit;
}

// Handle Status Toggle Request
if (isset($_GET['toggle'])) {
    if (!$pdo) {
        setFlashMessage('danger', 'Database offline.');
        header('Location: cell-activities.php');
        exit;
    }
    $id = (int)$_GET['toggle'];
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE cell_activities SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
            $stmt->execute([$id]);
            gecmCacheInvalidate('cell_activities_');
            setFlashMessage('info', 'Status updated successfully.');
        } catch (Exception $e) {
            setFlashMessage('danger', 'Status update failed: ' . $e->getMessage());
        }
    }
    header('Location: cell-activities.php' . ($selectedCategory !== 'all' ? '?category=' . $selectedCategory : ''));
    exit;
}

// Load Edit Item if requested
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    if ($id > 0) {
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM cell_activities WHERE id = ?");
            $stmt->execute([$id]);
            $editItem = $stmt->fetch();
            if ($editItem) {
                $selectedCategory = $editItem['category'];
            }
        }
        // Fallback search if not yet in DB
        if (!$editItem) {
            $allFallbacks = getCellActivitiesFallbackData();
            foreach ($allFallbacks as $catRows) {
                foreach ($catRows as $r) {
                    if (($r['id'] ?? 0) == $id) {
                        $editItem = $r;
                        $selectedCategory = $r['category'] ?? $selectedCategory;
                        break 2;
                    }
                }
            }
        }
    }
}

// Fetch activities for display table
$activitiesList = [];
if ($pdo) {
    try {
        if ($selectedCategory === 'all') {
            $stmt = $pdo->query("SELECT * FROM cell_activities ORDER BY activity_date DESC, id DESC");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM cell_activities WHERE category = ? ORDER BY activity_date DESC, id DESC");
            $stmt->execute([$selectedCategory]);
        }
        $activitiesList = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Cell activities admin fetch error: " . $e->getMessage());
    }
}

// If DB returns empty, merge fallback data so admin sees pre-seeded records
if (empty($activitiesList)) {
    $allFallbacks = getCellActivitiesFallbackData();
    if ($selectedCategory === 'all') {
        foreach ($allFallbacks as $catRows) {
            $activitiesList = array_merge($activitiesList, $catRows);
        }
    } else {
        $activitiesList = $allFallbacks[$selectedCategory] ?? [];
    }
}

$current_page = 'cell-activities';
$page_title = 'Cells & Initiatives Activities';
require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <div class="card-top" style="flex-wrap: wrap; gap: 14px;">
        <div class="card-title-group">
            <h2 class="card-title">Manage Cells &amp; Initiatives Activities</h2>
            <p style="font-size: 0.85rem; color: #64748b; margin: 4px 0 0;">
                Publish and manage official events, workshops, and student initiatives for SSIP, DIC, RUSA, Gymkhana, Finishing School, WDC, UBA, and Anchor Nodal.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; margin-left: auto;">
            <?php if ($selectedCategory !== 'all' && isset($categories[$selectedCategory])): ?>
                <a href="<?= htmlspecialchars($categories[$selectedCategory]['live_url']) ?>" target="_blank" class="btn btn-secondary" style="font-size: 0.86rem; padding: 7px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-external-link-alt"></i> View Live Page
                </a>
            <?php endif; ?>
            <button type="button" class="btn-add-new" onclick="openModal('addActivityModal')">
                + Add New Activity
            </button>
        </div>
    </div>

    <!-- Category Selector Pill Tabs -->
    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin: 18px 0; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <?php foreach ($categories as $catKey => $catMeta): ?>
            <a href="cell-activities.php?category=<?= $catKey ?>" 
               class="btn btn-sm <?= ($selectedCategory === $catKey) ? 'btn-primary' : 'btn-light' ?>" 
               style="border-radius: 9999px; padding: 6px 14px; font-size: 0.82rem; font-weight: 600; text-decoration: none;">
                <?= htmlspecialchars($catMeta['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Actions & Filter Row -->
    <div class="card-actions-row">
        <div class="card-filters" style="margin-left: auto;">
            <div class="search-input-group">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Search activities..." data-table-search="activitiesTable">
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-responsive">
        <table class="admin-table" id="activitiesTable">
            <thead>
                <tr>
                    <th style="width: 120px;">Date</th>
                    <th style="width: 130px;">Initiative</th>
                    <th style="width: 80px;">Cover</th>
                    <th>Activity Title &amp; Description</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 120px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($activitiesList)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px; color: #94a3b8;">
                            No activities found for this initiative. Click <strong>+ Add New Activity</strong> to publish the first record.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($activitiesList as $row):
                        $cat = strtolower(trim($row['category'] ?? 'ssip'));
                        $catBadge = $categories[$cat]['badge'] ?? strtoupper($cat);
                        $isActive = !isset($row['is_active']) || $row['is_active'] == 1;
                        $photoSrc = !empty($row['image_url']) 
                            ? ((strpos($row['image_url'], 'http') === 0) ? htmlspecialchars($row['image_url']) : htmlspecialchars('../' . ltrim($row['image_url'], '/'))) 
                            : '';
                    ?>
                        <tr data-status="<?= $isActive ? 'active' : 'inactive' ?>">
                            <td style="font-weight: 600; color: #C2410C; font-size: 13px; white-space: nowrap;">
                                <i class="far fa-calendar-alt" style="margin-right: 4px;"></i>
                                <?= !empty($row['activity_date']) ? date('d M Y', strtotime($row['activity_date'])) : 'Official' ?>
                            </td>
                            <td>
                                <span class="badge" style="background: #e2e8f0; color: #0f172a; font-weight: 700; font-size: 0.74rem; padding: 4px 8px; border-radius: 4px;">
                                    <?= htmlspecialchars($catBadge) ?>
                                </span>
                            </td>
                            <td>
                                <div style="position: relative; display: inline-block;">
                                    <?php if ($photoSrc !== ''): ?>
                                        <img src="<?= $photoSrc ?>" alt="Cover" style="width: 60px; height: 42px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" onerror="this.style.display='none'">
                                    <?php else: ?>
                                        <div style="width: 60px; height: 42px; background: #f8fafc url('../logos/logo.png') center/22px no-repeat; border-radius: 4px; border: 1px solid #e2e8f0; opacity: 0.55;" title="No image"></div>
                                    <?php endif; ?>
                                    <?php 
                                        $gal = !empty($row['gallery_images']) ? (is_array($row['gallery_images']) ? $row['gallery_images'] : json_decode($row['gallery_images'], true)) : [];
                                        $extraCount = is_array($gal) ? count($gal) : 0;
                                        if ($extraCount > 0): 
                                    ?>
                                        <span style="position: absolute; bottom: 2px; right: 2px; background: rgba(15,23,42,0.85); color: #fff; font-size: 10px; font-weight: 700; padding: 1px 4px; border-radius: 3px;" title="<?= $extraCount ?> gallery photos">
                                            +<?= $extraCount ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                                    <?= htmlspecialchars($row['title']) ?>
                                </div>
                                <div style="color: #64748b; font-size: 13px; line-height: 1.4; max-width: 480px;">
                                    <?= htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 140, '...')) ?>
                                </div>
                            </td>
                            <td>
                                <a href="cell-activities.php?toggle=<?= $row['id'] ?>&category=<?= $selectedCategory ?>" class="badge <?= $isActive ? 'badge-success' : 'badge-danger' ?>" style="text-decoration: none;" title="Click to toggle status">
                                    <?= $isActive ? 'Active' : 'Inactive' ?>
                                </a>
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="cell-activities.php?edit=<?= $row['id'] ?>&category=<?= $selectedCategory ?>" class="btn-action btn-edit" title="Edit Activity">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="cell-activities.php?delete=<?= $row['id'] ?>&category=<?= $selectedCategory ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to permanently delete this activity?');" title="Delete Activity">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (in_array($selectedCategory, ['ssip', 'dic', 'uba'], true)):
    $isDicAdmin = ($selectedCategory === 'dic');
    $isUbaAdmin = ($selectedCategory === 'uba');
    $allCellDocRows = $isDicAdmin
        ? gecmGetDicDocuments($pdo)
        : ($isUbaAdmin ? gecmGetUbaDocuments($pdo) : gecmGetSsipDocuments($pdo));
    $docCardTitle = $isDicAdmin
        ? 'DIC Cell Official MoUs &amp; Documents (About DIC Tab)'
        : ($isUbaAdmin
            ? 'UBA Official Documents (About UBA Tab)'
            : 'SSIP Cell Official Documents &amp; Approval Lists (About SSIP Tab)');
    $docCardDesc = $isDicAdmin
        ? 'Manage MoUs and official documents displayed inside About DIC. Paste a Google Doc / Sheet / Drive link OR upload a PDF, Word, or Excel file.'
        : ($isUbaAdmin
            ? 'Manage official Unnat Bharat Abhiyan PDFs or links displayed inside About UBA. Replace, clear, delete, or add new documents anytime.'
            : 'Paste a Google Doc / Sheet / Drive link OR upload an Excel (.xlsx, .xls, .csv), Word (.doc, .docx), or PDF file. You can also add new future Approval Lists below.');
    $docViewHref = $isDicAdmin
        ? '../activities/ssip-dic-activities.php?type=dic_about'
        : ($isUbaAdmin ? '../activities/wdc-uba-activities.php?type=uba_about' : '../activities/ssip-dic-activities.php?type=ssip_about');
    $docViewLabel = $isDicAdmin ? 'View About DIC' : ($isUbaAdmin ? 'View About UBA' : 'View About SSIP');
    $addHeading = $isDicAdmin
        ? 'Add New MoU / Document (Future DIC Collaborations)'
        : ($isUbaAdmin ? 'Add New UBA Document' : 'Add New Approval List (Future PoC / SSIP Releases)');
    $addTitleLabel = $isDicAdmin ? 'MoU / Document Title' : ($isUbaAdmin ? 'Document Title' : 'Approval List Title');
    $addTitlePlaceholder = $isDicAdmin
        ? 'e.g. MoU with Industry Partner 2026'
        : ($isUbaAdmin ? 'e.g. UBA Annual Progress Report' : 'e.g. List of approved PoCs (SSIP 3.0)');
    $addBtnLabel = $isDicAdmin ? '+ Add MoU / Document' : ($isUbaAdmin ? '+ Add UBA Document' : '+ Add Approval List');
    $customSectionMatch = $isDicAdmin ? $dicCustomSectionName : ($isUbaAdmin ? $ubaCustomSectionName : $ssipCustomSectionName);
    $customBadgeText = $isDicAdmin ? 'Added MoU' : ($isUbaAdmin ? 'Added UBA Document' : 'Added Approval List');
?>
<div class="admin-card" style="margin-top: 24px;">
    <div class="card-top" style="flex-wrap: wrap; gap: 14px;">
        <div class="card-title-group">
            <h2 class="card-title"><?= $docCardTitle ?></h2>
            <p style="font-size: 0.85rem; color: #64748b; margin: 4px 0 0;">
                <?= htmlspecialchars($docCardDesc) ?>
            </p>
        </div>
        <div style="margin-left: auto;">
            <a href="<?= htmlspecialchars($docViewHref) ?>" target="_blank" class="btn btn-secondary" style="font-size: 0.86rem; padding: 7px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-external-link-alt"></i> <?= htmlspecialchars($docViewLabel) ?>
            </a>
        </div>
    </div>

    <!-- Add Future Document / Approval List Form -->
    <form method="POST" action="cell-activities.php?category=<?= htmlspecialchars($selectedCategory) ?>" enctype="multipart/form-data" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 18px; margin: 16px 0 20px;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($ssipPdfCsrf) ?>">
        <input type="hidden" name="action" value="add_ssip_approval_list">
        <input type="hidden" name="return_category" value="<?= htmlspecialchars($selectedCategory) ?>">
        <div style="font-weight: 700; color: #0f172a; font-size: 0.92rem; margin-bottom: 10px;">
            <i class="fas fa-plus-circle" style="color: #C2410C; margin-right: 6px;"></i> <?= htmlspecialchars($addHeading) ?>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; align-items: end;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;"><?= htmlspecialchars($addTitleLabel) ?> <span style="color: #dc2626;">*</span></label>
                <input type="text" name="list_title" required maxlength="255" placeholder="<?= htmlspecialchars($addTitlePlaceholder) ?>" class="form-control" style="padding: 7px 10px; font-size: 13px;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">Google Doc / Sheet / Drive URL (Optional)</label>
                <input type="url" name="doc_url" placeholder="https://docs.google.com/..." class="form-control" style="padding: 7px 10px; font-size: 13px;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">OR Upload Excel / Word / PDF (Optional)</label>
                <input type="file" name="doc_file" accept=".pdf,.xls,.xlsx,.csv,.doc,.docx,.ppt,.pptx" class="form-control" style="padding: 6px 8px; font-size: 12.5px;">
            </div>
            <div>
                <button type="submit" class="btn-add-new" style="width: 100%; padding: 8px 14px; font-size: 13px;">
                    <?= htmlspecialchars($addBtnLabel) ?>
                </button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Document Title</th>
                    <th>Section</th>
                    <th>Current Status</th>
                    <th style="min-width: 340px;">Google Doc / Drive Link OR Upload Excel / Doc / PDF</th>
                    <th style="width: 110px; text-align: center;">Delete Row</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allCellDocRows)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 28px; color: #94a3b8;">
                            No documents added yet. Use the form above to add a new item.
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($allCellDocRows as $sKey => $sForm):
                    $isCustom = ($sForm['section_name'] === $customSectionMatch);
                    $rawPath = trim((string)($sForm['file_path'] ?? ''));
                    $isExternalUrl = $rawPath !== '' && preg_match('#^https?://#i', $rawPath) && filter_var($rawPath, FILTER_VALIDATE_URL);
                    $hasLocalFile = !$isExternalUrl && $rawPath !== '' && is_file(__DIR__ . '/../' . ltrim($rawPath, '/'));
                    $hasDoc = $isExternalUrl || $hasLocalFile;
                    $viewHref = $isExternalUrl ? $rawPath : ('../' . ltrim($rawPath, '/'));
                ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($sForm['form_title']) ?></strong>
                        </td>
                        <td><span class="badge <?= $isCustom ? 'badge-primary' : 'badge-secondary' ?>"><?= $isCustom ? $customBadgeText : htmlspecialchars($sForm['section_name']) ?></span></td>
                        <td>
                            <?php if ($hasDoc): ?>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span class="badge badge-success"><?= $isExternalUrl ? 'Link Saved' : 'File Uploaded' ?></span>
                                    <a href="<?= htmlspecialchars($viewHref) ?>" target="_blank" rel="noopener noreferrer" class="btn-table-action" title="Open Document">
                                        <i class="fas <?= $isExternalUrl ? 'fa-external-link-alt' : 'fa-file-alt' ?>"></i>
                                    </a>
                                    <form method="POST" action="cell-activities.php?category=<?= htmlspecialchars($selectedCategory) ?>" style="display: inline;" onsubmit="return confirm('Clear only the uploaded file/link (keeps this row)?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($ssipPdfCsrf) ?>">
                                        <input type="hidden" name="action" value="remove_ssip_pdf">
                                        <input type="hidden" name="return_category" value="<?= htmlspecialchars($selectedCategory) ?>">
                                        <input type="hidden" name="form_key" value="<?= htmlspecialchars($sKey) ?>">
                                        <button type="submit" class="btn-table-action btn-delete" title="Clear Attached File / Link">
                                            <i class="fas fa-unlink"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php if ($isExternalUrl): ?>
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($rawPath) ?>"><?= htmlspecialchars($rawPath) ?></div>
                                <?php elseif (!empty($sForm['original_name'])): ?>
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;"><?= htmlspecialchars($sForm['original_name']) ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge badge-secondary">Not Added</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="cell-activities.php?category=<?= htmlspecialchars($selectedCategory) ?>" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 6px;">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($ssipPdfCsrf) ?>">
                                <input type="hidden" name="action" value="upload_ssip_pdf">
                                <input type="hidden" name="return_category" value="<?= htmlspecialchars($selectedCategory) ?>">
                                <input type="hidden" name="form_key" value="<?= htmlspecialchars($sKey) ?>">
                                <input type="url" name="doc_url" value="<?= $isExternalUrl ? htmlspecialchars($rawPath) : '' ?>" placeholder="Paste Google Doc / Sheet / Drive URL (https://...)" class="form-control" style="padding: 6px 10px; font-size: 12.5px;">
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <input type="file" name="doc_file" accept=".pdf,.xls,.xlsx,.csv,.doc,.docx,.ppt,.pptx" class="form-control" style="flex: 1; min-width: 190px; padding: 5px 8px; font-size: 12px;">
                                    <button type="submit" class="btn-primary" style="padding: 7px 14px; font-size: 13px; white-space: nowrap;">
                                        <i class="fas fa-save"></i> <?= $hasDoc ? 'Update' : 'Save' ?>
                                    </button>
                                </div>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form method="POST" action="cell-activities.php?category=<?= htmlspecialchars($selectedCategory) ?>" onsubmit="return confirm('Permanently delete this entire item from Admin & Website?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($ssipPdfCsrf) ?>">
                                <input type="hidden" name="action" value="delete_ssip_approval_list">
                                <input type="hidden" name="return_category" value="<?= htmlspecialchars($selectedCategory) ?>">
                                <input type="hidden" name="form_key" value="<?= htmlspecialchars($sKey) ?>">
                                <button type="submit" class="btn-action btn-delete" title="Permanently Delete Row">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- ==========================================================================
     MODAL WINDOW STYLES (CRITICAL OVERLAY & DIALOG FIX)
     ========================================================================== -->
<style>
.modal-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(15, 23, 42, 0.75) !important;
    backdrop-filter: blur(4px) !important;
    -webkit-backdrop-filter: blur(4px) !important;
    display: none;
    align-items: center !important;
    justify-content: center !important;
    z-index: 999999 !important;
    padding: 20px !important;
    box-sizing: border-box !important;
}
.modal-overlay.active,
.modal-overlay.show,
.modal-overlay.is-open {
    display: flex !important;
}
.modal-dialog {
    background: #ffffff !important;
    border-radius: 12px !important;
    width: 100% !important;
    max-width: 650px !important;
    max-height: 90vh !important;
    display: flex !important;
    flex-direction: column !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
    overflow: hidden !important;
    animation: modalPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
}
@keyframes modalPopIn {
    from { opacity: 0; transform: scale(0.96) translateY(-10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-header {
    padding: 16px 24px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    background: #f8fafc !important;
}
.modal-title {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin: 0 !important;
}
.modal-close {
    background: none !important;
    border: none !important;
    font-size: 26px !important;
    line-height: 1 !important;
    color: #64748b !important;
    cursor: pointer !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 32px !important;
    height: 32px !important;
    border-radius: 6px !important;
    transition: all 0.15s ease !important;
}
.modal-close:hover {
    background: #e2e8f0 !important;
    color: #0f172a !important;
}
.modal-body {
    padding: 20px 24px !important;
    overflow-y: auto !important;
    max-height: calc(90vh - 140px) !important;
}
.modal-footer {
    padding: 14px 24px !important;
    border-top: 1px solid #e2e8f0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    background: #f8fafc !important;
}
</style>

<!-- ==========================================================================
     ADD ACTIVITY MODAL
     ========================================================================== -->
<div class="modal-overlay" id="addActivityModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">+ Add New Cell Activity</h3>
            <button type="button" class="modal-close" onclick="closeModal('addActivityModal')">&times;</button>
        </div>
        <form action="cell-activities.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Initiative / Cell <span style="color:red;">*</span></label>
                    <select name="category" class="form-control" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;" required>
                        <?php foreach ($categories as $catKey => $catMeta): ?>
                            <option value="<?= $catKey ?>" <?= ($selectedCategory === $catKey) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($catMeta['name']) ?> (<?= htmlspecialchars($catMeta['cell']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Activity Title <span style="color:red;">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. State Level Hackathon 2026" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;" required>
                </div>

                <div style="display: flex; gap: 14px; margin-bottom: 16px;">
                    <div style="flex: 1;">
                        <label style="display:block; font-weight:600; margin-bottom:6px;">Activity Date</label>
                        <input type="date" name="activity_date" class="form-control" value="<?= date('Y-m-d') ?>" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; font-weight:600; margin-bottom:6px;">External URL (Optional)</label>
                        <input type="text" name="external_url" class="form-control" placeholder="https://..." value="#" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Primary Cover Image</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*" style="width:100%; padding:6px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    <small style="color: #64748b; display: block; margin-top: 4px;">Or enter primary image URL:</small>
                    <input type="text" name="image_url" class="form-control" placeholder="Optional image URL / path" style="width:100%; padding:7px 12px; border-radius:6px; border:1px solid #d1d5db; margin-top: 4px;">
                </div>

                <div class="form-group" style="margin-bottom: 16px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px;">
                    <label style="display:flex; align-items:center; gap:8px; font-weight:700; color:#0f172a; margin-bottom:4px;">
                        <i class="far fa-images" style="color:#C2410C;"></i> Additional Gallery Photos (For Auto Slider)
                    </label>
                    <p style="font-size:12px; color:#64748b; margin:0 0 8px;">Select multiple event photos (Hold Ctrl / Shift to select multiple images). They will slide automatically every 2.5s in the detail view!</p>
                    <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple style="width:100%; padding:6px 12px; border-radius:6px; border:1px solid #d1d5db; background:#fff;">
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Description / Highlights</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Enter detailed event description..." style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 8px;">
                    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight: 600;">
                        <input type="checkbox" name="is_active" value="1" checked style="width:16px; height:16px;">
                        Publish immediately (Active)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addActivityModal')">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: #C2410C; border-color: #C2410C; color: #fff; font-weight: 600;">Save Activity</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================================
     EDIT ACTIVITY MODAL
     ========================================================================== -->
<?php if ($editItem): ?>
<div class="modal-overlay active show is-open" id="editActivityModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">Edit Cell Activity #<?= $editItem['id'] ?></h3>
            <a href="cell-activities.php?category=<?= $selectedCategory ?>" class="modal-close" style="text-decoration:none;">&times;</a>
        </div>
        <form action="cell-activities.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <input type="hidden" name="existing_photo" value="<?= htmlspecialchars($editItem['image_url'] ?? '') ?>">

            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Initiative / Cell <span style="color:red;">*</span></label>
                    <select name="category" class="form-control" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;" required>
                        <?php foreach ($categories as $catKey => $catMeta): ?>
                            <option value="<?= $catKey ?>" <?= ($editItem['category'] === $catKey) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($catMeta['name']) ?> (<?= htmlspecialchars($catMeta['cell']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Activity Title <span style="color:red;">*</span></label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;" required>
                </div>

                <div style="display: flex; gap: 14px; margin-bottom: 16px;">
                    <div style="flex: 1;">
                        <label style="display:block; font-weight:600; margin-bottom:6px;">Activity Date</label>
                        <input type="date" name="activity_date" class="form-control" value="<?= htmlspecialchars($editItem['activity_date'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; font-weight:600; margin-bottom:6px;">External URL</label>
                        <input type="text" name="external_url" class="form-control" value="<?= htmlspecialchars($editItem['external_url'] ?? '#') ?>" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Primary Cover Image</label>
                    <?php if (!empty($editItem['image_url'])): ?>
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:8px; padding:8px 10px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px;">
                            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                                <img src="<?= (strpos($editItem['image_url'], 'http') === 0) ? htmlspecialchars($editItem['image_url']) : htmlspecialchars('../' . ltrim($editItem['image_url'], '/')) ?>" alt="Current Cover" style="width: 72px; height: 46px; border-radius: 4px; object-fit: cover; border: 1px solid #ddd; flex-shrink:0;">
                                <span style="font-size:12px; color:#64748b;">Current Cover Image</span>
                            </div>
                            <label style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:600; color:#dc2626; cursor:pointer; margin:0; flex-shrink:0;">
                                <input type="checkbox" name="remove_image" id="cellRemoveCoverChk" value="1" onchange="if(this.checked){ var inp = document.getElementById('cellEditImageUrl'); if(inp) inp.value=''; }">
                                <span>Delete Cover Image</span>
                            </label>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image_file" class="form-control" accept="image/*" style="width:100%; padding:6px 12px; border-radius:6px; border:1px solid #d1d5db;">
                    <input type="text" name="image_url" id="cellEditImageUrl" class="form-control" value="<?= htmlspecialchars($editItem['image_url'] ?? '') ?>" placeholder="Image URL / path (clear to remove)" style="width:100%; padding:7px 12px; border-radius:6px; border:1px solid #d1d5db; margin-top: 4px;">
                </div>

                <div class="form-group" style="margin-bottom: 16px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:4px;">
                        <label style="display:flex; align-items:center; gap:8px; font-weight:700; color:#0f172a; margin:0;">
                            <i class="far fa-images" style="color:#C2410C;"></i> Event Gallery Photos (For Auto Slider)
                        </label>
                        <?php 
                        $existingGallery = [];
                        if (!empty($editItem['gallery_images'])) {
                            $parsed = is_array($editItem['gallery_images']) ? $editItem['gallery_images'] : json_decode($editItem['gallery_images'], true);
                            if (is_array($parsed)) $existingGallery = $parsed;
                        }
                        if (!empty($existingGallery)):
                        ?>
                            <button type="button" onclick="var f=this.closest('form'); f.querySelectorAll('input[name=\'keep_gallery[]\']').forEach(function(c){c.checked=false;}); var gf=f.querySelector('input[name=\'gallery_files[]\']'); if(gf && typeof gf._resetMultiPicker==='function'){gf._resetMultiPicker();}" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; border-radius:5px; padding:3px 9px; font-size:11.5px; font-weight:600; cursor:pointer;">
                                <i class="fas fa-trash-alt"></i> Delete All Slider Photos
                            </button>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($existingGallery)): ?>
                        <p style="font-size:12px; color:#475569; margin:4px 0 8px;">Existing Gallery Photos (Uncheck to delete):</p>
                        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                            <?php foreach ($existingGallery as $gIdx => $gPath): 
                                $gSrc = (strpos($gPath, 'http') === 0) ? htmlspecialchars($gPath) : htmlspecialchars('../' . ltrim($gPath, '/'));
                            ?>
                                <label style="display:flex; flex-direction:column; align-items:center; gap:4px; cursor:pointer; background:#fff; padding:4px; border:1px solid #e2e8f0; border-radius:6px;">
                                    <img src="<?= $gSrc ?>" alt="Gallery Photo" style="width:64px; height:44px; object-fit:cover; border-radius:4px;">
                                    <span style="font-size:11px; color:#475569;">
                                        <input type="checkbox" name="keep_gallery[]" value="<?= htmlspecialchars($gPath) ?>" checked> Keep
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <p style="font-size:12px; color:#64748b; margin:0 0 6px;">Upload additional photos (select multiple):</p>
                    <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple style="width:100%; padding:6px 12px; border-radius:6px; border:1px solid #d1d5db; background:#fff;">
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display:block; font-weight:600; margin-bottom:6px;">Description / Highlights</label>
                    <textarea name="description" rows="4" class="form-control" style="width:100%; padding:9px 12px; border-radius:6px; border:1px solid #d1d5db;"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 8px;">
                    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight: 600;">
                        <input type="checkbox" name="is_active" value="1" <?= (!isset($editItem['is_active']) || $editItem['is_active'] == 1) ? 'checked' : '' ?> style="width:16px; height:16px;">
                        Active / Visible on public site
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <a href="cell-activities.php?category=<?= $selectedCategory ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary" style="background: #C2410C; border-color: #C2410C; color: #fff; font-weight: 600;">Update Activity</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('active', 'show', 'is-open');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}
function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('active', 'show', 'is-open');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}
// Backdrop click to dismiss
document.addEventListener('click', function(e) {
    if (e.target.classList && e.target.classList.contains('modal-overlay')) {
        closeModal(e.target.id);
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

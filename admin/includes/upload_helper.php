<?php
/**
 * GEC MODASA - Image & PDF Upload Handler
 * Supports direct file uploads from PC with validation and preview (Max 100MB).
 */

if (!defined('GECM_MAX_UPLOAD_MB')) {
    define('GECM_MAX_UPLOAD_MB', 100);
}
if (!defined('GECM_MAX_UPLOAD_BYTES')) {
    define('GECM_MAX_UPLOAD_BYTES', GECM_MAX_UPLOAD_MB * 1024 * 1024);
}

function gecmGetUploadErrorMessage($errorCode) {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'Uploaded file exceeds the server upload limit (Max ' . GECM_MAX_UPLOAD_MB . 'MB / server upload_max_filesize=' . ini_get('upload_max_filesize') . ').';
        case UPLOAD_ERR_PARTIAL:
            return 'File was only partially uploaded. Please try again.';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Server missing a temporary folder for uploads.';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Server failed to write uploaded file to disk.';
        case UPLOAD_ERR_EXTENSION:
            return 'A PHP extension stopped the file upload.';
        default:
            return 'Upload failed with error code ' . (int)$errorCode . '.';
    }
}

function handleImageUpload($fileOrKey, $subfolder = 'general', $existingPath = null, $urlFallback = null) {
    $file = null;
    if (is_array($fileOrKey) && isset($fileOrKey['name'])) {
        $file = $fileOrKey;
    } elseif (is_string($fileOrKey) && isset($_FILES[$fileOrKey])) {
        $file = $_FILES[$fileOrKey];
    }

    if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_OK && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        return [
            'success' => false,
            'error'   => gecmGetUploadErrorMessage($file['error'])
        ];
    }

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            return [
                'success' => false,
                'error'   => 'Invalid file format. Allowed formats: JPG, JPEG, PNG, WEBP, GIF.'
            ];
        }

        if ($file['size'] > GECM_MAX_UPLOAD_BYTES) {
            return [
                'success' => false,
                'error'   => 'File size exceeds maximum limit of ' . GECM_MAX_UPLOAD_MB . 'MB.'
            ];
        }

        // Clean subfolder name (e.g. dept_activities/civil)
        $cleanSubfolder = trim(str_replace('\\', '/', $subfolder), '/');
        $targetDir = realpath(__DIR__ . '/../../uploads');
        if (!$targetDir) {
            $targetDir = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'uploads';
        }
        $targetDir .= DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanSubfolder) . DIRECTORY_SEPARATOR;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Clean base filename without slash/subfolder path
        $baseNamePrefix = basename(str_replace('\\', '/', $cleanSubfolder));
        $cleanFilename = $baseNamePrefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetFile = $targetDir . $cleanFilename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return [
                'success' => true,
                'path'    => 'uploads/' . $cleanSubfolder . '/' . $cleanFilename
            ];
        } else {
            return [
                'success' => false,
                'error'   => 'Could not upload file to server.'
            ];
        }
    }

    // Check optional URL fallback
    if (!empty($urlFallback) && trim($urlFallback) !== '') {
        return [
            'success' => true,
            'path'    => trim($urlFallback)
        ];
    }

    // Keep existing path if editing
    if (!empty($existingPath)) {
        return [
            'success' => true,
            'path'    => $existingPath
        ];
    }

    return [
        'success' => false,
        'error'   => 'Please select an image file from your PC.'
    ];
}

/**
 * Safely delete a locally uploaded file under uploads/ if it exists.
 */
function gecmSafeDeleteUpload($relativePath) {
    $path = trim((string)$relativePath);
    if ($path === '' || strpos($path, 'uploads/') !== 0 || strpos($path, '..') !== false) {
        return false;
    }
    $uploadsRoot = realpath(__DIR__ . '/../../uploads');
    $fullPath = realpath(__DIR__ . '/../../' . $path);
    if ($uploadsRoot && $fullPath && strpos($fullPath, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($fullPath)) {
        return @unlink($fullPath);
    }
    return false;
}

/**
 * Handle Multiple Images Upload (e.g. for activity photo galleries/sliders)
 */
function handleMultipleImageUpload($filesKey, $subfolder = 'cell_activities') {
    $uploadedPaths = [];
    if (!isset($_FILES[$filesKey]) || !is_array($_FILES[$filesKey]['name'])) {
        return $uploadedPaths;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $cleanSubfolder = trim(str_replace('\\', '/', $subfolder), '/');
    $targetDir = realpath(__DIR__ . '/../../uploads');
    if (!$targetDir) {
        $targetDir = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'uploads';
    }
    $targetDir .= DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanSubfolder) . DIRECTORY_SEPARATOR;

    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0777, true);
    }

    $fileCount = count($_FILES[$filesKey]['name']);
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES[$filesKey]['error'][$i] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$filesKey]['name'][$i], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExtensions)) {
                continue;
            }
            if ($_FILES[$filesKey]['size'][$i] > GECM_MAX_UPLOAD_BYTES) {
                continue;
            }

            $cleanFilename = basename(str_replace('\\', '/', $cleanSubfolder)) . '_gal_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetFile = $targetDir . $cleanFilename;

            if (move_uploaded_file($_FILES[$filesKey]['tmp_name'][$i], $targetFile)) {
                $uploadedPaths[] = 'uploads/' . $cleanSubfolder . '/' . $cleanFilename;
            }
        }
    }

    return $uploadedPaths;
}

/**
 * Parse, retain, merge new multi-uploads & URLs for activity gallery_images.
 */
function gecmCollectGalleryImages($existingJsonOrArray, $keepList, $filesKey, $subfolder, $extraUrlsText = '', $excludePath = '') {
    $oldList = [];
    if (!empty($existingJsonOrArray)) {
        $decoded = is_array($existingJsonOrArray) ? $existingJsonOrArray : json_decode((string)$existingJsonOrArray, true);
        if (is_array($decoded)) {
            $oldList = array_values(array_unique(array_filter(array_map('trim', $decoded))));
        }
    }

    $kept = is_array($keepList) ? $keepList : [];
    if (!empty($oldList)) {
        $kept = array_values(array_intersect($oldList, $kept));
    }
    $excludeClean = trim((string)$excludePath);
    if ($excludeClean !== '') {
        $kept = array_values(array_filter($kept, function ($g) use ($excludeClean) {
            return trim((string)$g) !== $excludeClean;
        }));
    }

    $newUploads = handleMultipleImageUpload($filesKey, $subfolder);
    $all = array_merge($kept, $newUploads);

    if (trim((string)$extraUrlsText) !== '') {
        $lines = preg_split('/[\r\n]+/', (string)$extraUrlsText);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $all[] = $line;
            }
        }
    }

    $finalList = array_values(array_unique(array_filter(array_map('trim', $all))));
    return [
        'oldList' => $oldList,
        'list'    => $finalList,
        'json'    => !empty($finalList) ? json_encode($finalList, JSON_UNESCAPED_SLASHES) : null
    ];
}

/**
 * Delete locally uploaded activity files that were removed and are not referenced by any other row.
 */
function gecmCleanupUnusedActivityUploads($pdo, $table, $oldFiles, $newFiles, $excludeId) {
    $allowedTables = ['cell_activities', 'department_activities', 'events'];
    if (!$pdo || !in_array($table, $allowedTables, true)) {
        return;
    }
    $oldClean = array_values(array_unique(array_filter(array_map('trim', (array)$oldFiles))));
    $newClean = array_values(array_unique(array_filter(array_map('trim', (array)$newFiles))));
    $removed = array_diff($oldClean, $newClean);
    foreach ($removed as $rf) {
        if (strpos($rf, 'uploads/') === 0) {
            $refStmt = $pdo->prepare("SELECT COUNT(*) FROM `{$table}` WHERE id != ? AND (image_url = ? OR gallery_images LIKE ?)");
            $refStmt->execute([(int)$excludeId, $rf, '%' . $rf . '%']);
            if ((int)$refStmt->fetchColumn() === 0) {
                gecmSafeDeleteUpload($rf);
            }
        }
    }
}

function getAdminImageSrc($path) {
    if (empty($path)) {
        return 'https://via.placeholder.com/60?text=No+Img';
    }
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0 || strpos($path, '//') === 0) {
        return $path;
    }
    return '../' . ltrim($path, '/');
}

/**
 * Handle PDF Document Uploads with validation (max 100MB)
 */
function handlePdfUpload($fileOrKey, $subfolder = 'documents', $existingPath = null) {
    $file = null;
    if (is_array($fileOrKey) && isset($fileOrKey['name'])) {
        $file = $fileOrKey;
    } elseif (is_string($fileOrKey) && isset($_FILES[$fileOrKey])) {
        $file = $_FILES[$fileOrKey];
    }

    if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_OK && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        return [
            'success' => false,
            'error'   => gecmGetUploadErrorMessage($file['error'])
        ];
    }

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($ext !== 'pdf') {
            return [
                'success' => false,
                'error'   => 'Only PDF documents (.pdf) are allowed.'
            ];
        }

        if ($file['size'] > GECM_MAX_UPLOAD_BYTES) {
            return [
                'success' => false,
                'error'   => 'PDF file size exceeds maximum limit of ' . GECM_MAX_UPLOAD_MB . 'MB.'
            ];
        }

        $cleanSubfolder = trim(str_replace('\\', '/', $subfolder), '/');
        $targetDir = realpath(__DIR__ . '/../../uploads');
        if (!$targetDir) {
            $targetDir = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'uploads';
        }
        $targetDir .= DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanSubfolder) . DIRECTORY_SEPARATOR;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Clean base filename prefix without directory slashes!
        $baseNamePrefix = basename(str_replace('\\', '/', $cleanSubfolder));
        $cleanFilename = $baseNamePrefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.pdf';
        $targetFile = $targetDir . $cleanFilename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $bytes = $file['size'];
            $formattedSize = ($bytes >= 1048576) ? number_format($bytes / 1048576, 1) . ' MB' : number_format($bytes / 1024, 0) . ' KB';

            return [
                'success'   => true,
                'path'      => 'uploads/' . $cleanSubfolder . '/' . $cleanFilename,
                'file_size' => $formattedSize
            ];
        } else {
            return [
                'success' => false,
                'error'   => 'Could not save PDF file to server.'
            ];
        }
    }

    if (!empty($existingPath)) {
        return [
            'success' => true,
            'path'    => $existingPath
        ];
    }

    return [
        'success' => false,
        'error'   => 'Please select a valid PDF file.'
    ];
}

/**
 * Safely delete an uploaded file from disk.
 *
 * @param string|null $relativePath Relative path to uploaded file (e.g. 'uploads/hostel/file.pdf')
 * @return bool True if deleted or already absent, False on failure
 */
function deleteUploadedFile($relativePath) {
    if (empty($relativePath)) {
        return false;
    }

    // Do not touch external URLs
    if (strpos($relativePath, 'http://') === 0 || strpos($relativePath, 'https://') === 0 || strpos($relativePath, '//') === 0) {
        return false;
    }

    $baseUploads = realpath(__DIR__ . '/../../uploads');
    if (!$baseUploads) {
        $baseUploads = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'uploads';
    }

    // Strip traversal and leading slashes
    $cleanRel = ltrim(str_replace(['../', '..\\'], '', $relativePath), '/\\');
    if (strpos($cleanRel, 'uploads/') === 0 || strpos($cleanRel, 'uploads\\') === 0) {
        $cleanRel = substr($cleanRel, 8);
    }

    $fullPath = $baseUploads . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRel);

    if (file_exists($fullPath) && is_file($fullPath)) {
        return @unlink($fullPath);
    }

    return true;
}

/**
 * Automatically sanitizes PDF internal /Title metadata so browsers (Chrome/Edge/Firefox)
 * display the official document title on the browser tab instead of scanner/merger tags
 * like "MergedFile", "Untitled", etc.
 *
 * Keeps file byte-length strictly identical so xref offsets are preserved.
 */
function sanitizePdfTitle($filePath, $cleanTitle = 'Rules and Regulations for Hostel Students - GEC Modasa') {
    if (!file_exists($filePath) || !is_file($filePath)) {
        return false;
    }

    $content = file_get_contents($filePath);
    if ($content === false) {
        return false;
    }

    $pos = strpos($content, '/Title (');
    if ($pos === false) {
        return true;
    }

    $endPos = strpos($content, ')', $pos + 8);
    if ($endPos === false) {
        return false;
    }

    $currentTitle = substr($content, $pos + 8, $endPos - ($pos + 8));

    // If title has unwanted automated strings
    if (stripos($currentTitle, 'Merged') !== false || stripos($currentTitle, 'Untitled') !== false || stripos($currentTitle, 'Scan') !== false) {
        $oldLen = strlen($currentTitle);
        $cleanSlice = substr($cleanTitle, 0, $oldLen);
        if (strlen($cleanSlice) < $oldLen) {
            $cleanSlice = str_pad($cleanSlice, $oldLen, ' ');
        }
        $content = substr_replace($content, $cleanSlice, $pos + 8, $oldLen);
        file_put_contents($filePath, $content);
        return true;
    }

    return true;
}

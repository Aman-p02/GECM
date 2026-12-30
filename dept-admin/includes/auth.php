<?php
/**
 * DEPARTMENT ADMIN AUTHENTICATION HELPER
 */
require_once __DIR__ . '/../../includes/auth_security.php';
gecmStartSecureSession();
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}
ob_start();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/cache_helper.php';

function checkDeptAdminAuth() {
    if (!isset($_SESSION['dept_admin_id']) || empty($_SESSION['dept_admin_id'])) {
        header('Location: login.php');
        exit;
    }

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        empty($_POST) &&
        empty($_FILES) &&
        !empty($_SERVER['CONTENT_LENGTH']) &&
        (int)$_SERVER['CONTENT_LENGTH'] > 0 &&
        stripos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') !== false
    ) {
        setDeptFlash(
            'danger',
            'Upload rejected by server configuration: total POST size exceeds server post_max_size (' . ini_get('post_max_size') . '). Ensure server allows up to 100MB uploads.'
        );
        header('Location: ' . ($_SERVER['REQUEST_URI'] ?? 'index.php'));
        exit;
    }
}

function getLoggedInDeptAdmin() {
    if (!isset($_SESSION['dept_admin_id'])) {
        return null;
    }
    $pdo = getDBConnection();
    if (!$pdo) return null;

    try {
        $stmt = $pdo->prepare("SELECT * FROM dept_admins WHERE id = ? AND is_active = 1 AND status = 'approved'");
        $stmt->execute([(int)$_SESSION['dept_admin_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}

function setDeptFlash($type, $msg) {
    $_SESSION['dept_flash'] = [
        'type' => $type, // success, danger, warning, info
        'message' => $msg
    ];
}

function getDeptFlash() {
    if (isset($_SESSION['dept_flash'])) {
        $flash = $_SESSION['dept_flash'];
        unset($_SESSION['dept_flash']);
        return $flash;
    }
    return null;
}


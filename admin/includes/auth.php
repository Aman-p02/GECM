<?php
/**
 * GEC MODASA - ADMIN AUTH & SESSION HELPER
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

function gecmAdminCsrfToken(): string {
    return gecmCsrfToken('admin');
}

function gecmVerifyAdminCsrf(?string $token): bool {
    return gecmVerifyCsrfToken($token, 'admin');
}

function gecmHostelAdminAllowedScripts(): array {
    return [
        'hostel-dashboard.php',
        'hostel-applications.php',
        'hostel-blocks.php',
        'hostel-allocation.php',
        'hostel-confirmation.php',
        'logout.php',
    ];
}

function gecmClearAdminSessionAndRedirect(string $msg = 'Please login to continue'): void {
    unset(
        $_SESSION['admin_logged_in'],
        $_SESSION['admin_id'],
        $_SESSION['admin_username'],
        $_SESSION['admin_email'],
        $_SESSION['admin_role']
    );
    header('Location: login?msg=' . urlencode($msg));
    exit;
}

function checkAdminAuth(array $allowedRoles = []) {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        gecmClearAdminSessionAndRedirect('Please login to continue');
    }

    $adminId = (int)($_SESSION['admin_id'] ?? 0);
    if ($adminId <= 0) {
        gecmClearAdminSessionAndRedirect('Session invalid. Please sign in again.');
    }

    // Re-verify account status and role against MySQL when database is available
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT id, username, email, role, is_active FROM admins WHERE id = ? LIMIT 1");
            $stmt->execute([$adminId]);
            $dbAdmin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dbAdmin || empty($dbAdmin['is_active'])) {
                gecmClearAdminSessionAndRedirect('Session expired or account inactive.');
            }

            $_SESSION['admin_username'] = $dbAdmin['username'];
            $_SESSION['admin_email']    = $dbAdmin['email'];
            $_SESSION['admin_role']     = $dbAdmin['role'];
        } catch (Exception $e) {
            error_log('Admin auth verification error: ' . $e->getMessage());
            gecmClearAdminSessionAndRedirect('Unable to verify session. Please sign in again.');
        }
    } else {
        gecmClearAdminSessionAndRedirect('Service temporarily unavailable. Please try again.');
    }

    $currentRole = (string)($_SESSION['admin_role'] ?? '');
    $currentScript = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));

    // Strictly isolate hostel_admin sessions to Hostel Administration scripts
    if ($currentRole === 'hostel_admin' && !in_array($currentScript, gecmHostelAdminAllowedScripts(), true)) {
        setFlashMessage('danger', 'Access denied: Hostel Admin accounts can only access Hostel Administration.');
        header('Location: hostel-dashboard.php');
        exit;
    }

    if (!empty($allowedRoles) && !in_array($currentRole, $allowedRoles, true)) {
        setFlashMessage('danger', 'Access denied: insufficient permissions for this page.');
        $fallbackTarget = ($currentRole === 'hostel_admin') ? 'hostel-dashboard.php' : 'dashboard';
        header('Location: ' . $fallbackTarget);
        exit;
    }

    // Catch requests truncated when uploaded payload exceeds PHP post_max_size
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        empty($_POST) &&
        empty($_FILES) &&
        !empty($_SERVER['CONTENT_LENGTH']) &&
        (int)$_SERVER['CONTENT_LENGTH'] > 0 &&
        stripos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') !== false
    ) {
        setFlashMessage(
            'danger',
            'Upload rejected by server configuration: total POST size exceeds server post_max_size (' . ini_get('post_max_size') . '). Ensure server allows up to 100MB uploads.'
        );
        header('Location: ' . ($_SERVER['REQUEST_URI'] ?? 'dashboard.php'));
        exit;
    }
}

function getLoggedInAdmin() {
    return [
        'id'       => (int)($_SESSION['admin_id'] ?? 0),
        'username' => (string)($_SESSION['admin_username'] ?? ''),
        'role'     => (string)($_SESSION['admin_role'] ?? ''),
    ];
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type, // success, danger, info
        'message' => $message
    ];
}

function renderFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $type = htmlspecialchars($flash['type']);
        $message = htmlspecialchars($flash['message']);
        echo '<div class="admin-alert admin-alert-' . $type . '">
            <span>' . $message . '</span>
            <button class="admin-alert-close" onclick="this.parentElement.remove();">&times;</button>
        </div>';
    }
}

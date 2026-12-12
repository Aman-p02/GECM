<?php
/**
 * GEC MODASA - ADMIN AUTH & SESSION HELPER
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/cache_helper.php';

function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login?msg=Please+login+to+continue');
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
        'id'       => $_SESSION['admin_id'] ?? 1,
        'username' => $_SESSION['admin_username'] ?? 'admin',
        'role'     => $_SESSION['admin_role'] ?? 'super_admin'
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

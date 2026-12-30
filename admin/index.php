<?php
require_once __DIR__ . '/../includes/auth_security.php';
gecmStartSecureSession();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (($_SESSION['admin_role'] ?? '') === 'hostel_admin') {
        header('Location: hostel-dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

header('Location: login.php');
exit;

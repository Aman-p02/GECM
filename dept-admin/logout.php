<?php
/**
 * Department Admin Logout
 */
require_once __DIR__ . '/../includes/auth_security.php';
gecmStartSecureSession();
unset($_SESSION['dept_admin_id']);
unset($_SESSION['dept_admin_username']);
unset($_SESSION['dept_admin_name']);
unset($_SESSION['dept_admin_dept']);
gecmRegenerateSession();

header('Location: login.php');
exit;


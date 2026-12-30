<?php
/**
 * Faculty Logout
 */
require_once __DIR__ . '/../includes/auth_security.php';
gecmStartSecureSession();
unset($_SESSION['faculty_user_id']);
unset($_SESSION['faculty_name']);
unset($_SESSION['faculty_dept']);
gecmRegenerateSession();

header('Location: login.php');
exit;


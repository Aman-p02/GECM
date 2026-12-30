<?php
require_once __DIR__ . '/../includes/auth_security.php';
gecmStartSecureSession();

$_SESSION = [];
gecmDestroySessionCookie();
session_destroy();

header('Location: login?msg=You+have+been+logged+out+successfully');
exit;

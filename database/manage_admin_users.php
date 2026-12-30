<?php
/**
 * CLI-only helper to securely create or update admin and hostel_admin users
 * in the MySQL `admins` table without storing plaintext or default passwords in Git.
 *
 * Usage (interactive password prompt recommended):
 *   php database/manage_admin_users.php --username=admin --email=admin@gecmodasa.ac.in --role=super_admin
 *   php database/manage_admin_users.php --username=hostel --email=hostel@gecmodasa.ac.in --role=hostel_admin
 */

require_once __DIR__ . '/../includes/auth_security.php';
gecmRequireCliExecution();

$options = getopt('', ['username:', 'email:', 'role:', 'password::', 'help']);
if (isset($options['help'])) {
    echo "Usage: php database/manage_admin_users.php --username=<name> --email=<email> --role=<super_admin|hostel_admin|editor|notice_publisher> [--password=<pass>]\n";
    exit(0);
}

$username = trim((string)($options['username'] ?? ''));
$email    = trim((string)($options['email'] ?? ''));
$role     = trim((string)($options['role'] ?? 'super_admin'));
$password = isset($options['password']) ? (string)$options['password'] : '';

$allowedRoles = ['super_admin', 'hostel_admin', 'editor', 'notice_publisher'];

if ($username === '') {
    echo "Username: ";
    $username = trim((string)fgets(STDIN));
}
if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
    fwrite(STDERR, "ERROR: Username must be 3-50 chars (letters, digits, dot, underscore, hyphen).\n");
    exit(1);
}

if (!in_array($role, $allowedRoles, true)) {
    fwrite(STDERR, "ERROR: Role must be one of: " . implode(', ', $allowedRoles) . "\n");
    exit(1);
}

if ($email === '') {
    echo "Email (e.g. {$username}@gecmodasa.ac.in): ";
    $email = trim((string)fgets(STDIN));
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "ERROR: Valid email address is required.\n");
    exit(1);
}

if ($password === '') {
    echo "Enter password (min 12 chars): ";
    $password = rtrim((string)fgets(STDIN), "\r\n");
}
$pwError = gecmValidatePasswordStrength($password);
if ($pwError !== null) {
    fwrite(STDERR, "ERROR: {$pwError}\n");
    exit(1);
}

require_once __DIR__ . '/../includes/db.php';
$pdo = getDBConnection();
if (!$pdo) {
    fwrite(STDERR, "ERROR: Could not connect to MySQL database. Ensure MySQL is running and configured in includes/db.php.\n");
    exit(1);
}

try {
    // Ensure `role` column accepts hostel_admin if schema originated from legacy ENUM
    $roleCol = $pdo->query("SHOW COLUMNS FROM admins LIKE 'role'")->fetch(PDO::FETCH_ASSOC);
    if ($roleCol && stripos((string)($roleCol['Type'] ?? ''), 'enum') !== false && stripos((string)($roleCol['Type'] ?? ''), 'hostel_admin') === false) {
        $pdo->exec("ALTER TABLE admins MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'super_admin'");
    }

    $hash = gecmHashPassword($password);
    $existing = $pdo->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
    $existing->execute([$username]);
    $row = $existing->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $upd = $pdo->prepare("UPDATE admins SET email = ?, password_hash = ?, role = ?, is_active = 1 WHERE id = ?");
        $upd->execute([$email, $hash, $role, (int)$row['id']]);
        echo "UPDATED: Admin user '{$username}' (role={$role}) updated with hashed password.\n";
    } else {
        $ins = $pdo->prepare("INSERT INTO admins (username, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, 1)");
        $ins->execute([$username, $email, $hash, $role]);
        echo "CREATED: Admin user '{$username}' (role={$role}) created with hashed password.\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}

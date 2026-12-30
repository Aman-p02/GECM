<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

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

require_once __DIR__ . '/../includes/db.php';

$error = '';
if (isset($_GET['msg'])) {
    $error = trim((string)$_GET['msg']);
}

$selectedRole = 'super_admin';
$rateLimitScope = 'admin_login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawRole = trim((string)($_POST['admin_role'] ?? 'super_admin'));
    $selectedRole = in_array($rawRole, ['super_admin', 'hostel_admin'], true) ? $rawRole : 'super_admin';
    $identifier = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $csrfToken = (string)($_POST['csrf_token'] ?? '');

    $rateStatus = gecmCheckLoginRateLimit($rateLimitScope);
    if (!gecmVerifyCsrfToken($csrfToken, 'admin_login')) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif (!$rateStatus['allowed']) {
        $waitMins = max(1, (int)ceil($rateStatus['retry_after'] / 60));
        $error = 'Too many failed login attempts. Please wait ' . $waitMins . ' minute(s) and try again.';
    } elseif ($identifier === '' || trim($password) === '') {
        $error = 'Please enter both username/email and password.';
    } else {
        $pdo = getDBConnection();
        if (!$pdo) {
            $error = 'Service temporarily unavailable. Please try again later.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "SELECT id, username, email, password_hash, role, is_active FROM admins WHERE (username = ? OR email = ?) LIMIT 1"
                );
                $stmt->execute([$identifier, $identifier]);
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                $isValidAccount = $admin
                    && !empty($admin['is_active'])
                    && !empty($admin['password_hash'])
                    && password_verify($password, (string)$admin['password_hash']);

                if (!$isValidAccount) {
                    gecmRecordLoginFailure($rateLimitScope);
                    $error = 'Invalid username/email or password.';
                } else {
                    $dbRole = (string)($admin['role'] ?? 'super_admin');
                    $isHostelSelected = ($selectedRole === 'hostel_admin');
                    $isHostelUser = ($dbRole === 'hostel_admin');

                    if ($isHostelSelected !== $isHostelUser) {
                        gecmRecordLoginFailure($rateLimitScope);
                        $error = 'Please select the matching portal role for your account.';
                    } else {
                        gecmClearLoginFailures($rateLimitScope);

                        if (gecmPasswordNeedsUpgrade((string)$admin['password_hash'])) {
                            try {
                                $rehashStmt = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
                                $rehashStmt->execute([gecmHashPassword($password), (int)$admin['id']]);
                            } catch (Throwable $rehashErr) {
                                error_log('Admin password rehash skipped: ' . $rehashErr->getMessage());
                            }
                        }

                        gecmRegenerateSession();
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id']        = (int)$admin['id'];
                        $_SESSION['admin_username']  = (string)$admin['username'];
                        $_SESSION['admin_email']     = (string)$admin['email'];
                        $_SESSION['admin_role']      = $dbRole;

                        if ($dbRole === 'hostel_admin') {
                            header('Location: hostel-dashboard.php');
                        } else {
                            header('Location: dashboard.php');
                        }
                        exit;
                    }
                }
            } catch (Throwable $e) {
                error_log('Admin login error: ' . $e->getMessage());
                $error = 'Unable to sign in right now. Please try again.';
            }
        }
    }
}

$loginCsrfToken = gecmCsrfToken('admin_login');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login GEC Modasa</title>
    <!-- Google Fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/fonts.css">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.admin-login-body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #eef2f6 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
            color: #1e293b;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        /* Login Card */
        .login-card {
            background-color: #ffffff;
            border: 1px solid #dbe2ea;
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.12),
                0 4px 12px -2px rgba(15, 23, 42, 0.05);
            color: #1e293b;
            position: relative;
        }

        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand-logo-frame {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px;
            margin-bottom: 14px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .brand-logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-title {
            font-size: 21px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.2px;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 13px;
            color: #64748b;
            font-weight: 400;
        }

        /* Alert Notification */
        .login-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.08);
            transform-origin: top;
            transition: opacity 0.5s ease, transform 0.5s ease, max-height 0.5s ease, margin 0.5s ease, padding 0.5s ease;
        }

        .login-alert i {
            font-size: 15px;
            color: #dc2626;
            flex-shrink: 0;
        }

        /* Role Selector Segmented Controls */
        .role-selector-wrap {
            display: flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            gap: 6px;
            border: 1.5px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .role-pill-label {
            flex: 1;
            margin: 0;
            cursor: pointer;
        }

        .role-pill-label input[type="radio"] {
            display: none;
        }

        .role-pill-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            border-radius: 8px;
            transition: all 0.2s ease;
            user-select: none;
        }

        .role-pill-label input[type="radio"]:checked + .role-pill-btn {
            background: #C2410C;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(194, 65, 12, 0.28);
        }

        /* Form elements */
        .form-field {
            margin-bottom: 20px;
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group .field-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
            z-index: 1;
        }

        .form-input {
            width: 100%;
            height: 46px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 0 46px 0 40px;
            font-size: 14px;
            color: #0f172a;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:focus {
            border-color: #C2410C;
            box-shadow: 0 0 0 3.5px rgba(194, 65, 12, 0.2);
        }

        /* Monkey inside Password Input (Right Side) */
        .monkey-input-slot {
            position: absolute;
            right: 10px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            /* Clicking on monkey does nothing */
            user-select: none;
            z-index: 3;
        }

        .monkey-svg {
            width: 34px;
            height: 34px;
            overflow: visible;
            transition: transform 0.22s ease;
        }

        /* Thought Cloud Floating over Monkey's head when typing username */
        .thought-cloud {
            position: absolute;
            right: 0px;
            bottom: 48px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 18px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            white-space: nowrap;
            opacity: 0;
            transform: translateY(6px) scale(0.85);
            transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: none;
            z-index: 10;
        }

        /* Comic thought bubble dots */
        .thought-cloud::before {
            content: '';
            position: absolute;
            bottom: -6px;
            right: 22px;
            width: 7px;
            height: 7px;
            background: #ffffff;
            border-right: 1.5px solid #cbd5e1;
            border-bottom: 1.5px solid #cbd5e1;
            border-radius: 50%;
        }

        .thought-cloud::after {
            content: '';
            position: absolute;
            bottom: -11px;
            right: 18px;
            width: 4px;
            height: 4px;
            background: #ffffff;
            border-right: 1.5px solid #cbd5e1;
            border-bottom: 1.5px solid #cbd5e1;
            border-radius: 50%;
        }

        .thought-cloud.active {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Thinking Pose: Head tilts up towards thought cloud */
        .monkey-head-group {
            transform-origin: 32px 34px;
            transition: transform 0.25s ease;
        }

        .monkey-svg.thinking .monkey-head-group {
            transform: rotate(-10deg) translateY(-2px);
        }

        .monkey-eyes {
            transition: transform 0.25s ease;
        }

        .monkey-svg.thinking .monkey-eyes {
            transform: translateY(-2px);
        }

        /* Hands Covering Eyes (When typing password) */
        .monkey-hands {
            transform-origin: 32px 52px;
            transform: translateY(22px) scale(0.65);
            opacity: 0;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
            pointer-events: none;
        }

        .monkey-svg.covering .monkey-hands {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        /* Tail Wag Animation on Submit (NO JUMPING) */
        .monkey-tail-wrap {
            transform-origin: 18px 48px;
            transition: transform 0.15s ease;
        }

        .monkey-svg.wagging .monkey-tail-wrap {
            animation: monkeyTailWag 0.12s infinite alternate ease-in-out;
        }

        @keyframes monkeyTailWag {
            0% {
                transform: rotate(-26deg);
            }

            100% {
                transform: rotate(30deg);
            }
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .checkbox-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            cursor: pointer;
            user-select: none;
            font-size: 13.5px;
        }

        .checkbox-item input[type="checkbox"] {
            accent-color: #C2410C;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 46px;
            background-color: #C2410C;
            border: none;
            border-radius: 8px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(194, 65, 12, 0.25);
            transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        }

        .btn-submit:hover {
            background-color: #e67a00;
            box-shadow: 0 6px 16px rgba(194, 65, 12, 0.35);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        /* Footer link */
        .login-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: #C2410C;
        }

        .disclaimer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #64748b;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }

            .login-title {
                font-size: 19px;
            }
        }
    </style>
</head>

<body class="admin-login-body">

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="brand-logo-frame">
                    <img src="../logos/logo.png" alt="GEC Modasa">
                </div>
                <h1 class="login-title">GEC Modasa</h1>
                <p class="login-subtitle">Government Engineering College Administration Portal</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="login-alert" id="loginAlert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="loginForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($loginCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field">
                    <label class="form-label">Select Portal Role</label>
                    <div class="role-selector-wrap">
                        <label class="role-pill-label">
                            <input type="radio" name="admin_role" value="super_admin" <?= ($selectedRole === 'super_admin') ? 'checked' : '' ?> onchange="onRoleChange('super_admin')">
                            <span class="role-pill-btn"><i class="fas fa-shield-alt"></i> Super Admin</span>
                        </label>
                        <label class="role-pill-label">
                            <input type="radio" name="admin_role" value="hostel_admin" <?= ($selectedRole === 'hostel_admin') ? 'checked' : '' ?> onchange="onRoleChange('hostel_admin')">
                            <span class="role-pill-btn"><i class="fas fa-hotel"></i> Hostel Admin</span>
                        </label>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label" for="username">Username or Official Email</label>
                    <div class="input-group">
                        <i class="fas fa-user field-icon"></i>
                        <input type="text" id="username" name="username" class="form-input" placeholder="Enter username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" id="password" name="password" class="form-input"
                            placeholder="Enter password" required>

                        <!-- Thought Cloud when typing username: "ohh its username ?" -->
                        <div class="thought-cloud" id="thoughtCloud">
                            ohh its username ?
                        </div>

                        <!-- Monkey sitting inside the password box (right side, no click action) -->
                        <div class="monkey-input-slot" id="monkeySlot">
                            <svg class="monkey-svg" id="monkeySvg" viewBox="0 0 64 64">
                                <!-- Tail on side -->
                                <g class="monkey-tail-wrap">
                                    <path d="M 17 50 C 7 46, 3 34, 6 25 C 8 19, 15 21, 14 27 C 12 32, 16 40, 20 46"
                                        fill="none" stroke="#7a441e" stroke-width="4.5" stroke-linecap="round" />
                                </g>

                                <!-- Ears -->
                                <circle cx="14" cy="28" r="8" fill="#8d532d" />
                                <circle cx="14" cy="28" r="5" fill="#f6c8a5" />
                                <circle cx="50" cy="28" r="8" fill="#8d532d" />
                                <circle cx="50" cy="28" r="5" fill="#f6c8a5" />

                                <!-- Head Group (tilts when thinking) -->
                                <g class="monkey-head-group">
                                    <ellipse cx="32" cy="30" rx="19" ry="17" fill="#8d532d" />

                                    <!-- Face Mask / Muzzle -->
                                    <ellipse cx="26" cy="27" rx="8" ry="10" fill="#f6c8a5" />
                                    <ellipse cx="38" cy="27" rx="8" ry="10" fill="#f6c8a5" />
                                    <ellipse cx="32" cy="36" rx="12" ry="9" fill="#f6c8a5" />

                                    <!-- Eyes (glance up when thinking) -->
                                    <g class="monkey-eyes">
                                        <ellipse cx="26" cy="26" rx="3.5" ry="4.5" fill="#221b18" />
                                        <circle cx="25" cy="24.5" r="1.3" fill="#ffffff" />
                                        <ellipse cx="38" cy="26" rx="3.5" ry="4.5" fill="#221b18" />
                                        <circle cx="37" cy="24.5" r="1.3" fill="#ffffff" />
                                    </g>

                                    <!-- Nose & Smile -->
                                    <ellipse cx="32" cy="33.5" rx="2.4" ry="1.7" fill="#5a3118" />
                                    <path d="M 28 37.5 Q 32 41 36 37.5" fill="none" stroke="#5a3118" stroke-width="1.8"
                                        stroke-linecap="round" />
                                </g>

                                <!-- Hands Covering Eyes (when typing password) -->
                                <g class="monkey-hands" id="monkeyHands">
                                    <!-- Left Hand -->
                                    <path
                                        d="M 17 48 C 17 48, 18 36, 21 28 C 22 24, 26 23, 29 27 C 31 30, 27 38, 23 44 Z"
                                        fill="#7a4320" stroke="#5a3118" stroke-width="0.8" />
                                    <circle cx="27" cy="26" r="3.2" fill="#f6c8a5" />

                                    <!-- Right Hand -->
                                    <path
                                        d="M 47 48 C 47 48, 46 36, 43 28 C 42 24, 38 23, 35 27 C 33 30, 37 38, 41 44 Z"
                                        fill="#7a4320" stroke="#5a3118" stroke-width="0.8" />
                                    <circle cx="37" cy="26" r="3.2" fill="#f6c8a5" />
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-item">
                        <input type="checkbox" name="remember" checked>
                        <span>Remember this device</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    Sign In
                </button>
            </form>

            <div class="login-footer">
                <a href="../index.php" class="back-link">
                    &larr; Return to College Website
                </a>
            </div>
        </div>

        <p class="disclaimer-text">
            &copy; <?= date('Y') ?> Government Engineering College, Modasa. Authorized access only.
        </p>
    </div>

    <script>
        function onRoleChange(role) {
            const userField = document.getElementById('username');
            if (role === 'hostel_admin') {
                userField.placeholder = "Enter hostel admin username or email";
            } else {
                userField.placeholder = "Enter admin username or email";
            }
        }

        // Auto-dismiss alert notification
        const alertEl = document.getElementById('loginAlert');
        if (alertEl) {
            setTimeout(() => {
                alertEl.style.opacity = '0';
                alertEl.style.transform = 'translateY(-10px)';
                alertEl.style.maxHeight = '0';
                alertEl.style.paddingTop = '0';
                alertEl.style.paddingBottom = '0';
                alertEl.style.marginTop = '0';
                alertEl.style.marginBottom = '0';
                alertEl.style.overflow = 'hidden';
                setTimeout(() => alertEl.remove(), 500);
            }, 2000);
        }

        // Form interaction elements
        const monkeySvg = document.getElementById('monkeySvg');
        const thoughtCloud = document.getElementById('thoughtCloud');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        let usernameTimer = null;
        let passwordTimer = null;

        // Username input interaction
        usernameInput.addEventListener('input', function () {
            thoughtCloud.classList.add('active');
            monkeySvg.classList.add('thinking');

            clearTimeout(usernameTimer);
            // Reset state after typing pause
            usernameTimer = setTimeout(() => {
                thoughtCloud.classList.remove('active');
                monkeySvg.classList.remove('thinking');
            }, 1200);
        });

        usernameInput.addEventListener('focus', function () {
            if (usernameInput.value.length > 0) {
                thoughtCloud.classList.add('active');
                monkeySvg.classList.add('thinking');
            }
        });

        usernameInput.addEventListener('blur', function () {
            clearTimeout(usernameTimer);
            thoughtCloud.classList.remove('active');
            monkeySvg.classList.remove('thinking');
        });

        // Password input interaction
        passwordInput.addEventListener('input', function () {
            // Reset bubble state
            thoughtCloud.classList.remove('active');
            monkeySvg.classList.remove('thinking');

            // Trigger covering animation
            monkeySvg.classList.add('covering');

            clearTimeout(passwordTimer);
            // Reset covering state after typing pause
            passwordTimer = setTimeout(() => {
                monkeySvg.classList.remove('covering');
            }, 1000);
        });

        passwordInput.addEventListener('focus', function () {
            thoughtCloud.classList.remove('active');
            monkeySvg.classList.remove('thinking');
            if (passwordInput.value.length > 0) {
                monkeySvg.classList.add('covering');
            }
        });

        passwordInput.addEventListener('blur', function () {
            clearTimeout(passwordTimer);
            monkeySvg.classList.remove('covering');
        });

        // Form submission animation
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Trigger submit state animation
            thoughtCloud.classList.remove('active');
            monkeySvg.classList.remove('covering');
            monkeySvg.classList.remove('thinking');
            monkeySvg.classList.add('wagging');

            submitBtn.disabled = true;
            submitBtn.textContent = 'Signing in...';

            // Submit after animation delay
            setTimeout(() => {
                loginForm.submit();
            }, 600);
        });
    </script>

</body>

</html>
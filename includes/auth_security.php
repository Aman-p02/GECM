<?php
/**
 * Shared authentication, session hardening, CSRF, password, and rate-limit helpers.
 */

if (!function_exists('gecmIsHttpsRequest')) {
    function gecmIsHttpsRequest(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443) {
            return true;
        }
        $forwardedProto = strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
        return $forwardedProto === 'https';
    }
}

if (!function_exists('gecmStartSecureSession')) {
    function gecmStartSecureSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        @ini_set('session.use_strict_mode', '1');
        @ini_set('session.use_only_cookies', '1');

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => gecmIsHttpsRequest(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('gecmRegenerateSession')) {
    function gecmRegenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}

if (!function_exists('gecmDestroySessionCookie')) {
    function gecmDestroySessionCookie(): void
    {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'] ?? '/',
                'domain'   => $params['domain'] ?? '',
                'secure'   => (bool)($params['secure'] ?? false),
                'httponly' => (bool)($params['httponly'] ?? true),
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
    }
}

if (!function_exists('gecmCsrfToken')) {
    function gecmCsrfToken(string $scope = 'default'): string
    {
        gecmStartSecureSession();
        if (!isset($_SESSION['_csrf_tokens']) || !is_array($_SESSION['_csrf_tokens'])) {
            $_SESSION['_csrf_tokens'] = [];
        }
        if (empty($_SESSION['_csrf_tokens'][$scope]) || !is_string($_SESSION['_csrf_tokens'][$scope])) {
            $_SESSION['_csrf_tokens'][$scope] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_tokens'][$scope];
    }
}

if (!function_exists('gecmVerifyCsrfToken')) {
    function gecmVerifyCsrfToken(?string $token, string $scope = 'default'): bool
    {
        gecmStartSecureSession();
        $expected = $_SESSION['_csrf_tokens'][$scope] ?? '';
        if (!is_string($token) || $token === '' || !is_string($expected) || $expected === '') {
            return false;
        }
        return hash_equals($expected, $token);
    }
}

if (!function_exists('gecmValidatePasswordStrength')) {
    function gecmValidatePasswordStrength(string $password): ?string
    {
        $len = function_exists('mb_strlen') ? mb_strlen($password, 'UTF-8') : strlen($password);
        if ($len < 12) {
            return 'Password must be at least 12 characters long.';
        }

        $weakNormalized = strtolower(trim($password));
        $blockedWeak = [
            '123456789012',
            'password1234',
            'admin1234567',
            'gecmodasa123',
            'qwertyuiop12',
        ];
        if (in_array($weakNormalized, $blockedWeak, true)) {
            return 'Please choose a less predictable password.';
        }

        return null;
    }
}

if (!function_exists('gecmHashPassword')) {
    function gecmHashPassword(string $password): string
    {
        if (defined('PASSWORD_ARGON2ID')) {
            return password_hash($password, PASSWORD_ARGON2ID);
        }
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

if (!function_exists('gecmPasswordNeedsUpgrade')) {
    function gecmPasswordNeedsUpgrade(string $hash): bool
    {
        if (defined('PASSWORD_ARGON2ID')) {
            return password_needs_rehash($hash, PASSWORD_ARGON2ID);
        }
        return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

if (!function_exists('gecmGetRateLimitDir')) {
    function gecmGetRateLimitDir(): string
    {
        $storageCache = dirname(__DIR__) . '/storage/cache';
        if (!is_dir($storageCache)) {
            @mkdir($storageCache, 0755, true);
        }
        if (is_dir($storageCache) && is_writable($storageCache)) {
            return $storageCache;
        }
        return sys_get_temp_dir();
    }
}

if (!function_exists('gecmRateLimitFile')) {
    function gecmRateLimitFile(string $scope): string
    {
        $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $key = hash('sha256', $scope . '|' . $ip . '|' . __DIR__);
        return rtrim(gecmGetRateLimitDir(), '/\\') . DIRECTORY_SEPARATOR . 'ratelimit_' . $key . '.json';
    }
}

if (!function_exists('gecmReadRateLimitData')) {
    function gecmReadRateLimitData(string $filePath, int $windowSeconds, int $now): array
    {
        if (!is_file($filePath)) {
            return ['attempts' => [], 'blocked_until' => 0];
        }
        $raw = @file_get_contents($filePath);
        $data = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($data)) {
            return ['attempts' => [], 'blocked_until' => 0];
        }

        $attempts = array_values(array_filter(
            array_map('intval', $data['attempts'] ?? []),
            static fn(int $ts): bool => ($now - $ts) <= $windowSeconds
        ));
        $blockedUntil = (int)($data['blocked_until'] ?? 0);
        if ($blockedUntil <= $now) {
            $blockedUntil = 0;
        }

        return ['attempts' => $attempts, 'blocked_until' => $blockedUntil];
    }
}

if (!function_exists('gecmCheckLoginRateLimit')) {
    function gecmCheckLoginRateLimit(string $scope, int $windowSeconds = 900): array
    {
        $now = time();
        $data = gecmReadRateLimitData(gecmRateLimitFile($scope), $windowSeconds, $now);
        $blockedUntil = $data['blocked_until'];

        if ($blockedUntil > $now) {
            return [
                'allowed'     => false,
                'retry_after' => $blockedUntil - $now,
            ];
        }

        return ['allowed' => true, 'retry_after' => 0];
    }
}

if (!function_exists('gecmRecordLoginFailure')) {
    function gecmRecordLoginFailure(string $scope, int $maxAttempts = 5, int $windowSeconds = 900): void
    {
        $file = gecmRateLimitFile($scope);
        $now = time();
        $data = gecmReadRateLimitData($file, $windowSeconds, $now);
        $data['attempts'][] = $now;

        if (count($data['attempts']) >= $maxAttempts) {
            $data['blocked_until'] = $now + $windowSeconds;
        }

        @file_put_contents($file, json_encode($data), LOCK_EX);
    }
}

if (!function_exists('gecmClearLoginFailures')) {
    function gecmClearLoginFailures(string $scope): void
    {
        $file = gecmRateLimitFile($scope);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}

if (!function_exists('gecmRequireCliExecution')) {
    function gecmRequireCliExecution(): void
    {
        if (PHP_SAPI !== 'cli') {
            http_response_code(403);
            header('Content-Type: text/plain; charset=UTF-8');
            exit("Forbidden: CLI execution only.\n");
        }
    }
}

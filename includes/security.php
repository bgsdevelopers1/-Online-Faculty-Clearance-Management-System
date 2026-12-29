<?php
/**
 * Security, session hardening, role authorization, XSS escaping,
 * password verification, and safe file upload helpers.
 */

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }
}

if (!function_exists('start_secure_session')) {
    function start_secure_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => is_https_request(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        session_start();
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('login_user')) {
    function login_user(string $role, int $userId): void
    {
        start_secure_session();
        if (!headers_sent()) {
            session_regenerate_id(true);
        }
        $_SESSION = [
            'user_role' => $role,
            'user_id' => $userId,
            'id' => $userId,
        ];
    }
}

if (!function_exists('logout_user')) {
    function logout_user(): void
    {
        start_secure_session();
        $_SESSION = [];
        if (ini_get('session.use_cookies') && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'] ?? '/',
                    'domain' => $params['domain'] ?? '',
                    'secure' => (bool) ($params['secure'] ?? false),
                    'httponly' => (bool) ($params['httponly'] ?? true),
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }
        session_destroy();
    }
}

if (!function_exists('app_redirect_to_login')) {
    function app_redirect_to_login(): void
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $target = (str_ends_with($scriptDir, '/production')) ? '../index.php' : 'index.php';
        if (!headers_sent()) {
            header('Location: ' . $target);
        } else {
            echo '<script>window.location.href = ' . json_encode($target) . ';</script>';
        }
        exit;
    }
}

if (!function_exists('require_role')) {
    function require_role(string $expectedRole, bool $isApi = false): int
    {
        start_secure_session();
        $role = $_SESSION['user_role'] ?? '';
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

        if ($role !== $expectedRole || $userId <= 0) {
            if ($isApi) {
                if (!headers_sent()) {
                    http_response_code(403);
                    header('Content-Type: application/json; charset=UTF-8');
                }
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            app_redirect_to_login();
        }

        $_SESSION['id'] = $userId;
        return $userId;
    }
}

if (!function_exists('validate_allowlist_page')) {
    function validate_allowlist_page(string $page, array $allowlist, string $default): string
    {
        return in_array($page, $allowlist, true) ? $page : $default;
    }
}

if (!function_exists('verify_password_compat')) {
    function verify_password_compat(string $plain, string $storedHash, ?callable $onUpgrade = null): bool
    {
        if ($storedHash === '') {
            return false;
        }

        if (str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2a$') || str_starts_with($storedHash, '$argon2')) {
            if (!password_verify($plain, $storedHash)) {
                return false;
            }
            if (password_needs_rehash($storedHash, PASSWORD_BCRYPT) && $onUpgrade !== null) {
                $onUpgrade(password_hash($plain, PASSWORD_BCRYPT));
            }
            return true;
        }

        // Legacy MD5 hash compatibility with automatic bcrypt upgrade
        if (strlen($storedHash) === 32 && ctype_xdigit($storedHash) && hash_equals(strtolower($storedHash), md5($plain))) {
            if ($onUpgrade !== null) {
                $onUpgrade(password_hash($plain, PASSWORD_BCRYPT));
            }
            return true;
        }

        return false;
    }
}

if (!function_exists('handle_safe_upload')) {
    function handle_safe_upload(
        array $file,
        array $allowedExtensions,
        string $targetDir,
        int $maxBytes = 5242880,
        bool $imagesOnly = false
    ): ?string {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $tmpName = (string) ($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            return null;
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            return null;
        }

        $origName = basename((string) ($file['name'] ?? ''));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if ($ext === '' || !in_array($ext, $allowedExtensions, true)) {
            return null;
        }

        if ($imagesOnly && @getimagesize($tmpName) === false) {
            return null;
        }

        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }
        if (!is_dir($targetDir) || !is_writable($targetDir)) {
            return null;
        }

        $base = preg_replace('/[^a-zA-Z0-9_-]+/', '_', pathinfo($origName, PATHINFO_FILENAME));
        $base = trim((string) $base, '_');
        if ($base === '') {
            $base = 'file';
        }
        $base = substr($base, 0, 60);
        $safeName = bin2hex(random_bytes(6)) . '_' . $base . '.' . $ext;
        $destPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $safeName;

        if (!move_uploaded_file($tmpName, $destPath)) {
            return null;
        }

        return $safeName;
    }
}

if (!function_exists('faculty_avatar_src')) {
    function faculty_avatar_src(?string $pic, string $prefix = '../'): string
    {
        $pic = trim((string) $pic);
        if ($pic !== '') {
            $diskPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'requirements' . DIRECTORY_SEPARATOR . basename($pic);
            if (is_file($diskPath)) {
                return $prefix . 'requirements/' . rawurlencode(basename($pic));
            }
        }
        return $prefix . 'img/sample.png';
    }
}

<?php
/**
 * Security, escaping, session, authorization, routing, and upload helpers
 * for Event Registration System with QR Code.
 */

if (!function_exists('is_https_request')) {
    function is_https_request()
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
            if ($proto === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_CF_VISITOR']) && strpos((string) $_SERVER['HTTP_CF_VISITOR'], '"scheme":"https"') !== false) {
            return true;
        }
        return false;
    }
}

if (!function_exists('configure_secure_session')) {
    function configure_secure_session()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $secure = is_https_request();
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        if (PHP_VERSION_ID >= 70300) {
            session_set_cookie_params(array(
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ));
        } else {
            session_set_cookie_params(0, '/; samesite=Lax', '', $secure, true);
        }

        session_start();
    }
}

if (!function_exists('send_security_headers')) {
    function send_security_headers()
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value === null ? '' : $value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('is_authenticated_admin')) {
    function is_authenticated_admin()
    {
        return isset($_SESSION['userdata']['id'])
            && (int) $_SESSION['userdata']['id'] > 0
            && isset($_SESSION['userdata']['login_type'])
            && (int) $_SESSION['userdata']['login_type'] === 1;
    }
}

if (!function_exists('is_authenticated_registrar')) {
    function is_authenticated_registrar()
    {
        return isset($_SESSION['userdata']['id'])
            && (int) $_SESSION['userdata']['id'] > 0
            && isset($_SESSION['userdata']['login_type'])
            && (int) $_SESSION['userdata']['login_type'] === 2;
    }
}

if (!function_exists('is_authenticated_any')) {
    function is_authenticated_any()
    {
        return is_authenticated_admin() || is_authenticated_registrar();
    }
}

if (!function_exists('require_admin_json')) {
    function require_admin_json()
    {
        if (!is_authenticated_any()) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('status' => 'failed', 'msg' => 'Unauthorized. Please log in.'));
            exit;
        }
        if (!is_authenticated_admin()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('status' => 'failed', 'msg' => 'Forbidden. Administrator access required.'));
            exit;
        }
    }
}

if (!function_exists('require_any_json')) {
    function require_any_json()
    {
        if (!is_authenticated_any()) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('status' => 'failed', 'msg' => 'Unauthorized. Please log in.'));
            exit;
        }
    }
}

if (!function_exists('require_admin_html')) {
    function require_admin_html($loginUrl)
    {
        if (!is_authenticated_any()) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                http_response_code(401);
                echo '<div class="alert alert-danger mb-0">Session expired. Please <a href="' . e($loginUrl) . '">log in</a> again.</div>';
                exit;
            }
            header('Location: ' . $loginUrl);
            exit;
        }
        if (!is_authenticated_admin()) {
            http_response_code(403);
            echo '<div class="alert alert-danger mb-0">Access denied. Administrator privileges required.</div>';
            exit;
        }
    }
}

if (!function_exists('require_registrar_html')) {
    function require_registrar_html($portalUrl)
    {
        if (!is_authenticated_any()) {
            header('Location: ' . $portalUrl);
            exit;
        }
    }
}

if (!function_exists('validate_uploaded_image')) {
    function validate_uploaded_image(array $file, $destAbsPath)
    {
        $maxBytes = 5 * 1024 * 1024;
        if (!isset($file['tmp_name']) || $file['tmp_name'] === '' || !isset($file['error'])) {
            return array('ok' => false, 'error' => 'No image file provided.');
        }
        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            return array('ok' => false, 'error' => 'Image upload error.');
        }
        if (isset($file['size']) && (int) $file['size'] > $maxBytes) {
            return array('ok' => false, 'error' => 'Image exceeds 5 MB limit.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return array('ok' => false, 'error' => 'Invalid uploaded file.');
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string) finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
            }
        } elseif (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($file['tmp_name']);
        }

        $allowed = array('image/png' => 'png', 'image/jpeg' => 'jpg');
        if (!array_key_exists($mime, $allowed)) {
            return array('ok' => false, 'error' => 'Only PNG and JPEG images are allowed.');
        }
        if (@getimagesize($file['tmp_name']) === false) {
            return array('ok' => false, 'error' => 'File is not a valid image.');
        }

        $dir = dirname($destAbsPath);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return array('ok' => false, 'error' => 'Upload directory is not writable.');
        }

        if (is_file($destAbsPath)) {
            @unlink($destAbsPath);
        }
        if (@move_uploaded_file($file['tmp_name'], $destAbsPath)) {
            return array('ok' => true, 'error' => '');
        }
        return array('ok' => false, 'error' => 'Failed to store uploaded image.');
    }
}

if (!function_exists('normalize_datetime_sql')) {
    /**
     * Normalize HTML datetime-local ("2027-01-10T13:00") to SQLite "YYYY-MM-DD HH:MM:SS".
     */
    function normalize_datetime_sql($input)
    {
        $ts = strtotime(str_replace('T', ' ', trim((string) $input)));
        if ($ts === false) {
            return false;
        }
        return date('Y-m-d H:i:s', $ts);
    }
}

if (!function_exists('allowed_admin_pages')) {
    function allowed_admin_pages()
    {
        return array(
            'home' => 'home.php',
            'event' => 'event/index.php',
            'audience' => 'audience/index.php',
            'reports' => 'reports/index.php',
            'user' => 'user/index.php',
            'user/list' => 'user/list.php',
            'system_info' => 'system_info/index.php',
        );
    }
}

if (!function_exists('allowed_registrar_pages')) {
    function allowed_registrar_pages()
    {
        return array(
            'home' => 'home.php',
            'registration' => 'registration.php',
            'attendance' => 'attendance.php',
        );
    }
}

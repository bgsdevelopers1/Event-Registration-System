<?php
ob_start();
require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/security.php';

ini_set('date.timezone', APP_TIMEZONE);
date_default_timezone_set(APP_TIMEZONE);

if (!defined('base_app')) {
    define('base_app', str_replace('\\', '/', __DIR__) . '/');
}

if (!defined('base_url')) {
    $scheme = is_https_request() ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== ''
        ? preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string) $_SERVER['HTTP_HOST'])
        : 'localhost';

    $appDir = rtrim(str_replace('\\', '/', realpath(__DIR__) ?: __DIR__), '/');
    $scriptFile = isset($_SERVER['SCRIPT_FILENAME'])
        ? str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']) ?: $_SERVER['SCRIPT_FILENAME'])
        : '';
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', (string) $_SERVER['SCRIPT_NAME']) : '';

    $basePath = '/';
    if ($scriptFile !== '' && $scriptName !== '' && stripos($scriptFile, $appDir) === 0) {
        $relScript = substr($scriptFile, strlen($appDir));
        if ($relScript !== '' && strlen($scriptName) >= strlen($relScript)) {
            $candidate = substr($scriptName, 0, strlen($scriptName) - strlen($relScript));
            $basePath = '/' . trim($candidate, '/');
            if ($basePath !== '/') {
                $basePath .= '/';
            }
        }
    }
    define('base_url', $scheme . '://' . $host . $basePath);
}

configure_secure_session();
send_security_headers();

require_once __DIR__ . '/classes/DBConnection.php';
require_once __DIR__ . '/classes/SystemSettings.php';

$db = new DBConnection();
$conn = $db->conn;

if (!function_exists('redirect')) {
    function redirect($url = '')
    {
        if ($url === '') {
            return;
        }
        $target = preg_match('#^https?://#i', $url) ? $url : base_url . ltrim($url, '/');
        if (!headers_sent()) {
            header('Location: ' . $target);
            exit;
        }
        echo '<script>location.href=' . json_encode($target) . ';</script>';
        exit;
    }
}

if (!function_exists('validate_image')) {
    function validate_image($file)
    {
        if (!empty($file)) {
            $ex = explode('?', (string) $file, 2);
            $cleanFile = ltrim(str_replace('\\', '/', $ex[0]), '/');
            $param = isset($ex[1]) && $ex[1] !== '' ? '?' . $ex[1] : '';
            if (strpos($cleanFile, '..') === false && is_file(base_app . $cleanFile)) {
                return base_url . $cleanFile . $param;
            }
        }
        return base_url . 'dist/img/no-image-available.png';
    }
}

if (!function_exists('isMobileDevice')) {
    function isMobileDevice()
    {
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if ($ua === '') {
            return false;
        }
        $patterns = array('/iphone/i', '/ipod/i', '/ipad/i', '/android/i', '/blackberry/i', '/webos/i');
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $ua)) {
                return true;
            }
        }
        return false;
    }
}

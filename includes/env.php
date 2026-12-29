<?php
/**
 * Environment variable loader.
 * Loads .env from project root without overwriting already-set environment
 * variables (e.g. Render dashboard / container env vars).
 * Supports both CLOUDFLARE_* and CF_* variable names.
 */

if (!function_exists('load_dotenv')) {
    function load_dotenv($envPath)
    {
        if (!is_file($envPath) || !is_readable($envPath)) {
            return false;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return false;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0) {
                continue;
            }
            if (strpos($trimmed, 'export ') === 0) {
                $trimmed = trim(substr($trimmed, 7));
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));

            if ($key === '') {
                continue;
            }

            $len = strlen($val);
            if ($len >= 2) {
                $first = $val[0];
                $last = $val[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $val = substr($val, 1, -1);
                }
            }

            // Never overwrite existing environment variables (Render / OS take priority)
            $existing = getenv($key);
            if ($existing !== false && $existing !== '') {
                continue;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                continue;
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                continue;
            }

            putenv($key . '=' . $val);
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
        }

        return true;
    }
}

if (!function_exists('env_get')) {
    function env_get(array $keys, $default = '')
    {
        foreach ($keys as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return (string) $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return (string) $_SERVER[$key];
            }
        }
        return $default;
    }
}

$__projectRoot = dirname(__DIR__);
load_dotenv($__projectRoot . '/.env');

if (!defined('CF_ACCOUNT_ID')) {
    define('CF_ACCOUNT_ID', env_get(array('CLOUDFLARE_ACCOUNT_ID', 'CF_ACCOUNT_ID'), ''));
}
if (!defined('CF_API_TOKEN')) {
    define('CF_API_TOKEN', env_get(array('CLOUDFLARE_API_TOKEN', 'CF_API_TOKEN', 'API_TOKEN'), ''));
}
if (!defined('CF_D1_DATABASE_ID')) {
    define('CF_D1_DATABASE_ID', env_get(array('CLOUDFLARE_D1_DATABASE_ID', 'CF_D1_DATABASE_ID', 'D1_DATABASE_ID'), ''));
}
if (!defined('APP_TIMEZONE')) {
    define('APP_TIMEZONE', env_get(array('APP_TIMEZONE', 'TZ'), 'Asia/Kolkata'));
}

<?php
if (session_status() === PHP_SESSION_NONE) {
    configure_secure_session();
}
$currentScript = isset($_SERVER['SCRIPT_NAME']) ? basename((string) $_SERVER['SCRIPT_NAME']) : '';
$isLoginPage = ($currentScript === 'login.php');

if (!$isLoginPage && !is_authenticated_admin()) {
    header('Location: ' . base_url . 'admin/login.php');
    exit;
}
if ($isLoginPage && is_authenticated_admin()) {
    header('Location: ' . base_url . 'admin/index.php');
    exit;
}

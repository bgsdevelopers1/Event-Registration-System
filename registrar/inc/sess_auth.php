<?php
if (session_status() === PHP_SESSION_NONE) {
    configure_secure_session();
}
if (!is_authenticated_any()) {
    header('Location: ' . base_url . 'portal.php');
    exit;
}

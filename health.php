<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/D1Client.php';

$d1 = new D1Client();

if (!$d1->isConfigured()) {
    http_response_code(503);
    echo json_encode(array(
        'status' => 'error',
        'database' => 'unconfigured',
        'message' => 'Cloudflare D1 environment variables are missing.',
    ));
    exit;
}

if ($d1->ping()) {
    http_response_code(200);
    echo json_encode(array(
        'status' => 'ok',
        'database' => 'connected',
    ));
    exit;
}

http_response_code(503);
echo json_encode(array(
    'status' => 'error',
    'database' => 'disconnected',
    'message' => 'Unable to reach Cloudflare D1 database.',
));
exit;


<?php
/**
 * Cloudflare D1 REST API Client (SQLite over HTTPS).
 * Uses parameterized ? bindings, supports atomic batch(),
 * curl primary transport with TLS file_get_contents fallback, and ping().
 */

class D1Result
{
    /** @var array<int, array<string, mixed>> */
    private $rows = array();
    /** @var int */
    private $cursor = 0;
    /** @var int */
    public $num_rows = 0;
    /** @var int */
    public $insert_id = 0;
    /** @var int */
    public $affected_rows = 0;

    public function __construct(array $rows = array(), array $meta = array())
    {
        $this->rows = array_values($rows);
        $this->num_rows = count($this->rows);
        $this->insert_id = isset($meta['last_row_id']) ? (int) $meta['last_row_id'] : 0;
        $this->affected_rows = isset($meta['changes']) ? (int) $meta['changes'] : 0;
    }

    public function fetch_assoc()
    {
        if ($this->cursor >= $this->num_rows) {
            return null;
        }
        $row = $this->rows[$this->cursor++];
        return is_array($row) ? $row : null;
    }

    public function fetch_array()
    {
        $row = $this->fetch_assoc();
        if ($row === null) {
            return null;
        }
        $combined = $row;
        $i = 0;
        foreach ($row as $v) {
            $combined[$i++] = $v;
        }
        return $combined;
    }

    public function fetch_all()
    {
        return $this->rows;
    }

    public function reset()
    {
        $this->cursor = 0;
    }
}

class D1Client
{
    /** @var string */
    private $accountId;
    /** @var string */
    private $apiToken;
    /** @var string */
    private $databaseId;
    /** @var string */
    private $endpoint;
    /** @var int */
    private $timeout;
    /** @var string */
    public $error = '';
    /** @var int */
    public $insert_id = 0;
    /** @var int */
    public $affected_rows = 0;

    public function __construct($accountId = null, $apiToken = null, $databaseId = null, $timeout = 20)
    {
        if (!defined('CF_ACCOUNT_ID')) {
            require_once __DIR__ . '/env.php';
        }
        $this->accountId = trim((string) ($accountId !== null ? $accountId : CF_ACCOUNT_ID));
        $this->apiToken = trim((string) ($apiToken !== null ? $apiToken : CF_API_TOKEN));
        $this->databaseId = trim((string) ($databaseId !== null ? $databaseId : CF_D1_DATABASE_ID));
        $this->timeout = max(5, (int) $timeout);

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    public function isConfigured()
    {
        return $this->accountId !== '' && $this->apiToken !== '' && $this->databaseId !== '';
    }

    public function query($sql, array $params = array())
    {
        $this->error = '';
        $this->insert_id = 0;
        $this->affected_rows = 0;

        if (!$this->isConfigured()) {
            $this->error = 'Cloudflare D1 credentials are not configured.';
            return false;
        }

        $payload = array('sql' => (string) $sql);
        if (!empty($params)) {
            $payload['params'] = array_values($this->normalizeParams($params));
        }

        $response = $this->request($payload);
        if ($response === false) {
            return false;
        }

        if (empty($response['success'])) {
            $this->error = $this->extractError($response);
            return false;
        }

        $results = isset($response['result']) && is_array($response['result']) ? $response['result'] : array();
        $first = isset($results[0]) && is_array($results[0]) ? $results[0] : array();

        if (isset($first['success']) && !$first['success']) {
            $this->error = isset($first['error']) ? (string) $first['error'] : 'D1 query execution failed.';
            return false;
        }

        $rows = isset($first['results']) && is_array($first['results']) ? $first['results'] : array();
        $meta = isset($first['meta']) && is_array($first['meta']) ? $first['meta'] : array();

        $res = new D1Result($rows, $meta);
        $this->insert_id = $res->insert_id;
        $this->affected_rows = $res->affected_rows;
        return $res;
    }

    public function fetchOne($sql, array $params = array())
    {
        $res = $this->query($sql, $params);
        if ($res === false) {
            return null;
        }
        return $res->fetch_assoc();
    }

    public function fetchAll($sql, array $params = array())
    {
        $res = $this->query($sql, $params);
        if ($res === false) {
            return array();
        }
        return $res->fetch_all();
    }

    public function fetchValue($sql, array $params = array(), $default = null)
    {
        $row = $this->fetchOne($sql, $params);
        if (!$row) {
            return $default;
        }
        $values = array_values($row);
        return array_key_exists(0, $values) ? $values[0] : $default;
    }

    public function batch(array $statements)
    {
        $this->error = '';
        if (!$this->isConfigured()) {
            $this->error = 'Cloudflare D1 credentials are not configured.';
            return false;
        }
        if (empty($statements)) {
            return array();
        }

        $batchPayload = array();
        foreach ($statements as $stmt) {
            if (is_string($stmt)) {
                $sql = trim($stmt);
                if ($sql === '') {
                    continue;
                }
                $batchPayload[] = array('sql' => $sql);
            } elseif (is_array($stmt) && isset($stmt['sql'])) {
                $entry = array('sql' => (string) $stmt['sql']);
                if (!empty($stmt['params']) && is_array($stmt['params'])) {
                    $entry['params'] = array_values($this->normalizeParams($stmt['params']));
                }
                $batchPayload[] = $entry;
            }
        }

        if (empty($batchPayload)) {
            return array();
        }

        $response = $this->request(array('batch' => $batchPayload));
        if ($response === false) {
            $sqls = array();
            $allNoParams = true;
            foreach ($batchPayload as $bp) {
                $sqls[] = rtrim($bp['sql'], ';');
                if (!empty($bp['params'])) {
                    $allNoParams = false;
                }
            }
            if ($allNoParams) {
                $single = $this->request(array('sql' => implode(";\n", $sqls) . ';'));
                if ($single !== false && !empty($single['success'])) {
                    $out = array();
                    $items = isset($single['result']) && is_array($single['result']) ? $single['result'] : array();
                    foreach ($items as $item) {
                        $rows = isset($item['results']) && is_array($item['results']) ? $item['results'] : array();
                        $meta = isset($item['meta']) && is_array($item['meta']) ? $item['meta'] : array();
                        $out[] = new D1Result($rows, $meta);
                    }
                    return $out;
                }
            }
            return false;
        }

        if (empty($response['success'])) {
            $this->error = $this->extractError($response);
            return false;
        }

        $out = array();
        $results = isset($response['result']) && is_array($response['result']) ? $response['result'] : array();
        foreach ($results as $item) {
            $rows = isset($item['results']) && is_array($item['results']) ? $item['results'] : array();
            $meta = isset($item['meta']) && is_array($item['meta']) ? $item['meta'] : array();
            $out[] = new D1Result($rows, $meta);
        }
        return $out;
    }

    public function ping()
    {
        $val = $this->fetchValue('SELECT 1 AS ok', array(), 0);
        return (int) $val === 1;
    }

    public function close()
    {
        return true;
    }

    private function normalizeParams(array $params)
    {
        $normalized = array();
        foreach ($params as $p) {
            if (is_bool($p)) {
                $normalized[] = $p ? 1 : 0;
            } elseif ($p === null || is_int($p) || is_float($p) || is_string($p)) {
                $normalized[] = $p;
            } else {
                $normalized[] = (string) $p;
            }
        }
        return $normalized;
    }

    private function request(array $payload)
    {
        $body = json_encode($payload);
        if ($body === false) {
            $this->error = 'Failed to encode D1 request payload as JSON.';
            return false;
        }

        $headers = array(
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
            'Accept: application/json',
        );

        $raw = false;
        $httpCode = 0;

        if (function_exists('curl_init')) {
            $ch = curl_init($this->endpoint);
            if ($ch !== false) {
                curl_setopt_array($ch, array(
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => $body,
                    CURLOPT_HTTPHEADER => $headers,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_TIMEOUT => $this->timeout,
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_SSL_VERIFYHOST => 2,
                ));
                $raw = curl_exec($ch);
                $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                curl_close($ch);

                if ($raw === false) {
                    $this->error = 'D1 cURL error: ' . $curlErr;
                }
            }
        }

        if ($raw === false) {
            $context = stream_context_create(array(
                'http' => array(
                    'method' => 'POST',
                    'header' => implode("\r\n", $headers) . "\r\n",
                    'content' => $body,
                    'timeout' => $this->timeout,
                    'ignore_errors' => true,
                ),
                'ssl' => array(
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ),
            ));
            $raw = @file_get_contents($this->endpoint, false, $context);
            if ($raw === false) {
                if ($this->error === '') {
                    $lastErr = error_get_last();
                    $this->error = 'D1 HTTPS stream error: ' . ($lastErr ? $lastErr['message'] : 'unknown');
                }
                return false;
            }
            if (isset($http_response_header) && is_array($http_response_header)) {
                foreach ($http_response_header as $hdr) {
                    if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $hdr, $m)) {
                        $httpCode = (int) $m[1];
                    }
                }
            }
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            $this->error = 'Invalid JSON response from D1 API (HTTP ' . $httpCode . ').';
            return false;
        }

        if ($httpCode >= 400 && empty($decoded['success'])) {
            $this->error = $this->extractError($decoded, $httpCode);
            return false;
        }

        return $decoded;
    }

    private function extractError(array $decoded, $httpCode = 0)
    {
        $parts = array();
        if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
            foreach ($decoded['errors'] as $err) {
                if (is_array($err) && isset($err['message'])) {
                    $parts[] = (string) $err['message'];
                } elseif (is_string($err)) {
                    $parts[] = $err;
                }
            }
        }
        if (empty($parts) && !empty($decoded['messages']) && is_array($decoded['messages'])) {
            foreach ($decoded['messages'] as $msg) {
                if (is_array($msg) && isset($msg['message'])) {
                    $parts[] = (string) $msg['message'];
                }
            }
        }
        if (!empty($parts)) {
            return implode('; ', $parts);
        }
        return 'Cloudflare D1 request failed' . ($httpCode ? ' (HTTP ' . $httpCode . ')' : '') . '.';
    }
}

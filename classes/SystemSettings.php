<?php
if (!class_exists('DBConnection')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once __DIR__ . '/DBConnection.php';
}

class SystemSettings extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_connection()
    {
        return $this->conn;
    }

    public function load_system_info()
    {
        $rows = $this->conn->fetchAll('SELECT meta_field, meta_value FROM system_info');
        if (!isset($_SESSION['system_info']) || !is_array($_SESSION['system_info'])) {
            $_SESSION['system_info'] = array();
        }
        foreach ($rows as $row) {
            if (isset($row['meta_field'])) {
                $_SESSION['system_info'][$row['meta_field']] = isset($row['meta_value']) ? $row['meta_value'] : '';
            }
        }
    }

    public function update_system_info()
    {
        $_SESSION['system_info'] = array();
        $this->load_system_info();
        return true;
    }

    public function update_settings_info()
    {
        require_admin_json();

        $allowedFields = array('name', 'short_name', 'address', 'contact', 'email', 'fb_page');
        $statements = array();
        foreach ($allowedFields as $key) {
            if (!array_key_exists($key, $_POST)) {
                continue;
            }
            $statements[] = array(
                'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                'params' => array($key, trim((string) $_POST[$key])),
            );
        }

        if (!empty($statements)) {
            if ($this->conn->batch($statements) === false) {
                return '0';
            }
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $ext = (isset($_FILES['img']['type']) && $_FILES['img']['type'] === 'image/png') ? 'png' : 'jpg';
            $fname = 'uploads/logo_' . time() . '.' . $ext;
            $upload = validate_uploaded_image($_FILES['img'], base_app . $fname);
            if ($upload['ok']) {
                $oldLogo = $this->info('logo');
                $this->conn->query(
                    'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                    array('logo', $fname)
                );
                if ($oldLogo && strpos($oldLogo, 'uploads/logo_') === 0 && $oldLogo !== $fname) {
                    $oldPath = base_app . ltrim($oldLogo, '/');
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
            }
        }

        $this->update_system_info();
        $this->set_flashdata('success', 'System Info Successfully Updated.');
        return '1';
    }

    public function set_userdata($field = '', $value = '')
    {
        if ($field !== '' && $value !== null && $field !== 'password') {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    public function userdata($field = '')
    {
        if ($field !== '') {
            return isset($_SESSION['userdata'][$field]) ? $_SESSION['userdata'][$field] : null;
        }
        return false;
    }

    public function set_flashdata($flash = '', $value = '')
    {
        if ($flash !== '' && $value !== '') {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    public function chk_flashdata($flash = '')
    {
        return isset($_SESSION['flashdata'][$flash]);
    }

    public function flashdata($flash = '')
    {
        if ($flash !== '' && isset($_SESSION['flashdata'][$flash])) {
            $_tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $_tmp;
        }
        return false;
    }

    public function sess_des()
    {
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        return true;
    }

    public function info($field = '')
    {
        if ($field !== '' && isset($_SESSION['system_info'][$field])) {
            return $_SESSION['system_info'][$field];
        }
        return false;
    }

    public function set_info($field = '', $value = '')
    {
        if ($field !== '') {
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
    $action = isset($_GET['f']) ? strtolower((string) $_GET['f']) : 'none';
    switch ($action) {
        case 'update_settings':
            echo $_settings->update_settings_info();
            break;
        default:
            http_response_code(404);
            break;
    }
}

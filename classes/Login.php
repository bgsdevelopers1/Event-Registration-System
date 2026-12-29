<?php
require_once dirname(__DIR__) . '/config.php';

class Login extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    public function index()
    {
        http_response_code(403);
        echo '<h1>Access Denied</h1> <a href="' . e(base_url) . '">Go Back.</a>';
    }

    private function authenticate($requireAdmin = false)
    {
        header('Content-Type: application/json; charset=utf-8');
        $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';

        if ($username === '' || $password === '') {
            return json_encode(array('status' => 'incorrect'));
        }

        if ($requireAdmin) {
            $user = $this->conn->fetchOne(
                'SELECT id, firstname, lastname, username, password, avatar, type FROM users WHERE username = ? AND type = 1 LIMIT 1',
                array($username)
            );
        } else {
            $user = $this->conn->fetchOne(
                'SELECT id, firstname, lastname, username, password, avatar, type FROM users WHERE username = ? LIMIT 1',
                array($username)
            );
        }

        if (!$user || !isset($user['password']) || !password_verify($password, (string) $user['password'])) {
            return json_encode(array('status' => 'incorrect'));
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['userdata'] = array();
        foreach ($user as $k => $v) {
            if ($k !== 'password') {
                $this->settings->set_userdata($k, $v);
            }
        }
        $this->settings->set_userdata('login_type', $requireAdmin ? 1 : 2);

        $this->conn->query(
            "UPDATE users SET last_login = datetime('now') WHERE id = ?",
            array((int) $user['id'])
        );

        return json_encode(array('status' => 'success'));
    }

    public function login()
    {
        return $this->authenticate(true);
    }

    public function rlogin()
    {
        return $this->authenticate(false);
    }

    public function logout()
    {
        $this->settings->sess_des();
        redirect('admin/login.php');
    }

    public function rlogout()
    {
        $this->settings->sess_des();
        redirect('portal.php');
    }
}

$action = isset($_GET['f']) ? strtolower((string) $_GET['f']) : 'none';
$auth = new Login();
switch ($action) {
    case 'login':
        echo $auth->login();
        break;
    case 'rlogin':
        echo $auth->rlogin();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'rlogout':
        $auth->rlogout();
        break;
    default:
        $auth->index();
        break;
}

<?php
require_once dirname(__DIR__) . '/config.php';

class Users extends DBConnection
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

    public function save_users()
    {
        require_any_json();

        $currentUserId = (int) $this->settings->userdata('id');
        $isAdmin = is_authenticated_admin();
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;

        if (!$isAdmin && $id !== $currentUserId) {
            http_response_code(403);
            return '2';
        }

        $firstname = isset($_POST['firstname']) ? trim((string) $_POST['firstname']) : '';
        $lastname = isset($_POST['lastname']) ? trim((string) $_POST['lastname']) : '';
        $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $preset = isset($_POST['preset']) && $_POST['preset'] === 'on';

        if ($firstname === '' || $lastname === '' || $username === '') {
            return '2';
        }

        if ($isAdmin && isset($_POST['type'])) {
            $type = (int) $_POST['type'] === 1 ? 1 : 2;
        } elseif ($id > 0) {
            $existingType = $this->conn->fetchValue('SELECT type FROM users WHERE id = ?', array($id), 2);
            $type = (int) $existingType === 1 ? 1 : 2;
        } else {
            $type = 2;
        }

        if ($id > 0) {
            $dup = $this->conn->fetchValue('SELECT COUNT(*) FROM users WHERE username = ? AND id != ?', array($username, $id), 0);
        } else {
            $dup = $this->conn->fetchValue('SELECT COUNT(*) FROM users WHERE username = ?', array($username), 0);
        }
        if ((int) $dup > 0) {
            return '3';
        }

        // Determine password hash update
        $newHash = null;
        if ($password !== '') {
            $newHash = password_hash($password, PASSWORD_BCRYPT);
        } elseif ($id === 0 || $preset) {
            $defaultPwd = strtolower(substr($firstname, 0, 1) . $lastname);
            $newHash = password_hash($defaultPwd, PASSWORD_BCRYPT);
        }

        if ($id === 0) {
            $qry = $this->conn->query(
                "INSERT INTO users (firstname, lastname, username, password, type, date_added, date_updated) VALUES (?, ?, ?, ?, ?, datetime('now'), datetime('now'))",
                array($firstname, $lastname, $username, $newHash, $type)
            );
            if ($qry === false) {
                return '2';
            }
            $id = $this->conn->insert_id;
            $this->settings->set_flashdata('success', 'User Details successfully saved.');
        } else {
            if ($newHash !== null) {
                $qry = $this->conn->query(
                    "UPDATE users SET firstname = ?, lastname = ?, username = ?, password = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                    array($firstname, $lastname, $username, $newHash, $type, $id)
                );
            } else {
                $qry = $this->conn->query(
                    "UPDATE users SET firstname = ?, lastname = ?, username = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                    array($firstname, $lastname, $username, $type, $id)
                );
            }
            if ($qry === false) {
                return '2';
            }
            $this->settings->set_flashdata('success', 'User Details successfully updated.');

            // Only update session userdata when editing the currently logged-in user!
            if ($id === $currentUserId) {
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
                $this->settings->set_userdata('type', $type);
            }
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $ext = (isset($_FILES['img']['type']) && $_FILES['img']['type'] === 'image/png') ? 'png' : 'jpg';
            $fname = 'uploads/avatar_' . $id . '_' . time() . '.' . $ext;
            $upload = validate_uploaded_image($_FILES['img'], base_app . $fname);
            if ($upload['ok']) {
                $oldAvatar = $this->conn->fetchValue('SELECT avatar FROM users WHERE id = ?', array($id), '');
                $this->conn->query(
                    "UPDATE users SET avatar = ?, date_updated = datetime('now') WHERE id = ?",
                    array($fname, $id)
                );
                if (!empty($oldAvatar) && strpos($oldAvatar, 'uploads/avatar_') === 0 && $oldAvatar !== $fname) {
                    $oldPath = base_app . ltrim($oldAvatar, '/');
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                if ($id === $currentUserId) {
                    $this->settings->set_userdata('avatar', $fname);
                }
            }
        }

        return '1';
    }

    public function delete_users()
    {
        require_admin_json();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $currentUserId = (int) $this->settings->userdata('id');

        if ($id <= 1 || $id === $currentUserId) {
            return '0';
        }

        $avatar = $this->conn->fetchValue('SELECT avatar FROM users WHERE id = ?', array($id), '');
        $del = $this->conn->query('DELETE FROM users WHERE id = ?', array($id));
        if ($del !== false) {
            if (!empty($avatar) && strpos($avatar, 'uploads/avatar_') === 0 && is_file(base_app . $avatar)) {
                @unlink(base_app . $avatar);
            }
            $this->settings->set_flashdata('success', 'User Details successfully deleted.');
            return '1';
        }
        return '0';
    }
}

$users = new Users();
$action = isset($_GET['f']) ? strtolower((string) $_GET['f']) : 'none';
switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        echo $users->delete_users();
        break;
    default:
        http_response_code(404);
        break;
}

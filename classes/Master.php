<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/libs/phpqrcode/qrlib.php';

class Master extends DBConnection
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

    private function jsonResponse(array $resp, $httpCode = 200)
    {
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($resp);
    }

    public function save_event()
    {
        require_admin_json();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $title = isset($_POST['title']) ? trim((string) $_POST['title']) : '';
        $venue = isset($_POST['venue']) ? trim((string) $_POST['venue']) : '';
        $description = isset($_POST['description']) ? trim((string) $_POST['description']) : '';
        $dtStart = isset($_POST['datetime_start']) ? normalize_datetime_sql($_POST['datetime_start']) : false;
        $dtEnd = isset($_POST['datetime_end']) ? normalize_datetime_sql($_POST['datetime_end']) : false;
        $userId = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
        $limitReg = isset($_POST['limit_registration']) && (int) $_POST['limit_registration'] === 1 ? 1 : 0;
        $limitTime = $limitReg === 1 && isset($_POST['limit_time']) ? max(0, (float) $_POST['limit_time']) : 0;

        if ($title === '' || $venue === '' || $description === '' || $dtStart === false || $dtEnd === false || $userId <= 0) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'All required fields must be filled with valid values.'));
        }
        if ($dtEnd <= $dtStart) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Event end time must be after start time.'));
        }

        if ($id > 0) {
            $dup = $this->conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE title = ? AND id != ?', array($title, $id), 0);
        } else {
            $dup = $this->conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE title = ?', array($title), 0);
        }
        if ((int) $dup > 0) {
            return $this->jsonResponse(array('status' => 'duplicate', 'msg' => 'Event title already exists.'));
        }

        if ($id === 0) {
            $save = $this->conn->query(
                "INSERT INTO event_list (title, description, venue, limit_registration, datetime_start, datetime_end, limit_time, user_id, date_created, date_update) VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))",
                array($title, $description, $venue, $limitReg, $dtStart, $dtEnd, $limitTime, $userId)
            );
        } else {
            $save = $this->conn->query(
                "UPDATE event_list SET title = ?, description = ?, venue = ?, limit_registration = ?, datetime_start = ?, datetime_end = ?, limit_time = ?, user_id = ?, date_update = datetime('now') WHERE id = ?",
                array($title, $description, $venue, $limitReg, $dtStart, $dtEnd, $limitTime, $userId, $id)
            );
        }

        if ($save !== false) {
            $rid = $id > 0 ? $id : $this->conn->insert_id;
            $this->settings->set_flashdata('success', 'Event Successfully Saved.');
            return $this->jsonResponse(array('status' => 'success', 'id' => $rid));
        }

        return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Failed to save event.'));
    }

    public function delete_event()
    {
        require_admin_json();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Invalid event ID.'));
        }

        $del = $this->conn->query('DELETE FROM event_list WHERE id = ?', array($id));
        if ($del !== false) {
            $this->settings->set_flashdata('success', 'Event Successfully Deleted.');
            return $this->jsonResponse(array('status' => 'success'));
        }
        return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Failed to delete event.'));
    }

    public function save_audience()
    {
        require_admin_json();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $eventId = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;
        $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
        $contact = isset($_POST['contact']) ? trim((string) $_POST['contact']) : '';
        $remarks = isset($_POST['remarks']) ? trim((string) $_POST['remarks']) : '';

        if ($eventId <= 0 || $name === '' || $email === '' || $contact === '') {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'All required fields must be filled.'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Please enter a valid email address.'));
        }

        $eventExists = $this->conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE id = ?', array($eventId), 0);
        if ((int) $eventExists === 0) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Selected event does not exist.'));
        }

        if ($id === 0) {
            $save = $this->conn->query(
                "INSERT INTO event_audience (event_id, name, contact, email, remarks, status, date_created, date_updated) VALUES (?, ?, ?, ?, ?, 0, datetime('now'), datetime('now'))",
                array($eventId, $name, $contact, $email, $remarks)
            );
        } else {
            $save = $this->conn->query(
                "UPDATE event_audience SET event_id = ?, name = ?, contact = ?, email = ?, remarks = ?, date_updated = datetime('now') WHERE id = ?",
                array($eventId, $name, $contact, $email, $remarks, $id)
            );
        }

        if ($save !== false) {
            $rid = $id > 0 ? $id : $this->conn->insert_id;
            $code = md5((string) $rid);
            $tempDir = base_app . 'temp/';
            if (!is_dir($tempDir)) {
                @mkdir($tempDir, 0775, true);
            }
            if (!is_file($tempDir . $code . '.png') && function_exists('imagecreate')) {
                @QRcode::png($code, $tempDir . $code . '.png', QR_ECLEVEL_L, 5);
            }
            $this->settings->set_flashdata('success', 'Event Guest Successfully Saved.');
            return $this->jsonResponse(array('status' => 'success', 'id' => $rid, 'qr_code' => $code));
        }

        return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Failed to save guest.'));
    }

    public function delete_audience()
    {
        require_admin_json();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Invalid guest ID.'));
        }

        $del = $this->conn->query('DELETE FROM event_audience WHERE id = ?', array($id));
        if ($del !== false) {
            $qrFile = base_app . 'temp/' . md5((string) $id) . '.png';
            if (is_file($qrFile)) {
                @unlink($qrFile);
            }
            $this->settings->set_flashdata('success', 'Event Guest Successfully Deleted.');
            return $this->jsonResponse(array('status' => 'success'));
        }
        return $this->jsonResponse(array('status' => 'failed', 'msg' => 'Failed to delete guest.'));
    }

    public function load_registration()
    {
        require_any_json();

        $eventId = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;
        $lastId = isset($_POST['last_id']) ? (int) $_POST['last_id'] : 0;

        if ($eventId <= 0) {
            return $this->jsonResponse(array());
        }

        // If Registrar (not Admin), enforce assignment to this event
        if (!is_authenticated_admin()) {
            $ownerId = $this->conn->fetchValue('SELECT user_id FROM event_list WHERE id = ?', array($eventId), 0);
            if ((int) $ownerId !== (int) $this->settings->userdata('id')) {
                return $this->jsonResponse(array(), 403);
            }
        }

        $rows = $this->conn->fetchAll(
            'SELECT a.id, a.name, a.contact, a.email, a.remarks, r.id AS rid, r.date_created AS rdate
             FROM registration_history r
             INNER JOIN event_audience a ON a.id = r.audience_id
             WHERE r.event_id = ? AND r.id > ?
             ORDER BY r.id ASC',
            array($eventId, $lastId)
        );

        foreach ($rows as &$row) {
            $row['rdate'] = date('M d, Y h:i A', strtotime($row['rdate']));
        }
        return $this->jsonResponse($rows);
    }

    public function register()
    {
        require_any_json();

        $audienceHash = isset($_POST['audience_id']) ? strtolower(trim((string) $_POST['audience_id'])) : '';
        $eventHash = isset($_POST['event_id']) ? strtolower(trim((string) $_POST['event_id'])) : '';

        if ($audienceHash === '' || $eventHash === '') {
            return $this->jsonResponse(array('status' => 2, 'msg' => 'Missing QR code or event identifier.'));
        }

        // SQLite has no built-in MD5() function, so match md5(id) safely in PHP
        $events = $this->conn->fetchAll('SELECT id, user_id, limit_registration, datetime_end, limit_time FROM event_list');
        $matchedEvent = null;
        foreach ($events as $ev) {
            if (md5((string) $ev['id']) === $eventHash) {
                $matchedEvent = $ev;
                break;
            }
        }
        if (!$matchedEvent) {
            return $this->jsonResponse(array('status' => 2, 'msg' => 'Event not found.'));
        }

        $eventId = (int) $matchedEvent['id'];
        if (!is_authenticated_admin() && (int) $matchedEvent['user_id'] !== (int) $this->settings->userdata('id')) {
            return $this->jsonResponse(array('status' => 2, 'msg' => 'Not authorized for this event.'), 403);
        }

        // Optional cut-off check if limit_registration is enabled
        if ((int) $matchedEvent['limit_registration'] === 1) {
            $cutoffTs = strtotime($matchedEvent['datetime_end'] . ' +' . (int) $matchedEvent['limit_time'] . ' minutes');
            if ($cutoffTs !== false && time() > $cutoffTs) {
                return $this->jsonResponse(array('status' => 4, 'msg' => 'Registration cut-off time has passed.'));
            }
        }

        $audienceRows = $this->conn->fetchAll('SELECT id, name FROM event_audience WHERE event_id = ?', array($eventId));
        $matchedAudience = null;
        foreach ($audienceRows as $aud) {
            if (md5((string) $aud['id']) === $audienceHash) {
                $matchedAudience = $aud;
                break;
            }
        }

        if (!$matchedAudience) {
            return $this->jsonResponse(array('status' => 2));
        }

        $audienceId = (int) $matchedAudience['id'];
        $exists = $this->conn->fetchValue(
            'SELECT COUNT(*) FROM registration_history WHERE event_id = ? AND audience_id = ?',
            array($eventId, $audienceId),
            0
        );
        if ((int) $exists > 0) {
            return $this->jsonResponse(array('status' => 3, 'name' => $matchedAudience['name']));
        }

        $ins = $this->conn->query(
            "INSERT INTO registration_history (event_id, audience_id, user_id, date_created) VALUES (?, ?, ?, datetime('now'))",
            array($eventId, $audienceId, (int) $this->settings->userdata('id'))
        );

        if ($ins !== false) {
            return $this->jsonResponse(array('status' => 1, 'name' => $matchedAudience['name']));
        }
        return $this->jsonResponse(array('status' => 2));
    }
}

$main = new Master();
$action = isset($_GET['f']) ? strtolower((string) $_GET['f']) : 'none';
switch ($action) {
    case 'save_event':
        echo $main->save_event();
        break;
    case 'delete_event':
        echo $main->delete_event();
        break;
    case 'save_audience':
        echo $main->save_audience();
        break;
    case 'delete_audience':
        echo $main->delete_audience();
        break;
    case 'load_registration':
        echo $main->load_registration();
        break;
    case 'register':
        echo $main->register();
        break;
    default:
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('status' => 'failed', 'msg' => 'Invalid action.'));
        break;
}

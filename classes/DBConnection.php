<?php
require_once __DIR__ . '/../includes/env.php';
require_once __DIR__ . '/../includes/D1Client.php';

class DBConnection
{
    /** @var D1Client */
    public $conn;

    public function __construct()
    {
        if (!isset($this->conn)) {
            $this->conn = new D1Client();
        }
    }

    public function __destruct()
    {
        if (isset($this->conn) && is_object($this->conn) && method_exists($this->conn, 'close')) {
            $this->conn->close();
        }
    }
}

<?php
require_once(__DIR__ . '/database/Connection.php');

class Model {
    protected $conn;

    public function __construct()
    {
        $db = new Connection();
        $this->conn = $db->getConnection();
    }
}


?>
<?php 

class Connection {

    private $db;

    public function __construct()
    {
        require_once __DIR__ . '/../../config/database.php';

        $this->db = new mysqli(
            $db_params['host'],
            $db_params['username'],
            $db_params['password'],
            $db_params['dbname'],
            3307
        );

        if ($this->db->connect_error) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }

    public function getConnection()
    {
        return $this->db;
    }
}
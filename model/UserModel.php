<?php 
require_once(__DIR__ . '/../core/Model.php');

class UserModel extends Model {
    public function getUsers()
    {
        $result = $this->conn->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getUserById($id)
    {
        $id = (int)$id;
        $result = $this->conn->query("SELECT * FROM users WHERE id = $id");
        return $result->fetch_assoc();
    }
}

?>
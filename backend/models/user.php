<?php

require_once '../config/database.php';

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT 
            u.userID, 
            u.role, 
            FROM tbl_user u
            INNER JOIN tbl_username us ON u.userID = us.userID
            INNER JOIN tbl_password p ON u.userID = p.userID
            WHERE us.username = ? AND p.password = ?
        ");

        $stmt->bind_param("ss", $username, $password);

        if (!$stmt->execute()) {
            throw new Exception("Failed to connect to database");
        }

        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            return false;
        }

        $stmt->bind_result($userID, $role);
        $stmt->fetch();

        return ['userID' => $userID, 'role' => $role];
    }
}
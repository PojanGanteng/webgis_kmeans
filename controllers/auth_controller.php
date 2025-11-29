<?php
require_once __DIR__ . '/../config/database.php';

class AuthController {

    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->conn;
    }

    public function login($username, $password) {

        $username = pg_escape_string($username);

        $sql = "SELECT * FROM tbl_users WHERE username = '$username' LIMIT 1";


        $res = pg_query($this->conn, $sql);
        $user = pg_fetch_assoc($res);

        if (!$user) return false;
        
        // verifikasi tanpa hash
        if ($password === $user['password']) {
         return $user;
        }

        return false;
    }
}

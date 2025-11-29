<?php

class Database {
    public $conn;

    public function __construct() {

        $host = "localhost";
        $port = "5432";
        $dbname = "kmeans_webgis";
        $user = "postgres";
        $password = "akutamvan2003";   // sesuai database kamu

        $this->conn = pg_connect("
            host=$host
            port=$port
            dbname=$dbname
            user=$user
            password=$password
        ");
        

        if (!$this->conn) {
            die("Koneksi database gagal");
        }
    }
}

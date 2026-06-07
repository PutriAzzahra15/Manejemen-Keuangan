<?php

class Koneksi {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "db_keuangan";
    protected $db;

    public function __construct() {
        try {
            // Menggunakan PDO (PHP Data Objects) untuk koneksi database yang aman
            $this->db = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->database, $this->username, $this->password);
            // Mengatur mode error PDO ke Exception
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Method untuk mengambil objek koneksi
    public function getKoneksi() {
        return $this->db;
    }
}

?>
<?php
// Konfigurasi dan class Database
class Database {
    private $host = 'localhost';
    private $db_name = 'mobile_db';
    private $username = 'root';
    private $password = ''; // Kosongkan jika XAMPP default tanpa password
    public $conn;
    // Dapatkan koneksi database
    public function getConnection() {
    $this->conn = null;
    try {
        $this->conn = new PDO(
        "mysql:host={$this->host};dbname={$this->db_name}",
        $this->username,
        $this->password
    );
    // Set mode error PDO ke Exception
    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan error
    die("ERROR: Could not connect. " . $e->getMessage());
    }
    return $this->conn;
    }
}
?>
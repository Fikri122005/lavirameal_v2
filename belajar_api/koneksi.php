
<?php 
// koneksi.php 
$host = 'localhost'; 
$db = 'pos_barang'; 
$user = 'root'; // Ganti dengan username database Anda 
$pass = ''; // Ganti dengan password database Anda 
$charset = 'utf8mb4'; 
$dsn = "mysql:host=$host;dbname=$db;charset=$charset"; 
$options = [ 
 PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
 PDO::ATTR_EMULATE_PREPARES => false, 
]; 
try { 
 $pdo = new PDO($dsn, $user, $pass, $options); 
} catch (\PDOException $e) { 
 // Jika koneksi gagal, tampilkan pesan error (dalam produksi, sebaiknya log error saja)  throw new \PDOException($e->getMessage(), (int)$e->getCode()); 
}


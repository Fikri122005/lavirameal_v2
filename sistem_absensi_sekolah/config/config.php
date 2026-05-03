<?php
// Konfigurasi umum aplikasi
define('BASE_URL', 'http://localhost/sistem_absensi_sekolah/');
define('APP_NAME', 'Sistem Absensi Sekolah');

// Start session early
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/* =======================================================================
   CHECK APAKAH DATABASE SUDAH TERINSTALL
   ======================================================================= */
function isDatabaseInstalled() {
    $installed_file = __DIR__ . '/../.installed';
    
    // Check file marker terlebih dahulu (lebih cepat)
    if (file_exists($installed_file)) {
        // Double check dengan koneksi database
        try {
            $host = 'localhost';
            $db_name = 'sistem_absensi_sekolah';
            $username = 'root';
            $password = '';
            
            $test_pdo = new PDO(
                "mysql:host=$host;dbname=$db_name",
                $username,
                $password
            );
            $test_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Test query untuk memastikan tabel ada
            $stmt = $test_pdo->query("SELECT 1 FROM `user` LIMIT 1");
            return true;
        } catch (PDOException $e) {
            // Database tidak ada atau tabel belum ada, hapus marker
            @unlink($installed_file);
            return false;
        }
    }
    
    return false;
}

/* =======================================================================
   AUTO-REDIRECT KE INSTALL JIKA BELUM TERINSTALL
   ======================================================================= */
$current_file = basename($_SERVER['PHP_SELF']);
if ($current_file !== 'install.php' && $current_file !== 'install') {
    if (!isDatabaseInstalled()) {
        // Redirect ke halaman install
        header('Location: ' . BASE_URL . 'install.php');
        exit();
    }
}

/* =======================================================================
   KONFIGURASI PDO (DITAMBAHKAN)
   ======================================================================= */
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=sistem_absensi_sekolah',
        'root',
        ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika masih error setelah check, redirect ke install
    if ($current_file !== 'install.php' && $current_file !== 'install') {
        header('Location: ' . BASE_URL . 'install.php?error=' . urlencode($e->getMessage()));
        exit();
    }
    // Jika sudah di install.php, biarkan error ditampilkan di sana
}


  
/* ======================================================================= */

// Autoload (look in project folders)
spl_autoload_register(function ($class_name) {
    $directories = [
        __DIR__ . '/../models/',
        __DIR__ . '/../classes/',
        __DIR__ . '/../controllers/'
    ];
    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Include database connection class
require_once __DIR__ . '/database.php';

// Include shared helpers (flash, render helpers)
require_once __DIR__ . '/helpers.php';

/* Session class & helpers tetap */
class Session {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    public static function set($key, $value) { $_SESSION[$key] = $value; }
    public static function get($key) { return $_SESSION[$key] ?? null; }
    public static function isLogin() { return isset($_SESSION['user_id']) && isset($_SESSION['user_role']); }
    public static function destroy() { session_destroy(); }
}

function isLoggedIn() { return Session::isLogin(); }
function requireLogin() { if (!isLoggedIn()) { header('Location: ' . BASE_URL . 'login.php'); exit(); } }
function requireRole($allowedRoles) {
    if (!isLoggedIn()) { header('Location: ' . BASE_URL . 'login.php'); exit(); }
    $role = $_SESSION['user_role'] ?? '';
    if (!in_array($role, (array)$allowedRoles)) {
        header('Location: ' . BASE_URL . 'unauthorized.php');
        exit();
    }
}
function sanitizeInput($data) { return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8'); }
function formatCurrency($amount) { return 'Rp ' . number_format($amount, 0, ',', '.'); }

function hasRole($role) {
    if (!isLoggedIn()) return false;
    $current = $_SESSION['user_role'] ?? $_SESSION['role'] ?? '';
    if (is_array($role)) return in_array($current, $role);
    return $current === $role;
}
?>

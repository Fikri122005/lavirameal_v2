<?php
// Script instalasi database untuk Sistem Absensi Sekolah
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi database
$host = 'localhost';
$db_name = 'sistem_absensi_sekolah';
$username = 'root';
$password = '';

// Check apakah ada error dari redirect
$error_msg = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi Database - Sistem Absensi Sekolah</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .install-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 700px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2rem;
        }
        .error-box {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .success-box {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-box {
            background: #eef;
            border: 1px solid #ccf;
            color: #33c;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .warning-box {
            background: #ffd;
            border: 1px solid #ffc;
            color: #c93;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        p { margin: 10px 0; line-height: 1.6; }
        ul { margin: 10px 0 10px 30px; }
        a {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px 5px 0 0;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        a:hover { transform: translateY(-2px); }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        hr { margin: 30px 0; border: none; border-top: 1px solid #ddd; }
        small { color: #666; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="install-container">
        <h1>📦 Instalasi Database</h1>
        <h2 style="text-align: center; color: #666; font-size: 1.2rem; margin-bottom: 30px;">Sistem Absensi Sekolah</h2>
        
        <?php if ($error_msg): ?>
            <div class="error-box">
                <strong>⚠️ Error terdeteksi:</strong><br>
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

<?php
try {
    // Koneksi tanpa database (untuk membuat database)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div class='success-box'><p>✅ Koneksi ke MySQL berhasil!</p></div>";
    
    // Drop + recreate database to ensure a clean import (safe for fresh installs)
    $pdo->exec("DROP DATABASE IF EXISTS `$db_name`");
    $pdo->exec("CREATE DATABASE `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='success-box'><p>✅ Database '$db_name' berhasil dibuat!</p></div>";
    
    // Pilih database
    $pdo->exec("USE `$db_name`");
    
    // Prefer cleaned schema if present (avoids FK/duplicate issues)
    $cleanPath = __DIR__ . '/database/schema_clean.sql';
    $defaultPath = __DIR__ . '/database/schema.sql';
    $schema_file = file_exists($cleanPath) ? $cleanPath : $defaultPath;
    if (!file_exists($schema_file)) {
        throw new Exception('Schema file not found: ' . $schema_file);
    }
    echo "<div class='info-box'><p>📄 Menggunakan file schema: <strong>" . htmlspecialchars(basename($schema_file)) . "</strong></p></div>";
    // Baca dan eksekusi schema SQL
    $schema = file_get_contents($schema_file);

    // sanitize schema text: remove code fences and long dashed separator lines that break naive exec
    $schema = preg_replace('/^```.*$/m', '', $schema);
    $schema = preg_replace('/^[-]{3,}\s*$/m', '', $schema);

    // Disable FK checks while importing to avoid ordering issues
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');

    // Split per statement (simple splitter) and execute each
    $statements = explode(';', $schema);
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Report warnings but continue (common when re-running installs)
                echo "<div class='warning-box'><p>⚠️ Warning: " . htmlspecialchars($e->getMessage()) . "</p></div>";
            }
        }
    }

    // Re-enable FK checks
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    
    echo "<div class='success-box'><p>✅ Schema database berhasil diimport!</p></div>";
    
    // Test koneksi dengan database yang baru
    $test_pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $test_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Update password dengan hash yang benar untuk setiap user default
    // Generate hash untuk password default: admin, siswa, guru
    $adminHash = password_hash('admin', PASSWORD_DEFAULT);
    $siswaHash = password_hash('siswa', PASSWORD_DEFAULT);
    $guruHash = password_hash('guru', PASSWORD_DEFAULT);
    
    // Update password untuk user admin
    $updateAdmin = $test_pdo->prepare("UPDATE `user` SET `password` = :hash WHERE `username` = 'admin'");
    $updateAdmin->execute([':hash' => $adminHash]);
    
    // Update password untuk user siswa
    $updateSiswa = $test_pdo->prepare("UPDATE `user` SET `password` = :hash WHERE `username` = 'siswa'");
    $updateSiswa->execute([':hash' => $siswaHash]);
    
    // Update password untuk user guru
    $updateGuru = $test_pdo->prepare("UPDATE `user` SET `password` = :hash WHERE `username` = 'guru'");
    $updateGuru->execute([':hash' => $guruHash]);
    
    echo "<div class='info-box'><p>🔐 Password default berhasil di-hash dengan aman!</p></div>";
    
    // Test query (use `user` table from schema)
    $stmt = $test_pdo->query("SELECT COUNT(*) as count FROM `user`");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<div class='success-box'>";
    echo "<p>✅ Test koneksi ke database berhasil!</p>";
    echo "<p>✅ Jumlah user default: " . $result['count'] . "</p>";
    echo "</div>";

    // Buat file marker untuk menandai instalasi sudah selesai
    $installed_file = __DIR__ . '/.installed';
    file_put_contents($installed_file, date('Y-m-d H:i:s'));
    echo "<div class='success-box'><p>✅ File marker instalasi berhasil dibuat!</p></div>";

    echo "<div style='background: #f0f9ff; border: 2px solid #007bff; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h2 style='color: #007bff; margin-bottom: 15px;'>🎉 Instalasi Berhasil!</h2>";
    echo "<p style='font-weight: 600; margin-bottom: 10px;'>Akun default untuk login:</p>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> username: admin, password: admin</li>";
    echo "<li><strong>Siswa:</strong> username: siswa, password: siswa</li>";
    echo "<li><strong>Guru:</strong> username: guru, password: guru</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='text-align: center; margin-top: 30px;'>";
    echo "<a href='login.php' class='btn-primary'>🚀 Mulai Menggunakan Aplikasi</a>";
    echo "<a href='index.php' class='btn-success'>🏠 Ke Halaman Utama</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error-box'>";
    echo "<p><strong>❌ Error: " . htmlspecialchars($e->getMessage()) . "</strong></p>";
    echo "<p style='margin-top: 15px;'><strong>Troubleshooting:</strong></p>";
    echo "<ul>";
    echo "<li>Pastikan MySQL service sudah running (XAMPP Control Panel)</li>";
    echo "<li>Check username dan password di file install.php</li>";
    echo "<li>Pastikan user MySQL memiliki privilege untuk membuat database</li>";
    echo "<li>Cek apakah port MySQL (3306) tidak digunakan oleh aplikasi lain</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error-box'>";
    echo "<p><strong>❌ Error: " . htmlspecialchars($e->getMessage()) . "</strong></p>";
    echo "</div>";
}
?>

        <hr>
        <p style="text-align: center;"><small>File ini dapat dihapus setelah instalasi selesai untuk keamanan.</small></p>
    </div>
</body>
</html>

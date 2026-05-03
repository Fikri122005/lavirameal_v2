<?php
require_once 'config/config.php';
requireRole(['admin']);

require_once 'models/Pengaturan.php';

$database = new Database();
$db = $database->getConnection();

$pengaturan = new Pengaturan($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update') {
    $settings = [
        'nama_toko' => sanitizeInput($_POST['nama_toko'] ?? ''),
        'alamat_toko' => sanitizeInput($_POST['alamat_toko'] ?? ''),
        'telepon_toko' => sanitizeInput($_POST['telepon_toko'] ?? ''),
        'email_toko' => sanitizeInput($_POST['email_toko'] ?? ''),
        'ppn_persen' => sanitizeInput($_POST['ppn_persen'] ?? '10'),
        'footer_struk' => sanitizeInput($_POST['footer_struk'] ?? ''),
        'warna_primary' => sanitizeInput($_POST['warna_primary'] ?? '#667eea'),
        'warna_secondary' => sanitizeInput($_POST['warna_secondary'] ?? '#764ba2'),
        'warna_sidebar' => sanitizeInput($_POST['warna_sidebar'] ?? '#2c3e50'),
        'warna_sidebar_header' => sanitizeInput($_POST['warna_sidebar_header'] ?? '#34495e'),
        'warna_success' => sanitizeInput($_POST['warna_success'] ?? '#27ae60'),
        'warna_danger' => sanitizeInput($_POST['warna_danger'] ?? '#e74c3c'),
        'warna_warning' => sanitizeInput($_POST['warna_warning'] ?? '#f39c12'),
        'warna_info' => sanitizeInput($_POST['warna_info'] ?? '#3498db')
    ];

    if ($pengaturan->updateAll($settings)) {
        $message = 'Pengaturan berhasil diperbarui!';
        $message_type = 'success';
    }
    else {
        $message = 'Gagal memperbarui pengaturan!';
        $message_type = 'error';
    }
}

// Get all settings
$settings = $pengaturan->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Aplikasi - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        .form-control-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }
        .form-control-stack label {
            font-size: 13px;
            font-weight: 700;
            color: #4a5568;
        }
        .form-control-stack input:not([type="color"]), 
        .form-control-stack select, 
        .form-control-stack textarea {
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            background-color: #f8fafc;
            transition: all 0.2s;
            width: 100%;
        }
        .form-control-stack input:focus, 
        .form-control-stack select:focus, 
        .form-control-stack textarea:focus {
            border-color: #a0522d;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(160, 82, 45, 0.1);
            outline: none;
        }
        .premium-card {
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }
        .card-header-title {
            font-size: 18px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-divider {
            margin: 40px 0;
            border: none;
            height: 1px;
            background: linear-gradient(to right, #e2e8f0 0%, transparent 100%);
        }
        .color-input-wrapper {
            display: flex;
            gap: 12px;
            align-items: center;
            background: #f8fafc;
            padding: 10px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .color-preview {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            border: 2px solid #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php
$role = $_SESSION['user_role'];
require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Pengaturan Aplikasi</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php
endif; ?>

                <!-- Pengaturan Form -->
                <div class="premium-card">
                    <h2 class="card-header-title">Konfigurasi Sistem & Aplikasi</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="update">
                        
                        <!-- General Info Section -->
                        <div style="margin-bottom: 30px;">
                            <h3 style="font-size: 14px; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">Informasi Dasar Toko</h3>
                            <div class="form-control-stack">
                                <label for="nama_toko">Nama Toko / Bisnis</label>
                                <input type="text" id="nama_toko" name="nama_toko" 
                                       value="<?php echo htmlspecialchars($settings['nama_toko'] ?? APP_NAME); ?>" required>
                            </div>

                            <div class="form-control-stack">
                                <label for="alamat_toko">Alamat Lengkap Kantor</label>
                                <textarea id="alamat_toko" name="alamat_toko" rows="3"><?php echo htmlspecialchars($settings['alamat_toko'] ?? ''); ?></textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="form-control-stack">
                                    <label for="telepon_toko">Nomor Telepon</label>
                                    <input type="text" id="telepon_toko" name="telepon_toko" 
                                           value="<?php echo htmlspecialchars($settings['telepon_toko'] ?? ''); ?>">
                                </div>
                                <div class="form-control-stack">
                                    <label for="email_toko">Alamat Email Toko</label>
                                    <input type="email" id="email_toko" name="email_toko" 
                                           value="<?php echo htmlspecialchars($settings['email_toko'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <!-- Tax & Receipt Section -->
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
                            <div>
                                <h3 style="font-size: 14px; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">Pajak (PPN)</h3>
                                <div class="form-control-stack">
                                    <label for="ppn_persen">Persentase PPN (%)</label>
                                    <input type="number" id="ppn_persen" name="ppn_persen" 
                                           value="<?php echo htmlspecialchars($settings['ppn_persen'] ?? '10'); ?>" 
                                           min="0" max="100" step="0.1" required>
                                    <small style="color: #94a3b8; font-size: 12px; margin-top: 8px;">Diterapkan otomatis pada setiap struk penjualan.</small>
                                </div>
                            </div>
                            <div>
                                <h3 style="font-size: 14px; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">Footer Struk Belanja</h3>
                                <div class="form-control-stack">
                                    <label for="footer_struk">Teks Catatan Kaki</label>
                                    <textarea id="footer_struk" name="footer_struk" rows="3" 
                                              placeholder="Contoh: Barang yang sudah dibeli tidak dapat ditukar."><?php echo htmlspecialchars($settings['footer_struk'] ?? 'Terima kasih atas kunjungan Anda!'); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <!-- Theme Colors Section -->
                        <h3 style="font-size: 14px; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px;">Palet Warna Tema Aplikasi</h3>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                            <!-- Primary -->
                            <div class="form-control-stack">
                                <label for="warna_primary">Warna Utama (Primary)</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_primary" name="warna_primary" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_primary'] ?? '#667eea'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_primary'] ?? '#667eea'); ?>" 
                                           onchange="document.getElementById('warna_primary').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                            <!-- Secondary -->
                            <div class="form-control-stack">
                                <label for="warna_secondary">Warna Sekunder (Secondary)</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_secondary" name="warna_secondary" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_secondary'] ?? '#764ba2'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_secondary'] ?? '#764ba2'); ?>" 
                                           onchange="document.getElementById('warna_secondary').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                            <!-- Sidebar -->
                            <div class="form-control-stack">
                                <label for="warna_sidebar">Warna Latar Sidebar</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_sidebar" name="warna_sidebar" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar'] ?? '#2c3e50'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_sidebar'] ?? '#2c3e50'); ?>" 
                                           onchange="document.getElementById('warna_sidebar').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                            <!-- Sidebar Header -->
                            <div class="form-control-stack">
                                <label for="warna_sidebar_header">Header Sidebar</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_sidebar_header" name="warna_sidebar_header" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_sidebar_header'] ?? '#34495e'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_sidebar_header'] ?? '#34495e'); ?>" 
                                           onchange="document.getElementById('warna_sidebar_header').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                            <!-- Success -->
                            <div class="form-control-stack">
                                <label for="warna_success">Warna Status Sukses</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_success" name="warna_success" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_success'] ?? '#27ae60'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_success'] ?? '#27ae60'); ?>" 
                                           onchange="document.getElementById('warna_success').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                            <!-- Danger -->
                            <div class="form-control-stack">
                                <label for="warna_danger">Warna Status Bahaya</label>
                                <div class="color-input-wrapper">
                                    <input type="color" id="warna_danger" name="warna_danger" class="color-preview"
                                           value="<?php echo htmlspecialchars($settings['warna_danger'] ?? '#e74c3c'); ?>">
                                    <input type="text" value="<?php echo htmlspecialchars($settings['warna_danger'] ?? '#e74c3c'); ?>" 
                                           onchange="document.getElementById('warna_danger').value = this.value" style="border: none; background: transparent; padding: 0;">
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn btn-primary" style="padding: 15px 45px; border-radius: 12px; font-weight: 800; font-size: 15px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">Simpan Semua Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sync color picker dengan text input
        document.querySelectorAll('input[type="color"]').forEach(colorInput => {
            colorInput.addEventListener('input', function() {
                const textInput = this.parentElement.querySelector('input[type="text"]');
                if (textInput) {
                    textInput.value = this.value;
                }
            });
        });

        // Sync text input dengan color picker
        document.querySelectorAll('input[type="text"]').forEach(textInput => {
            if (textInput.previousElementSibling && textInput.previousElementSibling.type === 'color') {
                textInput.addEventListener('input', function() {
                    const colorInput = this.parentElement.querySelector('input[type="color"]');
                    if (colorInput && /^#[0-9A-F]{6}$/i.test(this.value)) {
                        colorInput.value = this.value;
                    }
                });
            }
        });
    </script>
</body>
</html>


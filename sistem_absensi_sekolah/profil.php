<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

$pageTitle = 'Profil Saya';

// Ambil data user dari database
$userId = $_SESSION['user_id'];
$userData = null;

try {
    $db = (new Database())->getConnection();
    // Tabel user - hanya ambil kolom yang pasti ada
    $query = "SELECT id_user, username, nama_lengkap, email, akses as user_role, created_at 
              FROM user WHERE id_user = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$userId]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$userData) {
        $_SESSION['error'] = 'Data pengguna tidak ditemukan';
        header('Location: index.php');
        exit;
    }
    
    // Cek dan buat kolom tambahan jika belum ada, lalu ambil data
    try {
        $cols = $db->query("SHOW COLUMNS FROM user");
        $availableCols = $cols->fetchAll(PDO::FETCH_COLUMN);
        
        // Buat kolom-kolom tambahan jika belum ada
        $columnsToAdd = [
            'nomor_telepon' => "ALTER TABLE user ADD COLUMN nomor_telepon VARCHAR(20) NULL",
            'alamat' => "ALTER TABLE user ADD COLUMN alamat TEXT NULL",
            'tanggal_lahir' => "ALTER TABLE user ADD COLUMN tanggal_lahir DATE NULL",
            'jenis_kelamin' => "ALTER TABLE user ADD COLUMN jenis_kelamin VARCHAR(1) NULL",
            'foto_profil' => "ALTER TABLE user ADD COLUMN foto_profil VARCHAR(255) NULL"
        ];
        
        foreach ($columnsToAdd as $colName => $sql) {
            if (!in_array($colName, $availableCols)) {
                try {
                    $db->exec($sql);
                    // Tambahkan ke availableCols untuk query berikutnya
                    $availableCols[] = $colName;
                } catch (Exception $e) {
                    error_log("Could not add column $colName: " . $e->getMessage());
                }
            }
        }
        
        // Setelah kolom dibuat, ambil semua data termasuk kolom baru
        $wantedCols = ['nomor_telepon', 'alamat', 'tanggal_lahir', 'jenis_kelamin', 'foto_profil'];
        $existingCols = array_intersect($wantedCols, $availableCols);
        
        if (!empty($existingCols)) {
            $colList = implode(', ', $existingCols);
            $query2 = "SELECT $colList FROM user WHERE id_user = ?";
            $stmt2 = $db->prepare($query2);
            $stmt2->execute([$userId]);
            $extraData = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($extraData) {
                $userData = array_merge($userData, $extraData);
            }
        }
    } catch (Exception $e) {
        // Kolom tambahan tidak ada, gunakan default
        error_log("Optional columns check failed: " . $e->getMessage());
    }
    
    // Set default values untuk kolom yang mungkin null
    $userData['nomor_telepon'] = $userData['nomor_telepon'] ?? '';
    $userData['alamat'] = $userData['alamat'] ?? '';
    $userData['tanggal_lahir'] = $userData['tanggal_lahir'] ?? null;
    $userData['jenis_kelamin'] = $userData['jenis_kelamin'] ?? '';
    $userData['foto_profil'] = $userData['foto_profil'] ?? null;
    $userData['created_at'] = $userData['created_at'] ?? date('Y-m-d H:i:s');
} catch (Exception $e) {
    $_SESSION['error'] = 'Error mengambil data: ' . $e->getMessage();
    header('Location: index.php');
    exit;
}

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'update_profil') {
        try {
            $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $nomor_telepon = trim($_POST['nomor_telepon'] ?? '');
            $alamat = trim($_POST['alamat'] ?? '');
            $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
            $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
            
            // Validasi
            if (empty($nama_lengkap) || empty($email)) {
                $_SESSION['error'] = 'Nama lengkap dan email tidak boleh kosong';
            } else {
                $db = (new Database())->getConnection();
                
                // Pastikan kolom-kolom tambahan ada, jika belum ada buat kolomnya
                try {
                    $cols = $db->query("SHOW COLUMNS FROM user");
                    $availableCols = $cols->fetchAll(PDO::FETCH_COLUMN);
                    
                    // Buat kolom nomor_telepon jika belum ada
                    if (!in_array('nomor_telepon', $availableCols)) {
                        $db->exec("ALTER TABLE user ADD COLUMN nomor_telepon VARCHAR(20) NULL");
                    }
                    
                    // Buat kolom alamat jika belum ada
                    if (!in_array('alamat', $availableCols)) {
                        $db->exec("ALTER TABLE user ADD COLUMN alamat TEXT NULL");
                    }
                    
                    // Buat kolom tanggal_lahir jika belum ada
                    if (!in_array('tanggal_lahir', $availableCols)) {
                        $db->exec("ALTER TABLE user ADD COLUMN tanggal_lahir DATE NULL");
                    }
                    
                    // Buat kolom jenis_kelamin jika belum ada
                    if (!in_array('jenis_kelamin', $availableCols)) {
                        $db->exec("ALTER TABLE user ADD COLUMN jenis_kelamin VARCHAR(1) NULL");
                    }
                } catch (Exception $e) {
                    error_log("Error creating columns: " . $e->getMessage());
                }
                
                // Update dengan semua kolom
                $tanggal_lahir = !empty($tanggal_lahir) ? $tanggal_lahir : null;
                $query = "UPDATE user SET nama_lengkap = ?, email = ?, nomor_telepon = ?, 
                         alamat = ?, tanggal_lahir = ?, jenis_kelamin = ? WHERE id_user = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    $nama_lengkap, 
                    $email, 
                    $nomor_telepon ?: null, 
                    $alamat ?: null, 
                    $tanggal_lahir, 
                    $jenis_kelamin ?: null, 
                    $userId
                ]);
                
                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $_SESSION['success'] = 'Profil berhasil diupdate';
                
                // Refresh halaman untuk menampilkan data terbaru
                header('Location: profil.php');
                exit;
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error update profil: ' . $e->getMessage();
        }
    } elseif ($action === 'ubah_password') {
        try {
            $password_lama = $_POST['password_lama'] ?? '';
            $password_baru = $_POST['password_baru'] ?? '';
            $password_konfirmasi = $_POST['password_konfirmasi'] ?? '';
            
            if (empty($password_lama) || empty($password_baru)) {
                $_SESSION['error'] = 'Password lama dan baru harus diisi';
            } elseif ($password_baru !== $password_konfirmasi) {
                $_SESSION['error'] = 'Password baru dan konfirmasi tidak sesuai';
            } elseif (strlen($password_baru) < 6) {
                $_SESSION['error'] = 'Password minimal 6 karakter';
            } else {
                $db = (new Database())->getConnection();
                // Verifikasi password lama
                $query = "SELECT password FROM user WHERE id_user = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$userId]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$result) {
                    $_SESSION['error'] = 'User tidak ditemukan';
                } else {
                    $dbPass = $result['password'];
                    $verified = false;
                    
                    // Cek password dengan password_verify atau plaintext (untuk migrasi)
                    if (password_verify($password_lama, $dbPass)) {
                        $verified = true;
                    } elseif ($password_lama === $dbPass) {
                        $verified = true;
                    }
                    
                    if (!$verified) {
                        $_SESSION['error'] = 'Password lama tidak sesuai';
                    } else {
                        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                        $query = "UPDATE user SET password = ? WHERE id_user = ?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$password_hash, $userId]);
                        
                        $_SESSION['success'] = 'Password berhasil diubah';
                        header('Location: profil.php');
                        exit;
                    }
                }
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error ubah password: ' . $e->getMessage();
        }
    }
}
?>

<?php include __DIR__ . '/layout/header.php'; ?>

<style>
    .profil-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .profil-header {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        text-align: center;
    }

    .profil-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #3385ff 0%, #679ef1ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 48px;
        font-weight: bold;
        overflow: hidden;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        position: relative;
    }

    .profil-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profil-avatar.with-photo {
        background: none;
    }

    .profil-name {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }

    .profil-role {
        color: #777;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .profil-stats {
        display: flex;
        gap: 30px;
        justify-content: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e1e4e8;
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #3385ff;
    }

    .stat-label {
        font-size: 12px;
        color: #777;
        margin-top: 5px;
    }

    .tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
        border-bottom: 2px solid #e1e4e8;
        background: white;
        padding: 0 30px;
        border-radius: 8px 8px 0 0;
    }

    .tab-btn {
        padding: 15px 20px;
        border: none;
        background: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        color: #777;
        transition: all 0.3s;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
    }

    .tab-btn:hover {
        color: #333;
    }

    .tab-btn.active {
        color: #3385ff !important;
        border-bottom-color: #3385ff !important;
        border-bottom-width: 3px !important;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .form-section {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .form-section h3 {
        margin-bottom: 20px;
        color: #333;
        font-size: 18px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f5f5f5;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-row.full {
        grid-template-columns: 1fr;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
        font-size: 13px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 10px 12px;
        border: 1px solid #e1e4e8;
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3385ff;
        box-shadow: 0 0 0 3px rgba(51, 133, 255, 0.1);
    }

    .password-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-input-wrapper input {
        padding-right: 40px;
        width: 100%;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        cursor: pointer;
        color: #777;
        font-size: 16px;
        transition: color 0.3s;
        z-index: 10;
        pointer-events: auto;
        user-select: none;
        padding: 5px;
    }

    .password-toggle:hover {
        color: #3385ff;
    }

    .password-toggle:active {
        transform: scale(0.95);
    }

    .form-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .btn-save {
        background: linear-gradient(135deg, #3385ff 0%, #679ef1ff 100%);
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(51, 133, 255, 0.4);
    }

    .btn-cancel {
        background: #e1e4e8;
        color: #333;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #d0d3d8;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #f5f5f5;
        align-items: flex-start;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 500;
        color: #333;
        min-width: 150px;
    }

    .info-item > span:first-child {
        margin-right: 8px;
    }

    .info-value {
        color: #666;
        flex: 1;
        margin-left: 12px;
    }

    .password-strength {
        margin-top: 8px;
        height: 4px;
        background: #e1e4e8;
        border-radius: 2px;
        overflow: hidden;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: width 0.3s, background 0.3s;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .profil-stats {
            flex-wrap: wrap;
            gap: 15px;
        }

        .tabs {
            padding: 0 15px;
        }

        .form-section {
            padding: 20px;
        }
    }
</style>

<div class="profil-container">
    <!-- Inline script untuk memastikan fungsi tersedia -->
    <script>
        // Define switchTab function immediately
        if (typeof window.switchTab === 'undefined') {
            window.switchTab = function(tabName) {
                try {
                    var allTabs = document.querySelectorAll('.tab-content');
                    for (var i = 0; i < allTabs.length; i++) {
                        allTabs[i].classList.remove('active');
                    }
                    var allButtons = document.querySelectorAll('.tab-btn');
                    for (var i = 0; i < allButtons.length; i++) {
                        allButtons[i].classList.remove('active');
                    }
                    var targetTab = document.getElementById(tabName);
                    if (targetTab) {
                        targetTab.classList.add('active');
                    }
                    var targetButton = document.querySelector('.tab-btn[data-tab="' + tabName + '"]');
                    if (targetButton) {
                        targetButton.classList.add('active');
                    }
                    return false;
                } catch (e) {
                    console.error('Error in switchTab:', e);
                    return false;
                }
            };
        }
    </script>
    
    <!-- Tab Navigation -->
    <div class="tabs">
        <button type="button" class="tab-btn active" data-tab="overview" onclick="switchTab('overview'); return false;">
            <i class="fas fa-user"></i> Informasi Profil
        </button>
        <button type="button" class="tab-btn" data-tab="edit" onclick="switchTab('edit'); return false;">
            <i class="fas fa-edit"></i> Edit Profil
        </button>
        <button type="button" class="tab-btn" data-tab="password" onclick="switchTab('password'); return false;">
            <i class="fas fa-key"></i> Ubah Password
        </button>
    </div>

    <!-- Tab: Overview -->
    <div id="overview" class="tab-content active">
        <div class="profil-header">
            <div class="profil-avatar <?php echo ($userData['foto_profil'] && file_exists(__DIR__ . '/' . $userData['foto_profil'])) ? 'with-photo' : ''; ?>">
                <?php 
                    if ($userData['foto_profil'] && file_exists(__DIR__ . '/' . $userData['foto_profil'])) {
                        echo '<img src="' . htmlspecialchars($userData['foto_profil']) . '" alt="Foto Profil">';
                    } else {
                        $names = explode(' ', $userData['nama_lengkap'] ?? $userData['username'] ?? '');
                        $initials = '';
                        foreach ($names as $name) {
                            $initials .= substr($name, 0, 1);
                        }
                        echo strtoupper(substr($initials, 0, 2));
                    }
                ?>
            </div>
            <h1 class="profil-name"><?php echo htmlspecialchars($userData['nama_lengkap'] ?? $userData['username']); ?></h1>
            <p class="profil-role">
                <i class="fas fa-badge"></i> 
                <?php echo htmlspecialchars(ucfirst($userData['user_role'] ?? 'User')); ?>
            </p>
            <?php if (!empty($userData['created_at'])): ?>
            <div class="profil-stats">
                <div class="stat-item">
                    <div class="stat-value"><?php echo date('d', strtotime($userData['created_at'])); ?></div>
                    <div class="stat-label">Hari Bergabung</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo date('M', strtotime($userData['created_at'])); ?></div>
                    <div class="stat-label">Bulan Bergabung</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo date('Y', strtotime($userData['created_at'])); ?></div>
                    <div class="stat-label">Tahun Bergabung</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="form-section">
            <h3><i class="fas fa-info-circle"></i> Informasi Pribadi</h3>
            <div class="info-item">
                <span class="info-label">Username</span>: 
                <span class="info-value"><?php echo htmlspecialchars($userData['username'] ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Nama Lengkap</span>:
                <span class="info-value"><?php echo htmlspecialchars($userData['nama_lengkap'] ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Email</span>:
                <span class="info-value"><?php echo htmlspecialchars($userData['email'] ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Nomor Telepon</span>:
                <span class="info-value"><?php echo htmlspecialchars($userData['nomor_telepon'] ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Jenis Kelamin</span>:
                <span class="info-value">
                    <?php 
                        $gender = $userData['jenis_kelamin'] ?? '';
                        if ($gender === 'L') echo 'Laki-laki';
                        elseif ($gender === 'P') echo 'Perempuan';
                        else echo '-';
                    ?>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Tanggal Lahir</span>:
                <span class="info-value">
                    <?php echo !empty($userData['tanggal_lahir']) ? date('d F Y', strtotime($userData['tanggal_lahir'])) : '-'; ?>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Alamat</span>:
                <span class="info-value"><?php echo htmlspecialchars($userData['alamat'] ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Role/Akses</span>:
                <span class="info-value"><?php echo htmlspecialchars(ucfirst($userData['user_role'] ?? '-')); ?></span>
            </div>
            <?php if (!empty($userData['created_at'])): ?>
            <div class="info-item">
                <span class="info-label">Bergabung Sejak</span>:
                <span class="info-value"><?php echo date('d F Y', strtotime($userData['created_at'])); ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: Edit Profil -->
    <div id="edit" class="tab-content">
        <div class="form-section">
            <h3><i class="fas fa-edit"></i> Edit Informasi Profil</h3>
            
            <!-- Upload Foto Profil -->
            <div style="margin-bottom: 30px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500; color: #333;">Foto Profil</label>
                <div style="display: flex; gap: 20px; align-items: center;">
                    <div class="profil-avatar <?php echo $userData['foto_profil'] ? 'with-photo' : ''; ?>" style="width: 80px; height: 80px; font-size: 32px;">
                        <?php 
                            if ($userData['foto_profil'] && file_exists(__DIR__ . '/' . $userData['foto_profil'])) {
                                echo '<img src="' . htmlspecialchars($userData['foto_profil']) . '" alt="Foto Profil" id="currentPhoto">';
                            } else {
                                $names = explode(' ', $userData['nama_lengkap'] ?? $userData['username'] ?? '');
                                $initials = '';
                                foreach ($names as $name) {
                                    $initials .= substr($name, 0, 1);
                                }
                                echo '<span id="currentPhotoInitials">' . strtoupper(substr($initials, 0, 2)) . '</span>';
                            }
                        ?>
                    </div>
                    <div style="flex: 1;">
                        <input type="file" id="photoInput" accept="image/jpeg,image/jpg,image/png,image/gif" style="display: none;">
                        <button type="button" onclick="document.getElementById('photoInput').click()" class="btn-save" style="margin-bottom: 10px;">
                            <i class="fas fa-camera"></i> Pilih Foto
                        </button>
                        <div id="photoPreview" style="display: none; margin-top: 10px;">
                            <img id="previewImg" src="" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid #ddd;">
                            <div style="margin-top: 10px;">
                                <button type="button" onclick="uploadPhoto()" class="btn-save" id="uploadPhotoBtn">
                                    <i class="fas fa-upload"></i> Upload Foto
                                </button>
                                <button type="button" onclick="cancelPhotoUpload()" class="btn-cancel" style="margin-left: 10px;">
                                    Batal
                                </button>
                            </div>
                        </div>
                        <small style="display: block; color: #777; margin-top: 5px;">Format: JPG, PNG, GIF (Maks. 5MB)</small>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="" id="profilForm">
                <input type="hidden" name="action" value="update_profil">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap <span style="color: red;">*</span></label>
                        <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($userData['nama_lengkap'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email <span style="color: red;">*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" name="nomor_telepon" value="<?php echo htmlspecialchars($userData['nomor_telepon'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">-- Pilih --</option>
                            <option value="L" <?php echo ($userData['jenis_kelamin'] ?? '') === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo ($userData['jenis_kelamin'] ?? '') === 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($userData['tanggal_lahir'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="4"><?php echo htmlspecialchars($userData['alamat'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="reset" class="btn-cancel">Batal</button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab: Ubah Password -->
    <div id="password" class="tab-content">
        <!-- Inline script untuk memastikan fungsi togglePassword tersedia -->
        <script>
            // Define togglePassword function immediately
            if (typeof window.togglePassword === 'undefined') {
                window.togglePassword = function(inputId, iconElement) {
                    try {
                        var input = document.getElementById(inputId);
                        if (!input) {
                            return false;
                        }
                        if (input.type === 'password') {
                            input.type = 'text';
                            iconElement.classList.remove('fa-eye');
                            iconElement.classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            iconElement.classList.remove('fa-eye-slash');
                            iconElement.classList.add('fa-eye');
                        }
                        return false;
                    } catch (e) {
                        console.error('Error in togglePassword:', e);
                        return false;
                    }
                };
            }
            
            // Password Strength Indicator - Inline function
            function updatePasswordStrengthInline(password) {
                var passwordStrengthBar = document.getElementById('passwordStrengthBar');
                var passwordStrengthText = document.getElementById('passwordStrengthText');
                
                if (!passwordStrengthBar || !passwordStrengthText) {
                    return;
                }
                
                var strength = 0;
                var strengthText = '';
                var strengthColor = '';

                if (password.length >= 6) strength += 20;
                if (password.length >= 10) strength += 20;
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 20;
                if (/\d/.test(password)) strength += 20;
                if (/[^a-zA-Z\d]/.test(password)) strength += 20;

                if (strength === 0) {
                    strengthText = 'Masukkan password';
                    strengthColor = '#ccc';
                } else if (strength <= 40) {
                    strengthText = 'Lemah';
                    strengthColor = '#f44336';
                } else if (strength <= 60) {
                    strengthText = 'Sedang';
                    strengthColor = '#ff9800';
                } else if (strength <= 80) {
                    strengthText = 'Kuat';
                    strengthColor = '#4caf50';
                } else {
                    strengthText = 'Sangat Kuat';
                    strengthColor = '#2196f3';
                }

                passwordStrengthBar.style.width = strength + '%';
                passwordStrengthBar.style.background = strengthColor;
                passwordStrengthText.textContent = strengthText;
                passwordStrengthText.style.color = strengthColor;
            }
            
            // Setup event listener untuk password strength
            (function() {
                function setupPasswordStrength() {
                    var passwordBaru = document.getElementById('passwordBaru');
                    if (passwordBaru) {
                        passwordBaru.addEventListener('input', function() {
                            updatePasswordStrengthInline(this.value);
                        });
                        passwordBaru.addEventListener('keyup', function() {
                            updatePasswordStrengthInline(this.value);
                        });
                    }
                }
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', setupPasswordStrength);
                } else {
                    setTimeout(setupPasswordStrength, 100);
                }
            })();
        </script>
        
        <div class="form-section">
            <h3><i class="fas fa-key"></i> Ubah Password</h3>
            <form method="POST" action="" id="passwordForm">
                <input type="hidden" name="action" value="ubah_password">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Password Lama <span style="color: red;">*</span></label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_lama" id="passwordLama" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('passwordLama', this)"></i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password Baru <span style="color: red;">*</span></label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_baru" id="passwordBaru" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('passwordBaru', this)"></i>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <small id="passwordStrengthText" style="color: #777; margin-top: 5px; display: block;"></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Konfirmasi Password <span style="color: red;">*</span></label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_konfirmasi" id="passwordKonfirmasi" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('passwordKonfirmasi', this)"></i>
                        </div>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="reset" class="btn-cancel">Batal</button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-key"></i> Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Tab Switching Function - Pastikan fungsi sudah didefinisikan
    // Jika belum ada (dari inline script di atas), definisikan sekarang
    if (typeof window.switchTab === 'undefined') {
        window.switchTab = function(tabName) {
            try {
                // Hide semua tab content
                var allTabs = document.querySelectorAll('.tab-content');
                for (var i = 0; i < allTabs.length; i++) {
                    allTabs[i].classList.remove('active');
                }

                // Remove active class dari semua tombol
                var allButtons = document.querySelectorAll('.tab-btn');
                for (var i = 0; i < allButtons.length; i++) {
                    allButtons[i].classList.remove('active');
                }

                // Tampilkan tab yang dipilih
                var targetTab = document.getElementById(tabName);
                if (targetTab) {
                    targetTab.classList.add('active');
                } else {
                    console.error('Tab dengan id "' + tabName + '" tidak ditemukan');
                    return false;
                }

                // Aktifkan tombol yang sesuai
                var targetButton = document.querySelector('.tab-btn[data-tab="' + tabName + '"]');
                if (targetButton) {
                    targetButton.classList.add('active');
                } else {
                    console.error('Tombol dengan data-tab="' + tabName + '" tidak ditemukan');
                    return false;
                }
                
                return false;
            } catch (e) {
                console.error('Error dalam switchTab:', e);
                return false;
            }
        };
    }

    // Also define as regular function for compatibility
    if (typeof switchTab === 'undefined') {
        function switchTab(tabName) {
            return window.switchTab(tabName);
        }
    }

    // Setup event listeners sebagai backup (jika onclick tidak bekerja)
    (function() {
        function initTabs() {
            var tabButtons = document.querySelectorAll('.tab-btn');
            
            for (var i = 0; i < tabButtons.length; i++) {
                (function(btn) {
                    // Tambahkan event listener sebagai backup
                    btn.addEventListener('click', function(e) {
                        // Jika onclick sudah ada, biarkan onclick yang menangani
                        // Tapi tetap tambahkan listener untuk memastikan
                        var tabName = this.getAttribute('data-tab');
                        if (tabName && window.switchTab) {
                            // Panggil switchTab juga untuk memastikan
                            window.switchTab(tabName);
                        }
                    });
                })(tabButtons[i]);
            }
        }
        
        // Inisialisasi segera jika DOM sudah ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTabs);
        } else {
            initTabs();
        }
    })();
    
    // Pastikan fungsi tersedia segera
    console.log('switchTab function available:', typeof window.switchTab);

    // Toggle Password Visibility Function - Defined globally
    function togglePassword(inputId, iconElement) {
        try {
            var input = document.getElementById(inputId);
            if (!input) {
                console.error('Input dengan id "' + inputId + '" tidak ditemukan');
                return false;
            }
            
            if (input.type === 'password') {
                input.type = 'text';
                iconElement.classList.remove('fa-eye');
                iconElement.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                iconElement.classList.remove('fa-eye-slash');
                iconElement.classList.add('fa-eye');
            }
            return false;
        } catch (e) {
            console.error('Error dalam togglePassword:', e);
            return false;
        }
    }

    // Define di window juga untuk memastikan akses global
    window.togglePassword = togglePassword;

    // Setup event listeners sebagai backup untuk icon eye
    (function() {
        function initPasswordToggles() {
            var passwordToggles = document.querySelectorAll('.password-toggle');
            
            for (var i = 0; i < passwordToggles.length; i++) {
                (function(toggle) {
                    // Tambahkan event listener sebagai backup
                    toggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Dapatkan input yang terkait
                        var wrapper = this.closest('.password-input-wrapper');
                        if (wrapper) {
                            var input = wrapper.querySelector('input');
                            if (input) {
                                togglePassword(input.id, this);
                            }
                        }
                    });
                })(passwordToggles[i]);
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPasswordToggles);
        } else {
            initPasswordToggles();
        }
    })();

    // Password Strength Indicator
    // Password Strength Indicator Function
    function updatePasswordStrength(password) {
        var passwordStrengthBar = document.getElementById('passwordStrengthBar');
        var passwordStrengthText = document.getElementById('passwordStrengthText');
        
        if (!passwordStrengthBar || !passwordStrengthText) {
            return;
        }
        
        var strength = 0;
        var strengthText = '';
        var strengthColor = '';

        // Kriteria penilaian kekuatan password
        if (password.length >= 6) strength += 20;
        if (password.length >= 10) strength += 20;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 20;
        if (/\d/.test(password)) strength += 20;
        if (/[^a-zA-Z\d]/.test(password)) strength += 20;

        // Tentukan teks dan warna berdasarkan kekuatan
        if (strength === 0) {
            strengthText = 'Masukkan password';
            strengthColor = '#ccc';
        } else if (strength <= 40) {
            strengthText = 'Lemah';
            strengthColor = '#f44336';
        } else if (strength <= 60) {
            strengthText = 'Sedang';
            strengthColor = '#ff9800';
        } else if (strength <= 80) {
            strengthText = 'Kuat';
            strengthColor = '#4caf50';
        } else {
            strengthText = 'Sangat Kuat';
            strengthColor = '#2196f3';
        }

        // Update tampilan
        passwordStrengthBar.style.width = strength + '%';
        passwordStrengthBar.style.background = strengthColor;
        passwordStrengthText.textContent = strengthText;
        passwordStrengthText.style.color = strengthColor;
    }

    // Setup Password Strength Indicator
    (function() {
        function initPasswordStrength() {
            var passwordBaru = document.getElementById('passwordBaru');
            if (passwordBaru) {
                // Hapus event listener lama jika ada (untuk menghindari duplikasi)
                var newPasswordBaru = passwordBaru.cloneNode(true);
                passwordBaru.parentNode.replaceChild(newPasswordBaru, passwordBaru);
                
                // Event listener untuk input
                newPasswordBaru.addEventListener('input', function() {
                    updatePasswordStrength(this.value);
                });
                
                // Event listener untuk keyup (backup)
                newPasswordBaru.addEventListener('keyup', function() {
                    updatePasswordStrength(this.value);
                });
                
                // Event listener untuk paste
                newPasswordBaru.addEventListener('paste', function() {
                    var self = this;
                    setTimeout(function() {
                        updatePasswordStrength(self.value);
                    }, 10);
                });
                
                // Event listener untuk change
                newPasswordBaru.addEventListener('change', function() {
                    updatePasswordStrength(this.value);
                });
                
                console.log('Password strength indicator initialized');
            } else {
                console.log('Password input not found, will retry...');
            }
        }
        
        // Jalankan saat DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(initPasswordStrength, 100);
            });
        } else {
            setTimeout(initPasswordStrength, 100);
        }
        
        // Juga jalankan setelah tab password dibuka
        var originalSwitchTab = window.switchTab;
        if (originalSwitchTab) {
            window.switchTab = function(tabName) {
                var result = originalSwitchTab(tabName);
                if (tabName === 'password') {
                    setTimeout(initPasswordStrength, 200);
                }
                return result;
            };
        }
        
        // Retry jika elemen belum tersedia
        var retryCount = 0;
        var maxRetries = 10;
        var retryInterval = setInterval(function() {
            var passwordBaru = document.getElementById('passwordBaru');
            if (passwordBaru) {
                clearInterval(retryInterval);
                initPasswordStrength();
            } else {
                retryCount++;
                if (retryCount >= maxRetries) {
                    clearInterval(retryInterval);
                }
            }
        }, 200);
    })();

    // Validasi konfirmasi password
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const passwordBaru = document.getElementById('passwordBaru').value;
            const passwordKonfirmasi = document.getElementById('passwordKonfirmasi').value;

            if (passwordBaru !== passwordKonfirmasi) {
                e.preventDefault();
                alert('Password baru dan konfirmasi tidak sesuai');
            }
        });
    }

    // Upload Foto Profil
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    const previewImg = document.getElementById('previewImg');
    let selectedFile = null;

    if (photoInput) {
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak didukung. Hanya JPG, PNG, dan GIF yang diizinkan.');
                    this.value = '';
                    return;
                }
                
                // Validasi ukuran (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 5MB.');
                    this.value = '';
                    return;
                }
                
                selectedFile = file;
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImg.src = event.target.result;
                    photoPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    window.uploadPhoto = function() {
        if (!selectedFile) {
            alert('Pilih foto terlebih dahulu');
            return;
        }

        const formData = new FormData();
        formData.append('photo', selectedFile);
        
        const uploadBtn = document.getElementById('uploadPhotoBtn');
        const originalText = uploadBtn.innerHTML;
        
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

        fetch('upload_photo.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update tampilan foto di tab edit
                const editAvatar = document.querySelector('#edit .profil-avatar');
                if (editAvatar) {
                    editAvatar.classList.add('with-photo');
                    editAvatar.innerHTML = '<img src="' + data.photo_url + '?t=' + new Date().getTime() + '" alt="Foto Profil" id="currentPhoto">';
                }
                
                // Update di tab overview juga
                const overviewAvatar = document.querySelector('#overview .profil-avatar');
                if (overviewAvatar) {
                    overviewAvatar.classList.add('with-photo');
                    overviewAvatar.innerHTML = '<img src="' + data.photo_url + '?t=' + new Date().getTime() + '" alt="Foto Profil">';
                }
                
                // Update navbar avatar di header
                const navbarAvatar = document.getElementById('navbarAvatar');
                if (navbarAvatar) {
                    navbarAvatar.classList.add('with-photo');
                    navbarAvatar.innerHTML = '<img src="' + data.photo_url + '?t=' + new Date().getTime() + '" alt="Foto Profil">';
                }
                
                // Update juga di currentPhoto jika ada
                const currentPhoto = document.getElementById('currentPhoto');
                if (currentPhoto) {
                    currentPhoto.src = data.photo_url + '?t=' + new Date().getTime();
                }
                
                // Reset form
                if (photoInput) photoInput.value = '';
                if (photoPreview) photoPreview.style.display = 'none';
                selectedFile = null;
                
                alert('Foto profil berhasil diupload!');
                // Reload halaman untuk update data dan session
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal upload foto');
        })
        .finally(() => {
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = originalText;
        });
    }

    window.cancelPhotoUpload = function() {
        if (photoInput) photoInput.value = '';
        if (photoPreview) photoPreview.style.display = 'none';
        selectedFile = null;
    };
<?php
/**
 * Header layout dengan sidebar
 * Include: sidebar, navbar, dan flash messages
 */

if (!defined('BASE_URL')) {
    if (file_exists(__DIR__ . '/../config/config.php')) {
        require_once __DIR__ . '/../config/config.php';
    }
}

$userName = $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? 'Pengguna';
$userRole = $_SESSION['user_role'] ?? $_SESSION['role'] ?? 'user';
$userPhoto = $_SESSION['foto_profil'] ?? null;
$pageTitle = $pageTitle ?? 'Halaman';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?>Sistem Absensi Sekolah</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #667eea;
            --primary-dark: #3385ff;
            --secondary: #764ba2;
            --danger: #f5576c;
            --success: #00d4ff;
            --warning: #ffa502;
            --light: #f5f7fa;
            --dark: #2d3436;
            --text: #333;
            --border: #e1e4e8;
            --muted: #777;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: var(--text);
            line-height: 1.6;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
            
        }

        /* Sidebar */
        .app-sidebar {
            width: 250px;
            background: linear-gradient(135deg, #1a70cdff 0%, #1b6de9ff 100%);   
            color: white;
            padding: 20px;
            overflow-y: auto;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 900;
            
        }

        .app-sidebar .user {
            margin-bottom: 30px;
            text-align: center;
            font-size: 15px;
            font-weight: 450;
            
        }

        .app-sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .app-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 14px;
            
        }

        .app-sidebar nav a:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            width: calc(100% + 40px);
            margin-left: -20px;
            margin-right: -20px;
            display: flex;
            border-radius: 1px;
            align-items: center;   /* ➜ Biar icon & teks sejajar vertikal */
            padding-left: 30px;    /* ➜ Sesuaikan agar sejajar dengan Dashboard */
            box-sizing: border-box;
            height: 45px;
        }

        
        .app-sidebar nav a.active {
            background: #fff;
            color: #1b6de9ff;
            font-weight: 640;
            font-size: 16px;
            border-left: 4px solid #150bddff;
            height: 45px;
            border-radius: 1px;
            display: flex;
            align-items: center;   /* ➜ Biar icon & teks sejajar vertikal */
            padding-left: 30px;    /* ➜ Sesuaikan agar sejajar dengan Dashboard */
            box-sizing: border-box;
            width: calc(100% + 40px);
            margin-left: -20px;
            margin-right: -20px;
        }  

        .app-sidebar nav a i {
            width: 20px;
            text-align: center;
        }

        .app-sidebar nav a .label-text {
            flex: 1;
        }

        /* Main Content */
        .app-main {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .app-navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 800;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            position: relative;
        }

        .navbar-user-info {
            display: flex;
            flex-direction: column;
            font-size: 13px;
            text-align: right;
        }

        .navbar-user-name {
            font-weight: 600;
            color: var(--text);
        }

        .navbar-user-role {
            color: var(--muted);
            font-size: 12px;
        }

        .navbar-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3385ff 0%, #679ef1ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
            flex-shrink: 0;
            overflow: hidden;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .navbar-avatar.with-photo {
            background: none;
        }

        /* Profile Menu */
        .profile-menu {
            position: absolute;
            top: 70px;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            min-width: 220px;
            display: none;
            z-index: 1000;
            overflow: hidden;
        }

        .profile-menu.active {
            display: block;
            animation: slideDown 0.2s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-menu a,
        .profile-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 16px;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }

        .profile-menu a:last-child,
        .profile-menu button:last-child {
            border-bottom: none;
        }

        .profile-menu a:hover,
        .profile-menu button:hover {
            background: #f5f5f5;
        }

        .profile-menu i {
            width: 16px;
        }

        /* Modal untuk Upload Foto */
        .modal {
            display: none;
            position: fixed;
            z-index: 1100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.2s ease-out;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .modal-content h3 {
            margin-bottom: 20px;
            color: var(--text);
        }

        .file-input-wrapper {
            position: relative;
            margin-bottom: 15px;
        }

        .file-input-label {
            display: block;
            padding: 12px 16px;
            background: #f5f5f5;
            border: 2px dashed var(--border);
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-input-label:hover {
            border-color: var(--primary);
            background: rgba(102, 126, 234, 0.05);
        }

        .file-input-label i {
            display: block;
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 5px;
        }

        input[type="file"] {
            display: none;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-buttons button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .modal-buttons button.btn-upload {
            background: linear-gradient(135deg, #3385ff 0%, #679ef1ff 100%);
            color: white;
        }

        .modal-buttons button.btn-upload:hover {
            box-shadow: 0 4px 12px rgba(51, 133, 255, 0.4);
        }

        .modal-buttons button.btn-cancel {
            background: #e1e4e8;
            color: var(--text);
        }

        .modal-buttons button.btn-cancel:hover {
            background: #d0d3d8;
        }

        /* Content Area */
        .app-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        /* Flash Messages */
        .flash-messages {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .alert i {
            font-size: 18px;
            flex-shrink: 0;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4caf50;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #f44336;
        }

        .alert-info {
            background: #e3f2fd;
            color: #1565c0;
            border-left: 4px solid #2196f3;
        }

        .alert-warning {
            background: #fff3e0;
            color: #e65100;
            border-left: 4px solid #ff9800;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        table thead {
            background: #f5f5f5;
            border-bottom: 2px solid var(--border);
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: var(--text);
            font-size: 13px;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        table tbody tr:hover {
            background: #f9f9f9;
        }

        /* Buttons */
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn {
            background: linear-gradient(135deg, #3385ff 0%, #679ef1ff 100%);
            color: white;
        }

        .btn-edit {
            padding: 6px 12px;
            background: #cda513ff;
            color: white;
            border-radius: 6px;
            text-decoration: none !important;
        }

        .btn-delete {
            padding: 6px 12px;
            background: #dc3545;
            color: white;
            border-radius: 6px;
            text-decoration: none !important;
            outline: none !important;
        }


        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn.secondary {
            background: #e1e4e8;
            color: var(--text);
        }

        .btn.secondary:hover {
            background: #d0d3d8;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            color: white;
            outline: none !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ee5b41ff 0%, #ee5b41ff 100%);
            color: white;
        }

        .btn-danger:hover {
            box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
        }

        /* Forms */
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: var(--text);
            font-size: 13px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Table Container */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .table-container h2 {
            margin-bottom: 20px;
            color: var(--text);
            font-size: 18px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-sidebar {
                width: 60px;
                padding: 15px;
            }

            .app-sidebar .user {
                display: none;
            }

            .app-sidebar nav a .label-text {
                display: none;
            }

            .app-sidebar nav a {
                justify-content: center;
                padding: 12px;
                border-left: none !important;
            }

            .app-main {
                margin-left: 60px;
            }

            .app-navbar {
                padding: 15px 20px;
            }

            .app-content {
                padding: 15px;
            }

            .navbar-user-info {
                display: none;
            }

            table {
                font-size: 12px;
            }

            table th, table td {
                padding: 8px;
            }
        }

        @media (max-width: 480px) {
            .app-sidebar {
                width: 50px;
            }

            .app-main {
                margin-left: 50px;
            }

            .app-navbar {
                flex-direction: column;
                gap: 10px;
                justify-content: flex-start;
            }

            .navbar-right {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="app-main">
            <!-- Navbar -->
            <header class="app-navbar">
                <div class="navbar-left">
                    <h1 class="navbar-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                </div>
                <div class="navbar-right">
                    <div class="navbar-user" id="navbarUser">
                        <div class="navbar-user-info">
                            <span class="navbar-user-name"><?php echo htmlspecialchars($userName); ?></span>
                            <span class="navbar-user-role"><?php echo htmlspecialchars(ucfirst($userRole)); ?></span>
                        </div>
                        <div class="navbar-avatar <?php echo $userPhoto ? 'with-photo' : ''; ?>" id="navbarAvatar">
                            <?php 
                                if ($userPhoto) {
                                    echo '<img src="' . htmlspecialchars($userPhoto) . '" alt="Foto Profil">';
                                } else {
                                    $names = explode(' ', $userName);
                                    $initials = '';
                                    foreach ($names as $name) {
                                        $initials .= substr($name, 0, 1);
                                    }
                                    echo strtoupper(substr($initials, 0, 2));
                                }
                            ?>
                        </div>
                    </div>
                    <!-- Profile Menu -->
                    <div class="profile-menu" id="profileMenu">
                        <a href="profil.php"><i class="fas fa-user"></i> Profil Saya</a>
                        <button type="button" id="uploadPhotoBtn"><i class="fas fa-camera"></i> Ubah Foto</button>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                    </div>
                </div>
            </header>

            <!-- Modal Upload Foto -->
            <div class="modal" id="uploadPhotoModal">
                <div class="modal-content">
                    <h3><i class="fas fa-image"></i> Upload Foto Profil</h3>
                    <form id="uploadPhotoForm" enctype="multipart/form-data">
                        <div class="file-input-wrapper">
                            <label for="photoInput" class="file-input-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Pilih foto atau drag & drop</span>
                            </label>
                            <input type="file" id="photoInput" name="photo" accept="image/*" required>
                        </div>
                        <div id="photoPreview" style="display:none; text-align:center; margin-bottom:15px;">
                            <img id="previewImg" src="" alt="Preview" style="max-width:100%; max-height:200px; border-radius:8px;">
                        </div>
                        <div class="modal-buttons">
                            <button type="submit" class="btn-upload">Upload Foto</button>
                            <button type="button" class="btn-cancel" id="cancelUploadBtn">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Content Area -->
            <main class="app-content">
                <!-- Flash Messages -->
                <?php 
                    if (!empty($_SESSION['success']) || !empty($_SESSION['error']) || !empty($_SESSION['info']) || !empty($_SESSION['warning'])): 
                ?>
                    <div class="flash-messages">
                        <?php if (!empty($_SESSION['success'])): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['success']); ?></span>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['error'])): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['info'])): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['info']); ?></span>
                            </div>
                            <?php unset($_SESSION['info']); ?>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['warning'])): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['warning']); ?></span>
                            </div>
                            <?php unset($_SESSION['warning']); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

    <script>
        // Toggle Profile Menu
        const navbarUser = document.getElementById('navbarUser');
        const profileMenu = document.getElementById('profileMenu');
        const uploadPhotoModal = document.getElementById('uploadPhotoModal');
        const uploadPhotoBtn = document.getElementById('uploadPhotoBtn');
        const cancelUploadBtn = document.getElementById('cancelUploadBtn');
        const uploadPhotoForm = document.getElementById('uploadPhotoForm');
        const photoInput = document.getElementById('photoInput');
        const photoPreview = document.getElementById('photoPreview');
        const previewImg = document.getElementById('previewImg');

        // Toggle menu
        navbarUser.addEventListener('click', (e) => {
            e.stopPropagation();
            profileMenu.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', () => {
            profileMenu.classList.remove('active');
        });

        // Open upload modal
        uploadPhotoBtn.addEventListener('click', () => {
            uploadPhotoModal.classList.add('active');
            profileMenu.classList.remove('active');
        });

        // Close upload modal
        cancelUploadBtn.addEventListener('click', () => {
            uploadPhotoModal.classList.remove('active');
            uploadPhotoForm.reset();
            photoPreview.style.display = 'none';
        });

        uploadPhotoModal.addEventListener('click', (e) => {
            if (e.target === uploadPhotoModal) {
                uploadPhotoModal.classList.remove('active');
                uploadPhotoForm.reset();
                photoPreview.style.display = 'none';
            }
        });

        // Preview foto sebelum upload
        photoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImg.src = event.target.result;
                    photoPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop
        const fileInputLabel = document.querySelector('.file-input-label');
        
        fileInputLabel.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileInputLabel.style.borderColor = '#3385ff';
            fileInputLabel.style.background = 'rgba(102, 126, 234, 0.1)';
        });

        fileInputLabel.addEventListener('dragleave', () => {
            fileInputLabel.style.borderColor = '#e1e4e8';
            fileInputLabel.style.background = '#f5f5f5';
        });

        fileInputLabel.addEventListener('drop', (e) => {
            e.preventDefault();
            fileInputLabel.style.borderColor = '#e1e4e8';
            fileInputLabel.style.background = '#f5f5f5';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                photoInput.files = files;
                photoInput.dispatchEvent(new Event('change'));
            }
        });

        // Upload foto
        uploadPhotoForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(uploadPhotoForm);
            const uploadBtn = uploadPhotoForm.querySelector('.btn-upload');
            const originalText = uploadBtn.textContent;
            
            try {
                uploadBtn.disabled = true;
                uploadBtn.textContent = 'Uploading...';

                const response = await fetch('upload_photo.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Update navbar avatar
                    const navbarAvatar = document.getElementById('navbarAvatar');
                    navbarAvatar.classList.add('with-photo');
                    navbarAvatar.innerHTML = '<img src="' + result.photo_url + '" alt="Foto Profil">';
                    
                    // Close modal
                    uploadPhotoModal.classList.remove('active');
                    uploadPhotoForm.reset();
                    photoPreview.style.display = 'none';
                    
                    // Show success message
                    alert('Foto profil berhasil diupdate!');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal upload foto');
            } finally {
                uploadBtn.disabled = false;
                uploadBtn.textContent = originalText;
            }
        });
    </script>
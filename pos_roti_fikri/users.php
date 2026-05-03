<?php
require_once 'config/config.php';
requireRole(['admin']);

require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $user->username = sanitizeInput($_POST['username']);
                $user->password = $_POST['password'];
                $user->nama_lengkap = sanitizeInput($_POST['nama_lengkap']);
                $user->email = sanitizeInput($_POST['email']);
                $user->role = sanitizeInput($_POST['role']);

                if ($user->create()) {
                    $message = 'User berhasil ditambahkan!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal menambahkan user!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $user->id = sanitizeInput($_POST['id']);
                $user->username = sanitizeInput($_POST['username']);
                $user->nama_lengkap = sanitizeInput($_POST['nama_lengkap']);
                $user->email = sanitizeInput($_POST['email']);
                $user->role = sanitizeInput($_POST['role']);

                if ($user->update()) {
                    $message = 'User berhasil diperbarui!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal memperbarui user!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $user->id = sanitizeInput($_POST['id']);
                if ($user->delete()) {
                    $message = 'User berhasil dihapus!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal menghapus user!';
                    $message_type = 'error';
                }
                break;

            case 'change_password':
                $user->id = sanitizeInput($_POST['id']);
                $new_password = $_POST['new_password'];

                if ($user->changePassword($new_password)) {
                    $message = 'Password berhasil diubah!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal mengubah password!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all users
$stmt = $user->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        .form-control-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 15px;
        }
        .form-control-stack label {
            font-size: 13px;
            font-weight: 700;
            color: #4a5568;
        }
        .form-control-stack input, 
        .form-control-stack select, 
        .form-control-stack textarea {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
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
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 20px;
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
                <h1>Manajemen User</h1>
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

                <!-- Add User Form -->
                <div class="premium-card">
                    <h2 class="card-header-title">Tambah User Baru</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-control-stack">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" required placeholder="Username unik">
                            </div>
                            <div class="form-control-stack">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" required placeholder="Password rahasia">
                            </div>
                        </div>

                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-control-stack">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Nama asli pengguna">
                            </div>
                            <div class="form-control-stack">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="user@example.com">
                            </div>
                        </div>

                        <div class="form-control-stack">
                            <label for="role">Role / Tingkatan Akses</label>
                            <select id="role" name="role" required>
                                <option value="">Pilih Role Akses</option>
                                <option value="admin">Administrator</option>
                                <option value="kasir">Staff Kasir</option>
                                <option value="gudang">Staff Gudang</option>
                            </select>
                        </div>

                        <div style="margin-top: 10px;">
                            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; border-radius: 8px; font-weight: 700;">Tambah User</button>
                        </div>
                    </form>
                </div>

                <!-- Data User Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar User</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['nama_lengkap']; ?></td>
                                <td><?php echo $row['email'] ?: '-'; ?></td>
                                <td>
                                    <span class="badge <?php
    echo $row['role'] === 'admin' ? 'badge-danger' :
        ($row['role'] === 'kasir' ? 'badge-success' : 'badge-warning');
?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <button onclick="editUser(<?php echo htmlspecialchars(json_encode($row)); ?>)" 
                                            class="btn btn-warning btn-sm">Edit</button>
                                    <button onclick="changePassword(<?php echo $row['id']; ?>, '<?php echo $row['username']; ?>')" 
                                            class="btn btn-info btn-sm">Password</button>
                                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                    <button onclick="deleteUser(<?php echo $row['id']; ?>)" 
                                            class="btn btn-danger btn-sm">Hapus</button>
                                    <?php
    endif; ?>
                                </td>
                            </tr>
                            <?php
endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; backdrop-filter: blur(4px);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 35px; border-radius: 20px; width: 90%; max-width: 600px; max-height: 90%; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #1a202c;">Perbarui Data User</h2>
                <button onclick="closeEditModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #a0aec0;">&times;</button>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-control-stack">
                        <label for="edit_username">Username</label>
                        <input type="text" id="edit_username" name="username" required>
                    </div>
                    <div class="form-control-stack">
                        <label for="edit_nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="edit_nama_lengkap" name="nama_lengkap" required>
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-control-stack">
                        <label for="edit_email">Email</label>
                        <input type="email" id="edit_email" name="email">
                    </div>
                    <div class="form-control-stack">
                        <label for="edit_role">Role Akses</label>
                        <select id="edit_role" name="role" required>
                            <option value="admin">Administrator</option>
                            <option value="kasir">Staff Kasir</option>
                            <option value="gudang">Staff Gudang</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" style="flex: 2; padding: 12px; border-radius: 8px; font-weight: 700;">Simpan Perubahan</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary" style="flex: 1; padding: 12px; border-radius: 8px;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="passwordModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; backdrop-filter: blur(4px);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 35px; border-radius: 20px; width: 90%; max-width: 400px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #1a202c;">Ubah Password</h2>
                <button onclick="closePasswordModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #a0aec0;">&times;</button>
            </div>
            <form method="POST" id="passwordForm">
                <input type="hidden" name="action" value="change_password">
                <input type="hidden" name="id" id="password_user_id">
                
                <div class="form-control-stack">
                    <label>Username Pengguna:</label>
                    <input type="text" id="password_username" readonly style="background: #f1f5f9; border-color: #cbd5e1; color: #64748b; font-weight: 600;">
                </div>
                
                <div class="form-control-stack">
                    <label for="new_password">Password Baru</label>
                    <input type="password" id="new_password" name="new_password" required placeholder="Ketik password baru">
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" style="flex: 2; padding: 12px; border-radius: 8px; font-weight: 700;">Ubah Password</button>
                    <button type="button" onclick="closePasswordModal()" class="btn btn-secondary" style="flex: 1; padding: 12px; border-radius: 8px;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editUser(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_username').value = data.username;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_role').value = data.role;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function changePassword(id, username) {
            document.getElementById('password_user_id').value = id;
            document.getElementById('password_username').value = username;
            document.getElementById('new_password').value = '';
            document.getElementById('passwordModal').style.display = 'block';
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').style.display = 'none';
        }

        function deleteUser(id) {
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        document.getElementById('editModal').onclick = function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        }

        document.getElementById('passwordModal').onclick = function(e) {
            if (e.target === this) {
                closePasswordModal();
            }
        }
    </script>
</body>
</html>

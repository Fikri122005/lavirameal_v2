<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Barang.php';
require_once 'models/KategoriBarang.php';

$database = new Database();
$db = $database->getConnection();

$barang = new Barang($db);
$kategori = new KategoriBarang($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $barang->kode_barang = sanitizeInput($_POST['kode_barang']);
                $barang->nama_barang = sanitizeInput($_POST['nama_barang']);
                $barang->kategori_id = sanitizeInput($_POST['kategori_id']);
                $barang->satuan = sanitizeInput($_POST['satuan']);
                $barang->harga_beli = sanitizeInput($_POST['harga_beli']);
                $barang->harga_jual = sanitizeInput($_POST['harga_jual']);
                $barang->diskon = sanitizeInput($_POST['diskon'] ?? 0);
                $barang->stok = sanitizeInput($_POST['stok']);
                $barang->stok_minimum = sanitizeInput($_POST['stok_minimum']);
                $barang->tanggal_expired = sanitizeInput($_POST['tanggal_expired']);
                $barang->deskripsi = sanitizeInput($_POST['deskripsi']);

                if ($barang->create()) {
                    $message = 'Data Barang berhasil ditambahkan!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal menambahkan data Barang!';
                    $message_type = 'error';
                }
                break;

            case 'update':
                $barang->id = sanitizeInput($_POST['id']);
                $barang->kode_barang = sanitizeInput($_POST['kode_barang']);
                $barang->nama_barang = sanitizeInput($_POST['nama_barang']);
                $barang->kategori_id = sanitizeInput($_POST['kategori_id']);
                $barang->satuan = sanitizeInput($_POST['satuan']);
                $barang->harga_beli = sanitizeInput($_POST['harga_beli']);
                $barang->harga_jual = sanitizeInput($_POST['harga_jual']);
                $barang->diskon = sanitizeInput($_POST['diskon'] ?? 0);
                $barang->stok = sanitizeInput($_POST['stok']);
                $barang->stok_minimum = sanitizeInput($_POST['stok_minimum']);
                $barang->tanggal_expired = sanitizeInput($_POST['tanggal_expired']);
                $barang->deskripsi = sanitizeInput($_POST['deskripsi']);

                if ($barang->update()) {
                    $message = 'Data Barang berhasil diperbarui!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal memperbarui data Barang!';
                    $message_type = 'error';
                }
                break;

            case 'delete':
                $barang->id = sanitizeInput($_POST['id']);
                if ($barang->delete()) {
                    $message = 'Data Barang berhasil dihapus!';
                    $message_type = 'success';
                }
                else {
                    $message = 'Gagal menghapus data Barang!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all Barang
$stmt = $barang->readAll();

// Get all Kategori for dropdown
$kategori_stmt = $kategori->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        /* Specific Styles to pixel-perfectly match the requested UI */
        .form-grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px 30px;
        }

        .form-control-stack {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 12px;
        }

        .form-control-stack label {
            font-size: 11px;
            font-weight: 700;
            color: #333;
            text-transform: capitalize;
        }

        .form-control-stack input, 
        .form-control-stack select, 
        .form-control-stack textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 12px;
            background-color: #fff;
            color: #333;
            transition: all 0.2s;
        }

        .form-control-stack input:focus,
        .form-control-stack select:focus,
        .form-control-stack textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .form-full-row {
            grid-column: span 2;
        }

        .professional-card {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .card-title-main {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            margin-bottom: 16px;
        }

        .primary-indigo-btn {
            background-color: #6366f1; /* Exactly like the screenshot */
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.3px;
            color: rgba(255, 255, 255, 0.9);
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .primary-indigo-btn:hover {
            background-color: #4f46e5;
        }

        /* Adjusting Table for better fit */
        .badge-pill {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php
$role = $_SESSION['user_role'];
require_once 'sidebar.php';
?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Manajemen Barang</h1>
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

            <!-- Content Area -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php
endif; ?>

                <!-- Form Section Matching the Screenshot -->
                <div class="professional-card">
                    <h2 class="card-title-main">Tambah barang Baru</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="form-grid-layout">
                            <!-- Row 1 -->
                            <div class="form-control-stack">
                                <label>Kode barang</label>
                                <input type="text" name="kode_barang" required>
                            </div>
                            <div class="form-control-stack">
                                <label>Nama barang</label>
                                <input type="text" name="nama_barang" required>
                            </div>

                            <!-- Row 2 -->
                            <div class="form-control-stack">
                                <label>Kategori</label>
                                <select name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while ($row = $kategori_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_kategori']; ?></option>
                                    <?php
endwhile; ?>
                                </select>
                            </div>
                            <div class="form-control-stack">
                                <label>Satuan</label>
                                <input type="text" name="satuan" placeholder="cth: tablet, botol, kapsul" required>
                            </div>

                            <!-- Row 3 -->
                            <div class="form-control-stack">
                                <label>Harga Beli</label>
                                <input type="number" name="harga_beli" required min="0">
                            </div>
                            <div class="form-control-stack">
                                <label>Harga Jual</label>
                                <input type="number" name="harga_jual" required min="0">
                            </div>

                            <!-- Row 4 -->
                            <div class="form-control-stack">
                                <label>Stok</label>
                                <input type="number" name="stok" required min="0">
                            </div>
                            <div class="form-control-stack">
                                <label>Stok Minimum</label>
                                <input type="number" name="stok_minimum" required min="0">
                            </div>

                            <!-- Row 5 (Full Width) -->
                            <div class="form-control-stack form-full-row">
                                <label>Tanggal Expired</label>
                                <input type="date" name="tanggal_expired">
                            </div>

                            <!-- Row 6 (Full Width) -->
                            <div class="form-control-stack form-full-row">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" rows="4"></textarea>
                            </div>
                        </div>

                        <div style="margin-top: 10px;">
                            <button type="submit" class="primary-indigo-btn">Tambah barang</button>
                        </div>
                    </form>
                </div>

                <!-- Product Inventory List -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Inventori Barang</h3>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Satuan</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Diskon</th>
                                    <th>Stok</th>
                                    <th>Min. Stok</th>
                                    <th>Expired</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #1a202c;"><?php echo $row['kode_barang']; ?></td>
                                        <td><?php echo $row['nama_barang']; ?></td>
                                        <td><span class="badge" style="background: #f1f5f9; color: #475569; padding: 4px 10px;"><?php echo $row['nama_kategori']; ?></span></td>
                                        <td><?php echo $row['satuan']; ?></td>
                                        <td><?php echo formatCurrency($row['harga_beli']); ?></td>
                                        <td style="font-weight: 600;"><?php echo formatCurrency($row['harga_jual']); ?></td>
                                        <td><?php echo formatCurrency($row['diskon'] ?? 0); ?></td>
                                        <td>
                                            <span class="badge <?php echo $row['stok'] <= $row['stok_minimum'] ? 'badge-danger' : 'badge-success'; ?>">
                                                <?php echo $row['stok']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['stok_minimum']; ?></td>
                                        <td>
                                            <?php
    if ($row['tanggal_expired']) {
        $expired = strtotime($row['tanggal_expired']);
        $now = time();
        $days_left = ($expired - $now) / (60 * 60 * 24);

        if ($days_left < 0) {
            echo '<span class="badge badge-danger">Expired</span>';
        }
        elseif ($days_left <= 30) {
            echo '<span class="badge badge-warning">' . date('d/M/Y', $expired) . '</span>';
        }
        else {
            echo date('d/M/Y', $expired);
        }
    }
    else {
        echo '-';
    }
?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px;">
                                                <button onclick="editBarang(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="btn btn-warning btn-sm" style="min-width: auto;">Edit</button>
                                                <button onclick="deleteBarang(<?php echo $row['id']; ?>)" class="btn btn-danger btn-sm" style="min-width: auto;">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Barang Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; backdrop-filter: blur(4px);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 40px; border-radius: 24px; width: 95%; max-width: 800px; max-height: 90%; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #edf2f7;">
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: #1a202c;">Perbarui Data Barang</h2>
                <button onclick="closeEditModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #a0aec0;">&times;</button>
            </div>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-grid-layout">
                    <div class="form-control-stack">
                        <label>Kode Barang</label>
                        <input type="text" id="edit_kode_barang" name="kode_barang" required>
                    </div>
                    <div class="form-control-stack">
                        <label>Nama Barang</label>
                        <input type="text" id="edit_nama_barang" name="nama_barang" required>
                    </div>

                    <div class="form-control-stack">
                        <label>Kategori</label>
                        <select id="edit_kategori_id" name="kategori_id" required>
                            <?php
$kategori_stmt = $kategori->readAll();
while ($row = $kategori_stmt->fetch(PDO::FETCH_ASSOC)):
?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_kategori']; ?></option>
                            <?php
endwhile; ?>
                        </select>
                    </div>
                    <div class="form-control-stack">
                        <label>Satuan</label>
                        <input type="text" id="edit_satuan" name="satuan" required>
                    </div>

                    <div class="form-control-stack">
                        <label>Harga Beli</label>
                        <input type="number" id="edit_harga_beli" name="harga_beli" required min="0">
                    </div>
                    <div class="form-control-stack">
                        <label>Harga Jual</label>
                        <input type="number" id="edit_harga_jual" name="harga_jual" required min="0">
                    </div>

                    <div class="form-control-stack">
                        <label>Jumlah Stok</label>
                        <input type="number" id="edit_stok" name="stok" required min="0">
                    </div>
                    <div class="form-control-stack">
                        <label>Stok Minimum</label>
                        <input type="number" id="edit_stok_minimum" name="stok_minimum" required min="0">
                    </div>

                    <div class="form-control-stack form-full-row">
                        <label>Tgl Expired</label>
                        <input type="date" id="edit_tanggal_expired" name="tanggal_expired">
                    </div>

                    <div class="form-control-stack form-full-row">
                        <label>Deskripsi</label>
                        <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 2rem;">
                    <button type="submit" class="primary-indigo-btn" style="flex: 2; padding: 12px; font-size: 14px;">Simpan Perubahan</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary" style="flex: 1; padding: 12px;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editBarang(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_kode_barang').value = data.kode_barang;
            document.getElementById('edit_nama_barang').value = data.nama_barang;
            document.getElementById('edit_kategori_id').value = data.kategori_id;
            document.getElementById('edit_satuan').value = data.satuan;
            document.getElementById('edit_harga_beli').value = data.harga_beli;
            document.getElementById('edit_harga_jual').value = data.harga_jual;
            document.getElementById('edit_stok').value = data.stok;
            document.getElementById('edit_stok_minimum').value = data.stok_minimum;
            document.getElementById('edit_tanggal_expired').value = data.tanggal_expired;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteBarang(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data Barang ini?')) {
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
    </script>
</body>
</html>

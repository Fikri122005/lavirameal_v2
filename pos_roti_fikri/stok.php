<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Barang.php';

$database = new Database();
$db = $database->getConnection();

$barang = new Barang($db);

$message = '';
$message_type = '';

// Handle stock adjustment
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'adjust_stock') {
    $barang_id = sanitizeInput($_POST['barang_id']);
    $adjustment = sanitizeInput($_POST['adjustment']);
    $reason = sanitizeInput($_POST['reason']);

    if ($barang->updateStok($barang_id, $adjustment)) {
        // Log stock adjustment (optional)
        $message = 'Stok berhasil disesuaikan!';
        $message_type = 'success';
    }
    else {
        $message = 'Gagal menyesuaikan stok!';
        $message_type = 'error';
    }
}

// Get filter parameters
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

// Get barang data based on filter
switch ($filter) {
    case 'low_stock':
        $query = "SELECT o.*, k.nama_kategori 
                  FROM barang o
                  LEFT JOIN kategori_barang k ON o.kategori_id = k.id
                  WHERE o.stok <= o.stok_minimum
                  ORDER BY o.nama_barang";
        break;
    case 'expired':
        $query = "SELECT o.*, k.nama_kategori 
                  FROM barang o
                  LEFT JOIN kategori_barang k ON o.kategori_id = k.id
                  WHERE o.tanggal_expired <= CURDATE()
                  ORDER BY o.nama_barang";
        break;
    case 'expiring_soon':
        $query = "SELECT o.*, k.nama_kategori 
                  FROM barang o
                  LEFT JOIN kategori_barang k ON o.kategori_id = k.id
                  WHERE o.tanggal_expired <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  AND o.tanggal_expired > CURDATE()
                  ORDER BY o.tanggal_expired";
        break;
    default:
        if (!empty($search)) {
            $stmt = $barang->search($search);
        }
        else {
            $stmt = $barang->readAll();
        }
        break;
}

if (isset($query)) {
    $stmt = $db->prepare($query);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <!-- Font Awesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <h1>Manajemen Stok</h1>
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

                <!-- Filter Section -->
                <div class="premium-card">
                    <h3 class="card-header-title">Filter Stok Barang</h3>
                    <form method="GET" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
                        <div class="form-control-stack" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                            <label for="filter">Status Stok:</label>
                            <select id="filter" name="filter" onchange="this.form.submit()">
                                <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>Semua barang</option>
                                <option value="low_stock" <?php echo $filter === 'low_stock' ? 'selected' : ''; ?>>Stok Minimum</option>
                                <option value="expired" <?php echo $filter === 'expired' ? 'selected' : ''; ?>>Sudah Expired</option>
                                <option value="expiring_soon" <?php echo $filter === 'expiring_soon' ? 'selected' : ''; ?>>Akan Expired (30 hari)</option>
                            </select>
                        </div>
                        <div class="form-control-stack" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                            <label for="search">Cari Nama/Kode:</label>
                            <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Nama atau kode barang">
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary" style="padding: 11px 25px; border-radius: 8px; font-weight: 600;">Filter</button>
                            <a href="stok.php" class="btn btn-secondary" style="padding: 11px 25px; border-radius: 8px; font-weight: 600;">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- Stock Adjustment Form -->
                <div class="premium-card">
                    <h3 class="card-header-title">Penyesuaian Stok Manual</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="adjust_stock">
                        
                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div class="form-control-stack">
                                <label for="barang_id">Pilih barang</label>
                                <select id="barang_id" name="barang_id" required>
                                    <option value="">Pilih barang</option>
                                    <?php
$barang_stmt = $barang->readAll();
while ($row = $barang_stmt->fetch(PDO::FETCH_ASSOC)):
?>
                                        <option value="<?php echo $row['id']; ?>">
                                            <?php echo $row['nama_barang'] . ' (Stok: ' . $row['stok'] . ')'; ?>
                                        </option>
                                    <?php
endwhile; ?>
                                </select>
                            </div>
                            <div class="form-control-stack">
                                <label for="adjustment">Jumlah Penyesuaian (+/-)</label>
                                <input type="number" id="adjustment" name="adjustment" required 
                                       placeholder="cth: 10 atau -5" step="1">
                                <small style="color: #64748b; font-size: 11px;">Gunakan tanda + untuk tambah, - untuk kurang</small>
                            </div>
                        </div>
                        
                        <div class="form-control-stack">
                            <label for="reason">Alasan Penyesuaian</label>
                            <textarea id="reason" name="reason" rows="2" required 
                                      placeholder="Contoh: Koreksi stok, barang rusak, pengembalian, dll"></textarea>
                        </div>
                        
                        <div style="margin-top: 10px;">
                            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; border-radius: 8px; font-weight: 700;">Sesuaikan Stok</button>
                        </div>
                    </form>
                </div>

                <!-- Stock Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Stok barang</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Stok Min</th>
                                <th>Status</th>
                                <th>Expired</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['kode_barang']; ?></td>
                                <td><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['nama_kategori']; ?></td>
                                <td>
                                    <span class="badge <?php echo $row['stok'] <= $row['stok_minimum'] ? 'badge-danger' : 'badge-success'; ?>">
                                        <?php echo $row['stok']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['stok_minimum']; ?></td>
                                <td>
                                    <?php
    if ($row['stok'] <= 0) {
        echo '<span class="badge badge-danger">Habis</span>';
    }
    elseif ($row['stok'] <= $row['stok_minimum']) {
        echo '<span class="badge badge-warning">Minimal</span>';
    }
    else {
        echo '<span class="badge badge-success">Aman</span>';
    }
?>
                                </td>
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
            echo '<span class="badge badge-warning">' . date('d/m/Y', $expired) . '</span>';
        }
        else {
            echo date('d/m/Y', $expired);
        }
    }
    else {
        echo '-';
    }
?>
                                </td>
                                <td><?php echo formatCurrency($row['harga_beli']); ?></td>
                                <td><?php echo formatCurrency($row['harga_jual']); ?></td>
                            </tr>
                            <?php
endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

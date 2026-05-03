<?php
require_once 'config/config.php';
requireLogin();

// Include models
require_once 'models/User.php';
require_once 'models/Barang.php';
require_once 'models/Penjualan.php';
require_once 'models/Pembelian.php';

$database = new Database();
$db = $database->getConnection();

// Get dashboard data based on user role
$role = $_SESSION['user_role'];
$stats = [];

if ($role === 'admin' || $role === 'kasir') {
    // Get penjualan stats
    $penjualan = new Penjualan($db);
    $total_penjualan_hari = $penjualan->getTotalPenjualanHari();
    $total_penjualan_bulan = $penjualan->getTotalPenjualanBulan();
    $total_transaksi_hari = $penjualan->getTotalTransaksiHari();
}

if ($role === 'admin' || $role === 'gudang') {
    // Get barang stats
    $barang = new Barang($db);
    $total_barang = $barang->getTotalbarang();
    $barang_expired = $barang->getbarangExpired();
    $stok_minimum = $barang->getStokMinimum();

    // Get pembelian stats
    $pembelian = new Pembelian($db);
    $total_pembelian_bulan = $pembelian->getTotalPembelianBulan();
}

// Get recent activities
$recent_penjualan = [];
$recent_pembelian = [];

if ($role === 'admin' || $role === 'kasir') {
    $stmt = $penjualan->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_penjualan[] = $row;
    }
}

if ($role === 'admin' || $role === 'gudang') {
    $stmt = $pembelian->readRecent(5);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $recent_pembelian[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <!-- Font Awesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <?php
require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <div class="user-details" style="text-align: right;">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <!-- Welcome Message -->
                <div class="alert alert-info">
                    Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>! 
                    Anda login sebagai <strong><?php echo ucfirst($_SESSION['user_role']); ?></strong>.
                </div>

                <!-- Dashboard Cards -->
                <div class="dashboard-grid">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="dashboard-card border-left-primary" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <div class="card-icon primary" style="width: 65px; height: 65px; border-radius: 18px; margin-bottom: 10px;">
                            <i class="fas fa-money-bill-wave" style="font-size: 28px;"></i>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px;">Penjualan Hari Ini</div>
                            <div class="card-value" style="font-size: 24px; font-weight: 800;"><?php echo formatCurrency($total_penjualan_hari ?? 0); ?></div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="background: #ecfdf5; color: #10b981; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                ↑ 12% dari kemarin
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-success" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <div class="card-icon success" style="width: 65px; height: 65px; border-radius: 18px; margin-bottom: 10px;">
                            <i class="fas fa-shopping-cart" style="font-size: 28px;"></i>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px;">Transaksi Hari Ini</div>
                            <div class="card-value" style="font-size: 32px; font-weight: 800;"><?php echo $total_transaksi_hari ?? 0; ?></div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="background: #f0fdf4; color: #16a34a; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Struk Tercetak
                            </span>
                        </div>
                    </div>
                    <?php
endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="dashboard-card border-left-warning" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <div class="card-icon warning" style="width: 65px; height: 65px; border-radius: 18px; margin-bottom: 10px;">
                            <i class="fas fa-bread-slice" style="font-size: 28px;"></i>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px;">Total Barang</div>
                            <div class="card-value" style="font-size: 32px; font-weight: 800;"><?php echo $total_barang ?? 0; ?></div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="background: #fffbeb; color: #d97706; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Item Tersedia
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-danger" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <!-- Image on Top (Compact) -->
                        <div style="background: #fff; width: 65px; height: 65px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; box-shadow: 0 5px 15px rgba(239, 68, 68, 0.05); border: 1px solid #fecaca;">
                            <img src="assets/image/grafik.png" alt="Stok Minimum" style="width: 40px; height: 40px; object-fit: contain;">
                        </div>
                        
                        <!-- Premium Typography (Compact) -->
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px; color: #64748b; font-weight: 700; text-transform: uppercase;">Stok Minimum</div>
                            <div class="card-value" style="font-size: 32px; font-weight: 800; color: #1e293b; line-height: 1; margin: 2px 0;"><?php echo $stok_minimum ?? 0; ?></div>
                        </div>

                        <!-- Footer Tag (Compact) -->
                        <div style="margin-top: 8px;">
                            <span style="background: #fff1f2; color: #ef4444; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase; border: 1px solid #fee2e2;">
                                Restok Segera
                            </span>
                        </div>
                    </div>
                    <?php
endif; ?>

                    <?php if ($role === 'admin'): ?>
                    <div class="dashboard-card border-left-info" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <div class="card-icon info" style="width: 65px; height: 65px; border-radius: 18px; margin-bottom: 10px;">
                            <i class="fas fa-chart-line" style="font-size: 28px;"></i>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px;">Penjualan Bulan Ini</div>
                            <div class="card-value" style="font-size: 24px; font-weight: 800;"><?php echo formatCurrency($total_penjualan_bulan ?? 0); ?></div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="background: #f0f9ff; color: #0284c7; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Omzet Berjalan
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-secondary" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15px; min-height: 180px;">
                        <div class="card-icon primary" style="width: 65px; height: 65px; border-radius: 18px; margin-bottom: 10px;">
                            <i class="fas fa-box" style="font-size: 28px;"></i>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <div class="card-title" style="font-size: 10px; letter-spacing: 1px;">Pembelian Bulan Ini</div>
                            <div class="card-value" style="font-size: 24px; font-weight: 800;"><?php echo formatCurrency($total_pembelian_bulan ?? 0); ?></div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="background: #f5f3ff; color: #6366f1; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Pengadaan Stok
                            </span>
                        </div>
                    </div>
                    <?php
endif; ?>
                </div>

                <!-- Recent Activities -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
                    <?php if ($role === 'admin' || $role === 'kasir'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Penjualan Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_penjualan)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data penjualan</p>
                            <?php
    else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Transaksi</th>
                                            <th>Total</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_penjualan as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_transaksi']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                        </tr>
                                        <?php
        endforeach; ?>
                                    </tbody>
                                </table>
                            <?php
    endif; ?>
                        </div>
                    </div>
                    <?php
endif; ?>

                    <?php if ($role === 'admin' || $role === 'gudang'): ?>
                    <div class="table-container">
                        <div class="table-header">
                            <h3 class="table-title">Pembelian Terbaru</h3>
                        </div>
                        <div style="padding: 0;">
                            <?php if (empty($recent_pembelian)): ?>
                                <p style="padding: 20px; text-align: center; color: #666;">Tidak ada data pembelian</p>
                            <?php
    else: ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No. Faktur</th>
                                            <th>Total</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_pembelian as $row): ?>
                                        <tr>
                                            <td><?php echo $row['no_faktur']; ?></td>
                                            <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                        </tr>
                                        <?php
        endforeach; ?>
                                    </tbody>
                                </table>
                            <?php
    endif; ?>
                        </div>
                    </div>
                    <?php
endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

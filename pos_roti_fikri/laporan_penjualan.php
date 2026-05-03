<?php
require_once 'config/config.php';
requireRole(['admin', 'kasir']);

require_once 'models/Penjualan.php';

$database = new Database();
$db = $database->getConnection();

$penjualan = new Penjualan($db);

// Get filter parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // First day of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Today

// Get laporan data
$stmt = $penjualan->getLaporanPenjualan($start_date, $end_date);

// Calculate summary
$total_penjualan = 0;
$total_diskon = 0;
$total_transaksi = 0;
$laporan_data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $total_penjualan += $row['total_harga'];
    $total_diskon += $row['diskon'] ?? 0;
    $total_transaksi++;
    $laporan_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <!-- Font Awesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <h1>Laporan Penjualan</h1>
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
                <!-- Filter Section -->
                <div class="filter-card">
                    <h3 class="filter-title">Filter Laporan</h3>
                    <form method="GET" class="filter-form">
                        <div class="filter-group">
                            <label for="start_date">Tanggal Mulai:</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="filter-group">
                            <label for="end_date">Tanggal Selesai:</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak</button>
                        </div>
                    </form>
                </div>

                <!-- Summary Cards -->
                <div class="dashboard-grid report-grid">
                    <div class="dashboard-card border-left-primary" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon primary" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                            <i class="fas fa-money-bill-wave" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Total Penjualan</div>
                        <div class="card-value" style="font-size: 28px; font-weight: 800;"><?php echo formatCurrency($total_penjualan); ?></div>
                        <div class="card-subtitle" style="font-size: 11px; margin-top: 8px;">
                            Periode: <?php echo date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date)); ?>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-success" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon success" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                            <i class="fas fa-receipt" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Total Transaksi</div>
                        <div class="card-value" style="font-size: 32px; font-weight: 800;"><?php echo $total_transaksi; ?></div>
                        <div class="card-subtitle" style="font-size: 11px; margin-top: 8px;">
                            Jumlah transaksi terdaftar
                        </div>
                    </div>

                    <div class="dashboard-card border-left-warning" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon warning" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);">
                            <i class="fas fa-chart-line" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Rata-rata per Transaksi</div>
                        <div class="card-value" style="font-size: 26px; font-weight: 800;"><?php echo $total_transaksi > 0 ? formatCurrency($total_penjualan / $total_transaksi) : 'Rp 0'; ?></div>
                        <div class="card-subtitle" style="font-size: 11px; margin-top: 8px;">
                            Nilai rata-rata penjualan
                        </div>
                    </div>

                    <div class="dashboard-card border-left-danger" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon danger" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                            <i class="fas fa-tag" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Total Diskon</div>
                        <div class="card-value" style="font-size: 28px; font-weight: 800;"><?php echo formatCurrency($total_diskon); ?></div>
                        <div class="card-subtitle" style="font-size: 11px; margin-top: 8px;">
                            Total diskon diberikan
                        </div>
                    </div>
                </div>

                <!-- Laporan Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Detail Laporan Penjualan</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Kasir</th>
                                <th>Diskon</th>
                                <th>Total Harga</th>
                                <th>Total Bayar</th>
                                <th>Kembalian</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan_data)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 20px; color: #666;">
                                        Tidak ada data penjualan untuk periode yang dipilih
                                    </td>
                                </tr>
                            <?php
else: ?>
                                <?php foreach ($laporan_data as $row): ?>
                                <tr>
                                    <td><?php echo $row['no_transaksi']; ?></td>
                                    <td><?php echo $row['kasir']; ?></td>
                                    <td><?php echo formatCurrency($row['diskon'] ?? 0); ?></td>
                                    <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                    <td><?php echo formatCurrency($row['total_bayar']); ?></td>
                                    <td><?php echo formatCurrency($row['kembalian']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penjualan'])); ?></td>
                                    <td>
                                        <a href="struk.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-info btn-sm" target="_blank">Struk</a>
                                    </td>
                                </tr>
                                <?php
    endforeach; ?>
                            <?php
endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <style>
        .report-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        
        @media (max-width: 768px) {
            .report-grid {
                grid-template-columns: 1fr !important;
            }
        }

        @media print {
            .sidebar, .top-nav, .form-container, .btn {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
            }
            
            .content {
                padding: 0 !important;
            }
            
            .table-container {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
            
            .dashboard-grid {
                display: none !important;
            }
        }
    </style>
</body>
</html>

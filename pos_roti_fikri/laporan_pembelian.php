<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Pembelian.php';

$database = new Database();
$db = $database->getConnection();

$pembelian = new Pembelian($db);

// Get filter parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // First day of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Today

// Get laporan data
$stmt = $pembelian->getLaporanPembelian($start_date, $end_date);

// Calculate summary
$total_pembelian = 0;
$total_transaksi = 0;
$total_pending = 0;
$total_completed = 0;
$laporan_data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $total_pembelian += $row['total_harga'];
    $total_transaksi++;
    if ($row['status'] === 'pending') {
        $total_pending++;
    }
    else {
        $total_completed++;
    }
    $laporan_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian - <?php echo APP_NAME; ?></title>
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
                <h1>Laporan Pembelian</h1>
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
                <div class="form-container" style="margin-bottom: 30px; padding: 25px;">
                    <h3 style="margin-bottom: 20px; font-size: 16px; font-weight: 700;">Filter Laporan Pembelian</h3>
                    <form method="GET" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
                        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                            <label for="start_date" style="font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px; display: block;">Tanggal Mulai:</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 14px;">
                        </div>
                        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                            <label for="end_date" style="font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px; display: block;">Tanggal Selesai:</label>
                            <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 14px;">
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary" style="padding: 10px 25px; border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <button type="button" onclick="window.print()" class="btn btn-secondary" style="padding: 10px 25px; border-radius: 8px; font-weight: 600;">
                                <i class="fas fa-print"></i> Cetak
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Summary Cards -->
                <div class="dashboard-grid report-grid" style="margin-bottom: 30px;">
                    <div class="dashboard-card border-left-primary" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon primary" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                            <i class="fas fa-money-bill-wave" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Total Pembelian</div>
                        <div class="card-value" style="font-size: 28px; font-weight: 800;"><?php echo formatCurrency($total_pembelian); ?></div>
                        <div style="margin-top: 8px;">
                            <span style="background: #f0fdf4; color: #16a34a; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Nilai Investasi
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-success" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon success" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                            <i class="fas fa-shopping-cart" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Total Transaksi</div>
                        <div class="card-value" style="font-size: 32px; font-weight: 800;"><?php echo $total_transaksi; ?></div>
                        <div style="margin-top: 8px;">
                            <span style="background: #eff6ff; color: #3b82f6; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Struk Pembelian
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-warning" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon warning" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);">
                            <i class="fas fa-chart-line" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Rata-rata</div>
                        <div class="card-value" style="font-size: 26px; font-weight: 800;"><?php echo $total_transaksi > 0 ? formatCurrency($total_pembelian / $total_transaksi) : 'Rp 0'; ?></div>
                        <div style="margin-top: 8px;">
                            <span style="background: #fffbeb; color: #d97706; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                Rerata per Faktur
                            </span>
                        </div>
                    </div>

                    <div class="dashboard-card border-left-danger" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px;">
                        <div class="card-icon danger" style="width: 60px; height: 60px; border-radius: 15px; margin-bottom: 12px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                            <i class="fas fa-check-double" style="font-size: 26px;"></i>
                        </div>
                        <div class="card-title" style="font-size: 11px; letter-spacing: 0.8px; margin-bottom: 5px;">Status Selesai</div>
                        <div class="card-value" style="font-size: 32px; font-weight: 800;"><?php echo $total_completed; ?> <span style="font-size: 14px; color: #64748b;">/ <?php echo $total_transaksi; ?></span></div>
                        <div style="margin-top: 8px;">
                            <span style="background: <?php echo $total_pending > 0 ? '#fff1f2' : '#f0fdf4'; ?>; color: <?php echo $total_pending > 0 ? '#ef4444' : '#16a34a'; ?>; padding: 4px 12px; border-radius: 50px; font-weight: 800; font-size: 9px; text-transform: uppercase;">
                                <?php echo $total_pending; ?> Pending
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Laporan Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Detail Laporan Pembelian</h3>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No. Faktur</th>
                                <th>Vendor</th>
                                <th>User</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan_data)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px; color: #666;">
                                        Tidak ada data pembelian untuk periode yang dipilih
                                    </td>
                                </tr>
                            <?php
else: ?>
                                <?php foreach ($laporan_data as $row): ?>
                                <tr>
                                    <td><?php echo $row['no_faktur']; ?></td>
                                    <td><?php echo $row['nama_vendor'] ?? '-'; ?></td>
                                    <td><?php echo $row['user_name'] ?? '-'; ?></td>
                                    <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['status'] === 'completed' ? 'badge-success' : 'badge-warning'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                    <td>
                                        <a href="pembelian.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-info btn-sm" target="_blank">Detail</a>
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


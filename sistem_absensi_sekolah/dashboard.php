<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

require_once __DIR__ . '/models/Siswa.php';
require_once __DIR__ . '/models/Kelas.php';
require_once __DIR__ . '/models/Guru.php';
require_once __DIR__ . '/models/Jadwal.php';
require_once __DIR__ . '/models/Absensi.php';

$siswaModel = new Siswa();
$kelasModel = new Kelas();
$guruModel = new Guru();
$jadwalModel = new Jadwal();
$absensiModel = new Absensi();

$pageTitle = 'Dashboard';
$userRole = $_SESSION['user_role'] ?? $_SESSION['role'] ?? 'user';

// Tentukan teks selamat datang
$namaPengguna = $_SESSION['nama'] ?? 'Pengguna';

if ($userRole === 'admin') {
    $welcomeText = "Administrator";
} else {
    $welcomeText = $namaPengguna;
}


// Ambil statistik
$statsSiswa = $siswaModel->getStatistik();
$statsKelas = $kelasModel->getStatistik();
$statsGuru = $guruModel->getStatistik();
$statsJadwal = $jadwalModel->countAll();

// Data absensi hari ini
$tanggalHariIni = date('Y-m-d');
$absensiHariIni = $absensiModel->getLaporan(null, null, null, null);
$absensiHariIni = array_filter($absensiHariIni, function($a) use ($tanggalHariIni) {
    return $a['tanggal'] === $tanggalHariIni;
});

// Statistik absensi hari ini
$totalAbsenHariIni = count($absensiHariIni);
$hadirHariIni = 0;
$sakitHariIni = 0;
$izinHariIni = 0;
$alfaHariIni = 0;

foreach ($absensiHariIni as $a) {
    if ($a['status'] === 'hadir') $hadirHariIni++;
    elseif ($a['status'] === 'sakit') $sakitHariIni++;
    elseif ($a['status'] === 'izin') $izinHariIni++;
    elseif ($a['status'] === 'alfa') $alfaHariIni++;
}

// Jadwal hari ini
$hariIni = ['Minggu' => 'Sunday', 'Senin' => 'Monday', 'Selasa' => 'Tuesday', 'Rabu' => 'Wednesday', 
            'Kamis' => 'Thursday', 'Jumat' => 'Friday', 'Sabtu' => 'Saturday'];
$namaHariIni = array_search(date('l'), $hariIni);
$jadwalHariIni = $jadwalModel->getByHari($namaHariIni);

include __DIR__ . '/layout/header.php';
?>

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 6px solid;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.12);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .stat-card-content {
        position: relative;
        z-index: 1;
    }

    .stat-card.primary {
        border-left-color: #2563eb;
        background: #eff6ff;
    }

    .stat-card.success {
        border-left-color: #10b981;
        background: #ecfdf5;
    }

    .stat-card.warning {
        border-left-color: #f59e0b;
        background: #fffbeb;
    }

    .stat-card.danger {
        border-left-color: #dc2626;
        background: #fef2f2;
    }

    .stat-card.info {
        border-left-color: #0891b2;
        background: #f0f9ff;
    }

    .stat-card.secondary {
        border-left-color: #7c3aed;
        background: #faf5ff;
    }

    .stat-label {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .stat-icon {
        font-size: 24px;
        opacity: 0.25;
        position: absolute;
        top: 15px;
        right: 20px;
    }

    .dashboard-section {
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #2563eb;
    }

    .chart-container {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .table-small {
        font-size: 13px;
    }

    .table-small th {
        background: #f5f5f5;
        font-weight: 600;
    }

    .table-small td {
        padding: 10px;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-success {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .badge-warning {
        background: #fff3e0;
        color: #e65100;
    }

    .badge-danger {
        background: #ffebee;
        color: #c62828;
    }

    .badge-info {
        background: #e3f2fd;
        color: #1565c0;
    }

    .quick-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: white;
        border: 1px solid #e1e4e8;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s;
        margin-bottom: 10px;
        margin-right: 10px;
    }

    .quick-link:hover {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
        display: block;
    }

    @media (max-width: 768px) {
        .dashboard-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-card {
            padding: 15px;
        }
    }
</style>

<!-- Main Dashboard Content -->
<div style="background: #f8f9fa; padding: 0;">
    <!-- Welcome Banner -->
    <div class="dashboard-section" style="margin-top: 5px; margin-bottom: 35px">
        <div style="background: #eff6ff; padding: 20px; border-radius: 10px; border-left: 6px solid #2563eb; display: flex; gap: 15px; align-items: flex-start"> 
            Selamat Datang, <strong style="color: #1e293b;"><?php echo $welcomeText; ?>!</strong>
        </div>
    </div>


    <!-- Statistics Cards -->
    <div style="padding: 0 30px">
        <div class="dashboard-grid">
            <!-- Total Siswa -->
            <div class="stat-card primary">
                <div class="stat-icon" style="color: #2563eb;"><i class="fas fa-users"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Total Siswa</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $statsSiswa['total'] ?? 0; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        <span style="color: #f59e0b; font-weight: 600"><?php echo $statsSiswa['laki_laki'] ?? 0; ?></span> L • 
                        <span style="color: #dc2626; font-weight: 600"><?php echo $statsSiswa['perempuan'] ?? 0; ?></span> P
                    </div>
                </div>
            </div>

            <!-- Total Guru -->
            <div class="stat-card success">
                <div class="stat-icon" style="color: #10b981;"><i class="fas fa-chalkboard-user"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Total Guru</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $statsGuru['total'] ?? 0; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        Guru pengajar aktif
                    </div>
                </div>
            </div>

            <!-- Total Kelas -->
            <div class="stat-card warning">
                <div class="stat-icon" style="color: #f59e0b;"><i class="fas fa-door-open"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Total Kelas</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $statsKelas['total_kelas'] ?? 0; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        Jumlah kelas tersedia
                    </div>
                </div>
            </div>

            <!-- Total Jadwal -->
            <div class="stat-card danger">
                <div class="stat-icon" style="color: #dc2626;"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Total Jadwal</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $statsJadwal; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        Jadwal pelajaran
                    </div>
                </div>
            </div>

            <!-- Absensi Hari Ini - Hadir -->
            <div class="stat-card info">
                <div class="stat-icon" style="color: #0891b2;"><i class="fas fa-check-circle"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Hadir Hari Ini</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $hadirHariIni; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        Dari <?php echo $totalAbsenHariIni; ?> data
                    </div>
                </div>
            </div>

            <!-- Absensi Hari Ini - Alfa -->
            <div class="stat-card secondary">
                <div class="stat-icon" style="color: #7c3aed;"><i class="fas fa-times-circle"></i></div>
                <div class="stat-card-content">
                    <div class="stat-label">Alfa Hari Ini</div>
                    <div class="stat-number" style="color: #1e293b;"><?php echo $alfaHariIni; ?></div>
                    <div style="font-size: 12px; color: #64748b">
                        Tidak hadir tanpa keterangan
                    </div>
                </div>
            </div>
        </div>

        <!-- Absensi Summary Hari Ini -->
        <?php if ($userRole === 'admin'): ?>
        <div class="dashboard-section" style="margin-top: 30px">
            <div class="section-title">
                <i class="fas fa-chart-pie"></i> Ringkasan Absensi Hari Ini
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px">
                <div style="background: white; padding: 20px; border-radius: 10px; border-top: 5px solid #10b981; text-align: center">
                    <div style="font-size: 28px; font-weight: bold; color: #10b981; margin-bottom: 5px"><?php echo $hadirHariIni; ?></div>
                    <div style="color: #64748b; font-size: 13px">Hadir</div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border-top: 5px solid #f59e0b; text-align: center">
                    <div style="font-size: 28px; font-weight: bold; color: #f59e0b; margin-bottom: 5px"><?php echo $sakitHariIni; ?></div>
                    <div style="color: #64748b; font-size: 13px">Sakit</div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border-top: 5px solid #0891b2; text-align: center">
                    <div style="font-size: 28px; font-weight: bold; color: #0891b2; margin-bottom: 5px"><?php echo $izinHariIni; ?></div>
                    <div style="color: #64748b; font-size: 13px">Izin</div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 10px; border-top: 5px solid #dc2626; text-align: center">
                    <div style="font-size: 28px; font-weight: bold; color: #dc2626; margin-bottom: 5px"><?php echo $alfaHariIni; ?></div>
                    <div style="color: #64748b; font-size: 13px">Alfa</div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Jadwal Hari Ini -->
        <?php if (!empty($jadwalHariIni)): ?>
        <div class="dashboard-section" style="margin-top: 30px">
            <div class="section-title">
                <i class="fas fa-clock"></i> Jadwal Hari Ini - <?php echo $namaHariIni; ?>, <?php echo date('d M Y'); ?>
            </div>
            
            <div class="chart-container">
                <div style="overflow-x: auto">
                    <table class="table-small">
                        <thead>
                            <tr>
                                <th>Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Guru</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwalHariIni as $j): ?>
                            <tr>
                                <td style="font-weight: 600"><?php echo substr($j['jam_mulai'], 0, 5); ?> - <?php echo substr($j['jam_selesai'], 0, 5); ?></td>
                                <td><?php echo htmlspecialchars($j['mata_pelajaran'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($j['nama_kelas'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($j['guru_nama'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($j['nama_ruangan'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions (Admin Only) -->
        <?php if ($userRole === 'admin'): ?>
        <div class="dashboard-section" style="margin-top: 30px">
            <div class="section-title">
                <i class="fas fa-bolt"></i> Akses Cepat
            </div>
            
            <div style="display: flex; gap: 10px; flex-wrap: wrap">
                <a href="<?php echo BASE_URL; ?>siswa.php" class="quick-link">
                    <i class="fas fa-user-plus"></i> Tambah Siswa
                </a>
                <a href="<?php echo BASE_URL; ?>guru.php" class="quick-link">
                    <i class="fas fa-user-plus"></i> Tambah Guru
                </a>
                <a href="<?php echo BASE_URL; ?>jadwal_token.php" class="quick-link">
                    <i class="fas fa-ticket-alt"></i> Buat Token
                </a>
                <a href="<?php echo BASE_URL; ?>absensi.php" class="quick-link">
                    <i class="fas fa-check-square"></i> Data Absensi
                </a>
                <a href="<?php echo BASE_URL; ?>laporan.php" class="quick-link">
                    <i class="fas fa-chart-line"></i> Lihat Laporan
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Info Box -->
        
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
<?php
/**
 * Sidebar Navigation Component - FIXED VERSION
 * - Uses BASE_URL constant dari config
 * - Menggunakan session keys: 'nama_lengkap'|'nama' dan 'user_role'|'role'
 * - Active link detection berdasarkan current request URI
 * - FIXED: Menu Wali Kelas sekarang aktif dengan sempurna
 */

if (!defined('BASE_URL')) {
    if (file_exists(__DIR__ . '/../config/config.php')) {
        require_once __DIR__ . '/../config/config.php';
    }
}

$userRole = $_SESSION['user_role'] ?? $_SESSION['role'] ?? 'user';
$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');

/**
 * Check if current page is active - IMPROVED VERSION
 */
function _is_active($candidates) {
    global $currentUri, $currentScript;
    $list = is_array($candidates) ? $candidates : [$candidates];
    
    foreach ($list as $cand) {
        if (trim($cand) === '') continue;
        
        // Extract filename dari candidate
        $candScript = basename($cand);
        
        // Match exact filename
        if ($candScript === $currentScript) {
            return true;
        }
        
        // Fallback: Check URI contains candidate path
        $candPath = '/' . ltrim($cand, '/');
        if (strpos($currentUri, $candPath) !== false) {
            return true;
        }
    }
    
    return false;
}

$sidebar_active_claimed = false;

function _is_active_once($candidates) {
    global $sidebar_active_claimed;
    if ($sidebar_active_claimed) return false;
    
    $res = _is_active($candidates);
    if ($res) $sidebar_active_claimed = true;
    
    return $res;
}
?>

<aside class="app-sidebar" role="navigation" aria-label="Sidebar">
    <div class="user">
        <strong>SISTEM ABSENSI SEKOLAH</strong>
    </div>

    <nav>
        <!-- Dashboard -->
        <a href="<?php echo BASE_URL; ?>dashboard.php" 
           class="menu-dashboard <?php echo _is_active_once('dashboard.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> 
            <span class="label-text">Dashboard</span>
        </a>

        <!-- Admin Menu -->
        <?php if ($userRole === 'admin'): ?>
            <!-- Master Data Section -->
            
            <a href="<?php echo BASE_URL; ?>siswa.php" 
               class="menu-siswa <?php echo _is_active_once('siswa.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> 
                <span class="label-text">Siswa</span>
            </a>

            <a href="<?php echo BASE_URL; ?>guru.php" 
               class="menu-guru <?php echo _is_active_once('guru.php') ? 'active' : ''; ?>">
                <i class="fas fa-chalkboard-user"></i> 
                <span class="label-text">Guru</span>
            </a>

            <a href="<?php echo BASE_URL; ?>kelas.php" 
               class="menu-kelas <?php echo _is_active_once('kelas.php') ? 'active' : ''; ?>">
                <i class="fas fa-door-open"></i> 
                <span class="label-text">Kelas</span>
            </a>

            <a href="<?php echo BASE_URL; ?>pelajaran.php" 
               class="menu-pelajaran <?php echo _is_active_once('pelajaran.php') ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> 
                <span class="label-text">Pelajaran</span>
            </a>

            <a href="<?php echo BASE_URL; ?>ruangan.php" 
               class="menu-ruangan <?php echo _is_active_once('ruangan.php') ? 'active' : ''; ?>">
                <i class="fas fa-school"></i> 
                <span class="label-text">Ruangan</span>
            </a>

            <!-- Jadwal & Token Section -->
            <a href="<?php echo BASE_URL; ?>jadwal.php" 
               class="menu-jadwal <?php echo _is_active_once('jadwal.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> 
                <span class="label-text">Jadwal Pelajaran</span>
            </a>

            <a href="<?php echo BASE_URL; ?>jadwal_token.php" 
               class="menu-token <?php echo _is_active_once('jadwal_token.php') ? 'active' : ''; ?>">
                <i class="fas fa-ticket-alt"></i> 
                <span class="label-text">Token Absensi</span>
            </a>

            <!-- FIXED: Wali Kelas Menu -->
            <a href="<?php echo BASE_URL; ?>wali_kelas.php" 
               class="menu-wali <?php echo _is_active_once('wali_kelas.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> 
                <span class="label-text">Wali Kelas</span>
            </a>

            <!-- Absensi Section -->
            <a href="<?php echo BASE_URL; ?>absensi_siswa.php" 
               class="menu-absensi-siswa <?php echo _is_active_once('absensi_siswa.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-check"></i> 
                <span class="label-text">Absensi Siswa</span>
            </a>

            <a href="<?php echo BASE_URL; ?>absensi_guru.php" 
               class="menu-absensi-guru <?php echo _is_active_once('absensi_guru.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-check"></i> 
                <span class="label-text">Absensi Guru</span>
            </a>

            <a href="<?php echo BASE_URL; ?>absensi.php" 
               class="menu-absensi <?php echo _is_active_once('absensi.php') ? 'active' : ''; ?>">
                <i class="fas fa-check-square"></i> 
                <span class="label-text">Data Absensi</span>
            </a>

            <a href="<?php echo BASE_URL; ?>laporan.php" 
               class="menu-laporan <?php echo _is_active_once('laporan.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> 
                <span class="label-text">Laporan</span>
            </a>

            <!-- Settings Section -->
            <a href="<?php echo BASE_URL; ?>user.php" 
               class="menu-user <?php echo _is_active_once('user.php') ? 'active' : ''; ?>">
                <i class="fas fa-users-cog"></i> 
                <span class="label-text">Pengguna</span>
            </a>
        <?php endif; ?>

         <!-- Guru Menu -->
        <?php if ($userRole === 'guru'): ?>

            <a href="<?php echo BASE_URL; ?>siswa.php" 
               class="menu-siswa <?php echo _is_active_once('siswa.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> 
                <span class="label-text">Siswa</span>
            </a>

             <a href="<?php echo BASE_URL; ?>kelas.php" 
               class="menu-kelas <?php echo _is_active_once('kelas.php') ? 'active' : ''; ?>">
                <i class="fas fa-door-open"></i> 
                <span class="label-text">Kelas</span>
            </a>

            <!-- Jadwal & Token Section -->
            <a href="<?php echo BASE_URL; ?>jadwal.php" 
               class="menu-jadwal <?php echo _is_active_once('jadwal.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> 
                <span class="label-text">Jadwal Pelajaran</span>
            </a>

            <a href="<?php echo BASE_URL; ?>jadwal_token.php" 
               class="menu-token <?php echo _is_active_once('jadwal_token.php') ? 'active' : ''; ?>">
                <i class="fas fa-ticket-alt"></i> 
                <span class="label-text">Token Absensi</span>
            </a>

            <!-- Absensi Section -->
            <a href="<?php echo BASE_URL; ?>absensi_siswa.php" 
               class="menu-absensi-siswa <?php echo _is_active_once('absensi_siswa.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-check"></i> 
                <span class="label-text">Absensi Siswa</span>
            </a>

            <a href="<?php echo BASE_URL; ?>absensi_guru.php" 
               class="menu-absensi-guru <?php echo _is_active_once('absensi_guru.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-check"></i> 
                <span class="label-text">Absensi Guru</span>
            </a>

            <a href="<?php echo BASE_URL; ?>absensi.php" 
               class="menu-absensi <?php echo _is_active_once('absensi.php') ? 'active' : ''; ?>">
                <i class="fas fa-check-square"></i> 
                <span class="label-text">Data Absensi</span>
            </a>

            <a href="<?php echo BASE_URL; ?>laporan.php" 
               class="menu-laporan <?php echo _is_active_once('laporan.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> 
                <span class="label-text">Laporan</span>
            </a>

        <?php endif; ?>
            
            <!-- Siswa Menu -->
        <?php if ($userRole === 'siswa'): ?>

            <a href="<?php echo BASE_URL; ?>absensi_siswa.php" 
               class="menu-absensi-siswa <?php echo _is_active_once('absensi_siswa.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-check"></i> 
                <span class="label-text">Absensi Siswa</span>
            </a>
           
            <a href="<?php echo BASE_URL; ?>jadwal.php" 
               class="menu-jadwal <?php echo _is_active_once('jadwal.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> 
                <span class="label-text">Jadwal Pelajaran</span>
            </a>

        <?php endif; ?>

        <!-- Logout -->
        <a href="<?php echo BASE_URL; ?>logout.php" 
           style="margin-top: 20px; color: rgba(255,255,255,0.9);" 
           class="menu-logout">
            <i class="fas fa-sign-out-alt"></i> 
            <span class="label-text">Keluar</span>
        </a>
    </nav>
</aside>
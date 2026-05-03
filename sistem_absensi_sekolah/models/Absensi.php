<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Absensi Model
 * Mengelola data absensi siswa per jadwal pelajaran
 */
class Absensi extends ModelBase {
    protected $table = 'absensi';
    protected $primaryKey = 'id_absen';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua absensi dengan informasi lengkap
     */
    public function allWithRelations(): array {
        $sql = 'SELECT 
                    a.id_absen,
                    a.id_siswa,
                    a.id_jadwal,
                    a.id_ruangan,
                    a.tanggal,
                    a.jam_absen,
                    a.status,
                    s.nis,
                    s.nama as siswa_nama,
                    s.jenis_kelamin,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `absensi` a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON a.id_ruangan = r.id_ruangan
                ORDER BY a.tanggal DESC, a.jam_absen DESC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil absensi berdasarkan jadwal
     */
    public function getByJadwal($id_jadwal, $tanggal = null): array {
        $sql = 'SELECT 
                    a.id_absen,
                    a.id_siswa,
                    a.id_jadwal,
                    a.id_ruangan,
                    a.tanggal,
                    a.jam_absen,
                    a.status,
                    s.nis,
                    s.nama as siswa_nama,
                    s.jenis_kelamin,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `absensi` a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON a.id_ruangan = r.id_ruangan
                WHERE a.id_jadwal = :id_jadwal';
        
        if ($tanggal) {
            $sql .= ' AND a.tanggal = :tanggal';
        }
        
        $sql .= ' ORDER BY a.jam_absen ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        if ($tanggal) {
            $stmt->bindValue(':tanggal', $tanggal);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil absensi berdasarkan siswa
     */
    public function getBySiswa($id_siswa, $tanggal_mulai = null, $tanggal_akhir = null): array {
        $sql = 'SELECT 
                    a.id_absen,
                    a.id_siswa,
                    a.id_jadwal,
                    a.id_ruangan,
                    a.tanggal,
                    a.jam_absen,
                    a.status,
                    s.nis,
                    s.nama as siswa_nama,
                    s.jenis_kelamin,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `absensi` a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON a.id_ruangan = r.id_ruangan
                WHERE a.id_siswa = :id_siswa';
        
        if ($tanggal_mulai) {
            $sql .= ' AND a.tanggal >= :tanggal_mulai';
        }
        if ($tanggal_akhir) {
            $sql .= ' AND a.tanggal <= :tanggal_akhir';
        }
        
        $sql .= ' ORDER BY a.tanggal DESC, a.jam_absen DESC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        if ($tanggal_mulai) {
            $stmt->bindValue(':tanggal_mulai', $tanggal_mulai);
        }
        if ($tanggal_akhir) {
            $stmt->bindValue(':tanggal_akhir', $tanggal_akhir);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil absensi berdasarkan kelas
     */
    public function getByKelas($id_kelas, $tanggal_mulai = null, $tanggal_akhir = null): array {
        $sql = 'SELECT 
                    a.id_absen,
                    a.id_siswa,
                    a.id_jadwal,
                    a.id_ruangan,
                    a.tanggal,
                    a.jam_absen,
                    a.status,
                    s.nis,
                    s.nama as siswa_nama,
                    s.jenis_kelamin,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `absensi` a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON a.id_ruangan = r.id_ruangan
                WHERE k.id_kelas = :id_kelas';
        
        if ($tanggal_mulai) {
            $sql .= ' AND a.tanggal >= :tanggal_mulai';
        }
        if ($tanggal_akhir) {
            $sql .= ' AND a.tanggal <= :tanggal_akhir';
        }
        
        $sql .= ' ORDER BY a.tanggal DESC, s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        if ($tanggal_mulai) {
            $stmt->bindValue(':tanggal_mulai', $tanggal_mulai);
        }
        if ($tanggal_akhir) {
            $stmt->bindValue(':tanggal_akhir', $tanggal_akhir);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cek apakah siswa sudah absen untuk jadwal dan tanggal tertentu
     */
    public function isAlreadyAbsent($id_siswa, $id_jadwal, $tanggal): bool {
        $sql = 'SELECT id_absen FROM `absensi` 
                WHERE id_siswa = :id_siswa 
                AND id_jadwal = :id_jadwal 
                AND tanggal = :tanggal
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        $stmt->bindValue(':tanggal', $tanggal);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Tambah absensi baru
     */
    public function addAbsensi($id_siswa, $id_jadwal, $id_ruangan, $tanggal, $jam_absen, $status): bool {
        if ($this->isAlreadyAbsent($id_siswa, $id_jadwal, $tanggal)) {
            return false;
        }

        $data = [
            'id_siswa' => $id_siswa,
            'id_jadwal' => $id_jadwal,
            'id_ruangan' => $id_ruangan,
            'tanggal' => $tanggal,
            'jam_absen' => $jam_absen,
            'status' => $status
        ];

        return $this->create($data) !== false;
    }

    /**
     * Ambil statistik absensi per siswa
     */
    public function getStatistikSiswa($id_siswa): array {
        $sql = 'SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN status = "alfa" THEN 1 ELSE 0 END) as alfa
                FROM `absensi`
                WHERE id_siswa = :id_siswa';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total' => 0,
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alfa' => 0
        ];
    }

    /**
     * Ambil statistik absensi per jadwal
     */
    public function getStatistikJadwal($id_jadwal, $tanggal = null): array {
        $sql = 'SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN status = "alfa" THEN 1 ELSE 0 END) as alfa
                FROM `absensi`
                WHERE id_jadwal = :id_jadwal';
        
        if ($tanggal) {
            $sql .= ' AND tanggal = :tanggal';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        if ($tanggal) {
            $stmt->bindValue(':tanggal', $tanggal);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total' => 0,
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alfa' => 0
        ];
    }

    /**
     * Hitung persentase kehadiran siswa
     */
    public function getPersentaseKehadiran($id_siswa): float {
        $sql = 'SELECT 
                    ROUND(SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) as persentase
                FROM `absensi`
                WHERE id_siswa = :id_siswa';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['persentase'] ?? 0;
    }

    /**
     * Ambil laporan absensi dengan filter lengkap
     * Menggabungkan data dari tabel absensi dan absensi_siswa
     */
    public function getLaporan($id_kelas = null, $id_siswa = null, $id_guru = null, $tanggal_mulai = null, $tanggal_akhir = null): array {
        try {
            $results = [];
            
            // Query untuk tabel absensi (lama)
            $sql1 = 'SELECT 
                        a.id_absen,
                        a.id_siswa,
                        a.id_jadwal,
                        a.id_ruangan,
                        a.tanggal,
                        a.jam_absen,
                        a.status,
                        s.nis,
                        s.nama as siswa_nama,
                        s.jenis_kelamin,
                        j.hari,
                        j.jam_mulai,
                        j.jam_selesai,
                        p.mata_pelajaran,
                        k.nama_kelas,
                        g.nama as guru_nama,
                        r.nama_ruangan
                    FROM `absensi` a
                    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                    LEFT JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                    LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                    LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                    LEFT JOIN guru g ON j.id_guru = g.id_guru
                    LEFT JOIN ruangan r ON a.id_ruangan = r.id_ruangan
                    WHERE 1=1';
            
            $params1 = [];
            
            if ($id_kelas) {
                $sql1 .= ' AND k.id_kelas = ?';
                $params1[] = $id_kelas;
            }
            if ($id_siswa) {
                $sql1 .= ' AND a.id_siswa = ?';
                $params1[] = $id_siswa;
            }
            if ($id_guru) {
                $sql1 .= ' AND j.id_guru = ?';
                $params1[] = $id_guru;
            }
            if ($tanggal_mulai) {
                $sql1 .= ' AND a.tanggal >= ?';
                $params1[] = $tanggal_mulai;
            }
            if ($tanggal_akhir) {
                $sql1 .= ' AND a.tanggal <= ?';
                $params1[] = $tanggal_akhir;
            }
            
            $sql1 .= ' ORDER BY a.tanggal DESC, a.jam_absen DESC';
            
            $stmt1 = $this->db->prepare($sql1);
            $stmt1->execute($params1);
            $results1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);
            $results = array_merge($results, $results1);
            
            // Query untuk tabel absensi_siswa (baru)
            $sql2 = 'SELECT 
                        ab.id_absen,
                        ab.id_siswa,
                        ab.id_jadwal,
                        ab.id_ruangan,
                        ab.tanggal,
                        ab.jam_absen,
                        ab.status,
                        s.nis,
                        s.nama as siswa_nama,
                        s.jenis_kelamin,
                        j.hari,
                        j.jam_mulai,
                        j.jam_selesai,
                        p.mata_pelajaran,
                        k.nama_kelas,
                        g.nama as guru_nama,
                        r.nama_ruangan
                    FROM `absensi_siswa` ab
                    LEFT JOIN siswa s ON ab.id_siswa = s.id_siswa
                    LEFT JOIN kelas k ON s.kelas = k.id_kelas
                    LEFT JOIN jadwal j ON ab.id_jadwal = j.id_jadwal
                    LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                    LEFT JOIN guru g ON j.id_guru = g.id_guru
                    LEFT JOIN ruangan r ON ab.id_ruangan = r.id_ruangan
                    WHERE 1=1';
            
            $params2 = [];
            
            if ($id_kelas) {
                $sql2 .= ' AND k.id_kelas = ?';
                $params2[] = $id_kelas;
            }
            if ($id_siswa) {
                $sql2 .= ' AND ab.id_siswa = ?';
                $params2[] = $id_siswa;
            }
            if ($id_guru) {
                $sql2 .= ' AND j.id_guru = ?';
                $params2[] = $id_guru;
            }
            if ($tanggal_mulai) {
                $sql2 .= ' AND ab.tanggal >= ?';
                $params2[] = $tanggal_mulai;
            }
            if ($tanggal_akhir) {
                $sql2 .= ' AND ab.tanggal <= ?';
                $params2[] = $tanggal_akhir;
            }
            
            $sql2 .= ' ORDER BY ab.tanggal DESC, ab.jam_absen DESC';
            
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute($params2);
            $results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
            $results = array_merge($results, $results2);
            
            // Urutkan hasil gabungan berdasarkan tanggal dan jam
            usort($results, function($a, $b) {
                $dateCompare = strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? '');
                if ($dateCompare !== 0) {
                    return $dateCompare;
                }
                return strcmp($b['jam_absen'] ?? '', $a['jam_absen'] ?? '');
            });
            
            return $results;
            
        } catch (Exception $e) {
            error_log("Error in getLaporan: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update status absensi
     * Mendukung update di tabel absensi dan absensi_siswa
     */
    public function updateStatus($id_absen, $status): bool {
        $validStatus = ['hadir', 'sakit', 'izin', 'alfa', 'ijin', 'alpha'];
        $status = strtolower($status);
        
        // Normalisasi status
        if ($status === 'ijin') $status = 'izin';
        if ($status === 'alpha') $status = 'alfa';
        
        if (!in_array($status, ['hadir', 'sakit', 'izin', 'alfa'])) {
            return false;
        }
        
        try {
            // Coba update di tabel absensi dulu
            $stmt = $this->db->prepare("UPDATE absensi SET status = ? WHERE id_absen = ?");
            $stmt->execute([$status, $id_absen]);
            
            if ($stmt->rowCount() > 0) {
                return true;
            }
            
            // Jika tidak ada di absensi, coba update di absensi_siswa
            $stmt = $this->db->prepare("UPDATE absensi_siswa SET status = ? WHERE id_absen = ?");
            $stmt->execute([$status, $id_absen]);
            
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            error_log("Error in updateStatus: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus absensi
     * Mendukung delete dari tabel absensi dan absensi_siswa
     */
    public function delete($id_absen): bool {
        try {
            // Coba delete dari tabel absensi dulu
            $stmt = $this->db->prepare("DELETE FROM absensi WHERE id_absen = ?");
            $stmt->execute([$id_absen]);
            
            if ($stmt->rowCount() > 0) {
                return true;
            }
            
            // Jika tidak ada di absensi, coba delete dari absensi_siswa
            $stmt = $this->db->prepare("DELETE FROM absensi_siswa WHERE id_absen = ?");
            $stmt->execute([$id_absen]);
            
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            error_log("Error in delete: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Format status absensi
     */
    public function formatStatus($status) {
        $statuses = [
            'hadir' => 'Hadir',
            'sakit' => 'Sakit',
            'izin' => 'Izin',
            'alfa' => 'Alfa'
        ];
        return $statuses[$status] ?? '-';
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadge($status) {
        $badges = [
            'hadir' => '<span style="background: #e8f5e9; color: #2e7d32; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;">Hadir</span>',
            'sakit' => '<span style="background: #fff3e0; color: #e65100; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;">Sakit</span>',
            'izin' => '<span style="background: #e3f2fd; color: #1565c0; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;">Izin</span>',
            'alfa' => '<span style="background: #ffebee; color: #c62828; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;">Alfa</span>'
        ];
        return $badges[$status] ?? '-';
    }
}
?>
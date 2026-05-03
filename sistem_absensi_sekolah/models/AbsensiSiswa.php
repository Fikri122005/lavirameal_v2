<?php
/**
 * Model: AbsensiSiswa
 * Handle semua operasi untuk absensi siswa
 * 
 * Fixed: Menggunakan bind dengan format yang kompatibel
 */

require_once __DIR__ . '/../config/config.php';

class AbsensiSiswa {
    private $db;
    private $table = 'absensi_siswa';

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    
    /**
     * Validasi dan input absensi dengan token
     */
    public function inputAbsensi($id_siswa, $id_jadwal, $id_ruangan, $tanggal, $token) {
        try {
            // 1. VALIDASI TOKEN
            $tokenValid = $this->validateToken($id_jadwal, $token, $tanggal);
            if (!$tokenValid) {
                return [
                    'success' => false,
                    'message' => 'Token tidak valid, sudah expired, atau tidak sesuai dengan jadwal.'
                ];
            }

            // 2. CEK DUPLIKAT ABSENSI
            $stmt = $this->db->prepare("
                SELECT id_absen FROM absensi_siswa
                WHERE id_siswa = ? AND id_jadwal = ? AND DATE(tanggal) = ?
                LIMIT 1
            ");
            $stmt->execute([$id_siswa, $id_jadwal, $tanggal]);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Siswa sudah absen di jadwal ini pada tanggal yang sama.'
                ];
            }

            // 3. INSERT ABSENSI
            $stmt = $this->db->prepare("
                INSERT INTO absensi_siswa (id_siswa, id_jadwal, id_ruangan, tanggal, token_used, status, jam_absen, keterangan)
                VALUES (?, ?, ?, ?, ?, 'hadir', NOW(), ?)
            ");
            
            $keterangan = 'Absensi masuk melalui token';
            $result = $stmt->execute([
                $id_siswa,
                $id_jadwal,
                $id_ruangan,
                $tanggal,
                $token,
                $keterangan
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Absensi berhasil dicatat. Status: Hadir'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal menyimpan data absensi.'
                ];
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Validasi token untuk jadwal tertentu
     */
    private function validateToken($id_jadwal, $token, $tanggal) {
        try {
            $stmt = $this->db->prepare("
                SELECT jt.id_token, jt.token, jt.tgl_berlaku, jt.tgl_expire, j.id_jadwal
                FROM jadwal_token jt
                JOIN jadwal j ON jt.id_jadwal = j.id_jadwal
                WHERE j.id_jadwal = ? 
                  AND jt.token = ?
                  AND DATE(jt.tgl_berlaku) <= ?
                  AND DATE(jt.tgl_expire) >= ?
                LIMIT 1
            ");
            
            $stmt->execute([$id_jadwal, $token, $tanggal, $tanggal]);
            return $stmt->rowCount() > 0;
            
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * ✅ FIXED: Ambil semua absensi dengan relasi
     * Menggunakan prepared statement untuk menghindari error quote()
     */
    public function allWithRelations($id_kelas = null, $tanggal = null) {
        try {
            $query = "
                SELECT 
                    ab.id_absen,
                    ab.id_siswa,
                    ab.id_jadwal,
                    ab.id_ruangan,
                    ab.tanggal,
                    ab.token_used,
                    ab.status,
                    ab.jam_absen,
                    ab.keterangan,
                    s.nis,
                    s.nama as siswa_nama,
                    k.nama_kelas,
                    p.mata_pelajaran,
                    r.nama_ruangan
                FROM absensi_siswa ab
                JOIN siswa s ON ab.id_siswa = s.id_siswa
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                LEFT JOIN jadwal j ON ab.id_jadwal = j.id_jadwal
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN ruangan r ON ab.id_ruangan = r.id_ruangan
                WHERE 1=1
            ";

            $params = [];

            if ($id_kelas) {
                $query .= " AND k.id_kelas = ?";
                $params[] = $id_kelas;
            }

            if ($tanggal) {
                $query .= " AND DATE(ab.tanggal) = ?";
                $params[] = $tanggal;
            }

            $query .= " ORDER BY ab.tanggal DESC, ab.jam_absen DESC";

            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error in allWithRelations: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update status absensi
     */
    public function update($id_absen, $status, $keterangan = '') {
        try {
            $stmt = $this->db->prepare("
                UPDATE absensi_siswa
                SET status = ?, keterangan = ?
                WHERE id_absen = ?
            ");
            return $stmt->execute([$status, $keterangan, $id_absen]);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Hapus absensi
     */
    public function delete($id_absen) {
        try {
            $stmt = $this->db->prepare("DELETE FROM absensi_siswa WHERE id_absen = ?");
            return $stmt->execute([$id_absen]);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Ambil statistik absensi hari ini
     */
    public function getStatisticToday($tanggal = null) {
        try {
            if (!$tanggal) {
                $tanggal = date('Y-m-d');
            }

            $query = "
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha,
                    SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN status = 'ijin' THEN 1 ELSE 0 END) as ijin
                FROM absensi_siswa
                WHERE DATE(tanggal) = ?
            ";

            $stmt = $this->db->prepare($query);
            $stmt->execute([$tanggal]);
            $result = $stmt->fetch();

            return [
                'total' => $result['total'] ?? 0,
                'hadir' => $result['hadir'] ?? 0,
                'alpha' => $result['alpha'] ?? 0,
                'sakit' => $result['sakit'] ?? 0,
                'ijin' => $result['ijin'] ?? 0
            ];
            
        } catch (Exception $e) {
            error_log("Error in getStatisticToday: " . $e->getMessage());
            return ['total' => 0, 'hadir' => 0, 'alpha' => 0, 'sakit' => 0, 'ijin' => 0];
        }
    }

    /**
     * Cari absensi siswa hari ini
     */
    public function findAbsensiToday($id_siswa, $id_jadwal, $tanggal) {
        try {
            $stmt = $this->db->prepare("
                SELECT id_absen FROM absensi_siswa
                WHERE id_siswa = ? AND id_jadwal = ? AND DATE(tanggal) = ?
            ");
            $stmt->execute([$id_siswa, $id_jadwal, $tanggal]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Find absensi by ID
     */
    public function findById($id_absen) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM absensi_siswa WHERE id_absen = ?");
            $stmt->execute([$id_absen]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Find siswa by ID (untuk validasi NIS)
     */
    public function findSiswaById($id_siswa) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
            $stmt->execute([$id_siswa]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
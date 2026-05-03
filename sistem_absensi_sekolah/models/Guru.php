<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Guru Model
 * Mengelola data guru
 */
class Guru extends ModelBase {
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua guru
     */
    public function allWithRelations(): array {
        // Check if id_guru column exists in akun_guru table
        $hasIdGuru = false;
        try {
            $checkCol = $this->db->query("SHOW COLUMNS FROM akun_guru LIKE 'id_guru'");
            $hasIdGuru = $checkCol->rowCount() > 0;
        } catch (Exception $e) {
            // Table might not exist or column doesn't exist
        }
        
        if ($hasIdGuru) {
            // Use EXISTS subquery to check if account exists
            $sql = 'SELECT 
                        g.id_guru,
                        g.nip,
                        g.nuptk,
                        g.nama,
                        g.jenis_kelamin,
                        g.alamat,
                        g.telepon,
                        g.tgl_lahir,
                        CASE WHEN EXISTS (
                            SELECT 1 FROM akun_guru ag WHERE ag.id_guru = g.id_guru
                        ) THEN 1 ELSE 0 END as has_account,
                        COUNT(DISTINCT j.id_jadwal) as total_jadwal
                    FROM `guru` g
                    LEFT JOIN jadwal j ON g.id_guru = j.id_guru
                    GROUP BY g.id_guru, g.nip, g.nuptk, g.nama, g.jenis_kelamin, g.alamat, g.telepon, g.tgl_lahir
                    ORDER BY g.nama ASC';
        } else {
            // If id_guru doesn't exist, assume no accounts (or use different relation)
            $sql = 'SELECT 
                        g.id_guru,
                        g.nip,
                        g.nuptk,
                        g.nama,
                        g.jenis_kelamin,
                        g.alamat,
                        g.telepon,
                        g.tgl_lahir,
                        0 as has_account,
                        COUNT(DISTINCT j.id_jadwal) as total_jadwal
                    FROM `guru` g
                    LEFT JOIN jadwal j ON g.id_guru = j.id_guru
                    GROUP BY g.id_guru, g.nip, g.nuptk, g.nama, g.jenis_kelamin, g.alamat, g.telepon, g.tgl_lahir
                    ORDER BY g.nama ASC';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari guru berdasarkan NIP
     */
    public function getByNip($nip) {
        $sql = 'SELECT * FROM `guru` WHERE nip = :nip LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nip', $nip);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cari guru berdasarkan nama
     */
    public function searchByNama($nama): array {
        $sql = 'SELECT * FROM `guru` 
                WHERE nama LIKE :nama
                ORDER BY nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama', '%' . $nama . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil statistik guru
     */
    public function getStatistik(): array {
        $sql = 'SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN jenis_kelamin = "L" THEN 1 ELSE 0 END) as laki_laki,
                    SUM(CASE WHEN jenis_kelamin = "P" THEN 1 ELSE 0 END) as perempuan
                FROM `guru`';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total' => 0,
            'laki_laki' => 0,
            'perempuan' => 0
        ];
    }

    /**
     * Hitung total guru
     */
    public function countAll(): int {
        $sql = 'SELECT COUNT(*) as total FROM `guru`';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Ambil guru dengan detail lengkap (termasuk akun)
     */
    public function findWithAccount($id_guru) {
        // Don't use id_akun_guru as it may not exist in current database
        $sql = 'SELECT 
                    g.id_guru,
                    g.nip,
                    g.nuptk,
                    g.nama,
                    g.jenis_kelamin,
                    g.alamat,
                    g.telepon,
                    g.tgl_lahir,
                    a.username
                FROM `guru` g
                LEFT JOIN akun_guru a ON g.id_guru = a.id_guru
                WHERE g.id_guru = :id_guru
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil jadwal guru
     */
    public function getJadwalGuru($id_guru): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    r.nama_ruangan
                FROM jadwal j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE j.id_guru = :id_guru
                ORDER BY j.hari ASC, j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung jadwal guru
     */
    public function countJadwalGuru($id_guru): int {
        $sql = 'SELECT COUNT(*) as total FROM jadwal WHERE id_guru = :id_guru';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Ambil guru yang memiliki akun
     */
    public function getYangMemilikiAkun(): array {
        $sql = 'SELECT DISTINCT
                    g.id_guru,
                    g.nip,
                    g.nuptk,
                    g.nama,
                    g.jenis_kelamin,
                    g.alamat,
                    g.telepon,
                    g.tgl_lahir,
                    a.username
                FROM `guru` g
                INNER JOIN akun_guru a ON g.id_guru = a.id_guru
                ORDER BY g.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil guru yang belum memiliki akun
     */
    public function getYangBelumMemilikiAkun(): array {
        $sql = 'SELECT 
                    g.id_guru,
                    g.nip,
                    g.nuptk,
                    g.nama,
                    g.jenis_kelamin,
                    g.alamat,
                    g.telepon,
                    g.tgl_lahir
                FROM `guru` g
                WHERE g.id_guru NOT IN (
                    SELECT id_guru FROM akun_guru
                )
                ORDER BY g.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cek apakah NIP sudah ada
     */
    public function isNipExists($nip, $excludeId = null): bool {
        $sql = 'SELECT id_guru FROM `guru` WHERE nip = :nip';
        
        if ($excludeId) {
            $sql .= ' AND id_guru != :exclude_id';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nip', $nip);
        
        if ($excludeId) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Tambah guru baru
     */
    public function addGuru($nip, $nama, $jenis_kelamin, $nuptk = null, $tgl_lahir = null, $alamat = null, $telepon = null): bool {
        $data = [
            'nip' => $nip,
            'nuptk' => $nuptk,
            'nama' => $nama,
            'jenis_kelamin' => $jenis_kelamin,
            'tgl_lahir' => $tgl_lahir,
            'alamat' => $alamat,
            'telepon' => $telepon
        ];
        
        return $this->create($data) !== false;
    }

    /**
     * Update informasi guru
     */
    public function updateGuru($id_guru, $data): bool {
        $validFields = ['nip', 'nuptk', 'nama', 'jenis_kelamin', 'tgl_lahir', 'alamat', 'telepon'];
        $filteredData = [];
        
        foreach ($validFields as $field) {
            if (isset($data[$field])) {
                $filteredData[$field] = $data[$field];
            }
        }
        
        if (empty($filteredData)) {
            return false;
        }
        
        return $this->update($id_guru, $filteredData);
    }

    /**
     * Ambil guru dengan filter (laporan)
     */
    public function getLaporan($jenis_kelamin = null, $search = null): array {
        $sql = 'SELECT 
                    g.id_guru,
                    g.nip,
                    g.nuptk,
                    g.nama,
                    g.jenis_kelamin,
                    g.alamat,
                    g.telepon,
                    g.tgl_lahir,
                    COUNT(j.id_jadwal) as total_jadwal
                FROM `guru` g
                LEFT JOIN jadwal j ON g.id_guru = j.id_guru
                WHERE 1=1';
        
        $params = [];
        
        if ($jenis_kelamin) {
            $sql .= ' AND g.jenis_kelamin = :jenis_kelamin';
            $params[':jenis_kelamin'] = $jenis_kelamin;
        }
        
        if ($search) {
            $sql .= ' AND (g.nip LIKE :search OR g.nama LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }
        
        $sql .= ' GROUP BY g.id_guru ORDER BY g.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil wali kelas guru
     */
    public function getWaliKelas($id_guru): array {
        $sql = 'SELECT 
                    w.id_wali,
                    w.id_guru,
                    w.id_kelas,
                    k.nama_kelas
                FROM wali_kelas w
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                WHERE w.id_guru = :id_guru
                ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Dapatkan umur guru dari tanggal lahir
     */
    public function getUmur($tgl_lahir) {
        if (!$tgl_lahir) return null;
        
        $birthDate = new DateTime($tgl_lahir);
        $today = new DateTime();
        $age = $today->diff($birthDate);
        return $age->y;
    }

    /**
     * Format jenis kelamin
     */
    public function formatJenisKelamin($jenis_kelamin) {
        return $jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Hapus guru beserta referensi-nya (wali_kelas, dll)
     * Ini menghindari foreign key constraint violation
     */
    public function deleteWithDependencies($id_guru): bool {
        try {
            // Start transaction
            $this->db->beginTransaction();

            // 1. Hapus wali_kelas yang terkait
            $sqlWali = 'DELETE FROM wali_kelas WHERE id_guru = :id_guru';
            $stmtWali = $this->db->prepare($sqlWali);
            $stmtWali->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
            $stmtWali->execute();

            // 2. Hapus akun_guru yang terkait
            $sqlAkun = 'DELETE FROM akun_guru WHERE id_guru = :id_guru';
            $stmtAkun = $this->db->prepare($sqlAkun);
            $stmtAkun->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
            $stmtAkun->execute();

            // 3. Hapus jadwal yang terkait (ini akan cascade delete ke absensi_guru)
            $sqlJadwal = 'DELETE FROM jadwal WHERE id_guru = :id_guru';
            $stmtJadwal = $this->db->prepare($sqlJadwal);
            $stmtJadwal->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
            $stmtJadwal->execute();

            // 4. Terakhir, hapus guru
            $result = $this->delete($id_guru);

            // Commit transaction
            $this->db->commit();

            return $result;
        } catch (Exception $e) {
            // Rollback jika ada error
            $this->db->rollBack();
            throw $e;
        }
    }
}
?>
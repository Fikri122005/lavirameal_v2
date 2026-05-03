<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Kelas Model
 * Mengelola data kelas
 */
class Kelas extends ModelBase {
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua kelas
     */
    public function allWithStats(): array {
        $sql = 'SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa,
                    SUM(CASE WHEN s.jenis_kelamin = "L" THEN 1 ELSE 0 END) as laki_laki,
                    SUM(CASE WHEN s.jenis_kelamin = "P" THEN 1 ELSE 0 END) as perempuan
                FROM kelas k
                LEFT JOIN siswa s ON k.id_kelas = s.kelas
                GROUP BY k.id_kelas, k.nama_kelas
                ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari kelas berdasarkan nama
     */
    public function searchByNama($nama): array {
        $sql = 'SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM kelas k
                LEFT JOIN siswa s ON k.id_kelas = s.kelas
                WHERE k.nama_kelas LIKE :nama
                GROUP BY k.id_kelas, k.nama_kelas
                ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama', '%' . $nama . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total kelas
     */
    public function countAll(): int {
        $sql = 'SELECT COUNT(*) as total FROM `kelas`';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Hitung siswa per kelas
     */
    public function countSiswaByKelas($id_kelas): int {
        $sql = 'SELECT COUNT(*) as total FROM `siswa` WHERE kelas = :id_kelas';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Ambil kelas dengan detail siswa
     */
    public function findWithSiswa($id_kelas) {
        $sql = 'SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa,
                    SUM(CASE WHEN s.jenis_kelamin = "L" THEN 1 ELSE 0 END) as laki_laki,
                    SUM(CASE WHEN s.jenis_kelamin = "P" THEN 1 ELSE 0 END) as perempuan
                FROM kelas k
                LEFT JOIN siswa s ON k.id_kelas = s.kelas
                WHERE k.id_kelas = :id_kelas
                GROUP BY k.id_kelas, k.nama_kelas
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil statistik kelas
     */
    public function getStatistik(): array {
        $sql = 'SELECT 
                    COUNT(*) as total_kelas,
                    COUNT(DISTINCT s.id_siswa) as total_siswa
                FROM kelas k
                LEFT JOIN siswa s ON k.id_kelas = s.kelas';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total_kelas' => 0,
            'total_siswa' => 0
        ];
    }

    /**
     * Tambah kelas baru
     */
    public function addKelas($nama_kelas): bool {
        $data = [
            'nama_kelas' => $nama_kelas
        ];
        
        return $this->create($data) !== false;
    }

    /**
     * Update nama kelas
     */
    public function updateNama($id_kelas, $nama_kelas): bool {
        return $this->update($id_kelas, ['nama_kelas' => $nama_kelas]);
    }

    /**
     * Cek apakah nama kelas sudah ada
     */
    public function isNamaExists($nama_kelas, $excludeId = null): bool {
        $sql = 'SELECT id_kelas FROM `kelas` WHERE nama_kelas = :nama';
        
        if ($excludeId) {
            $sql .= ' AND id_kelas != :exclude_id';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama', $nama_kelas);
        
        if ($excludeId) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Ambil daftar siswa dalam kelas
     */
    public function getSiswaByKelas($id_kelas): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon
                FROM siswa s
                WHERE s.kelas = :id_kelas
                ORDER BY s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil wali kelas (guru yang jadi wali untuk kelas ini)
     */
    public function getWaliKelas($id_kelas): array {
        $sql = 'SELECT 
                    w.id_wali,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip
                FROM wali_kelas w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                WHERE w.id_kelas = :id_kelas
                ORDER BY w.id_wali DESC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil jadwal kelas
     */
    public function getJadwalKelas($id_kelas): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM jadwal j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE j.id_kelas = :id_kelas
                ORDER BY j.hari ASC, j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hapus kelas beserta semua referensi-nya
     * Ini menghindari foreign key constraint violation
     */
    public function deleteWithDependencies($id_kelas): bool {
        try {
            // Start transaction
            $this->db->beginTransaction();

            // 1. Hapus wali_kelas yang terkait dengan kelas ini
            $sqlWali = 'DELETE FROM wali_kelas WHERE id_kelas = :id_kelas';
            $stmtWali = $this->db->prepare($sqlWali);
            $stmtWali->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
            $stmtWali->execute();

            // 2. Hapus jadwal yang terkait (ini akan cascade delete ke absensi_guru dan absensi_siswa)
            $sqlJadwal = 'DELETE FROM jadwal WHERE id_kelas = :id_kelas';
            $stmtJadwal = $this->db->prepare($sqlJadwal);
            $stmtJadwal->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
            $stmtJadwal->execute();

            // 3. Hapus siswa yang terkait dengan kelas ini
            $sqlSiswa = 'DELETE FROM siswa WHERE kelas = :id_kelas';
            $stmtSiswa = $this->db->prepare($sqlSiswa);
            $stmtSiswa->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
            $stmtSiswa->execute();

            // 4. Terakhir, hapus kelas
            $result = $this->delete($id_kelas);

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
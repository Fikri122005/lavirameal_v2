<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Siswa Model
 * Mengelola data siswa
 */
class Siswa extends ModelBase {
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua siswa dengan informasi kelas
     */
    public function allWithRelations(): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                ORDER BY k.nama_kelas ASC, s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil semua siswa dengan informasi kelas (alias untuk allWithRelations)
     */
    public function allWithKelas(): array {
        return $this->allWithRelations();
    }

    /**
     * Ambil siswa berdasarkan kelas
     */
    public function getByKelas($id_kelas): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE s.kelas = :id_kelas
                ORDER BY s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil siswa berdasarkan NIS
     */
    public function getByNis($nis) {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE s.nis = :nis
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nis', $nis);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cari siswa berdasarkan nama
     */
    public function searchByNama($nama): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE s.nama LIKE :nama
                ORDER BY s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nama', '%' . $nama . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total siswa
     */
    public function countAll(): int {
        $sql = 'SELECT COUNT(*) as total FROM `siswa`';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Hitung siswa per kelas
     */
    public function countByKelas($id_kelas): int {
        $sql = 'SELECT COUNT(*) as total FROM `siswa` WHERE kelas = :id_kelas';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Ambil siswa dengan detail lengkap (termasuk akun)
     */
    public function findWithAccount($id_siswa) {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas,
                    a.id_akun_siswa,
                    a.username
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                LEFT JOIN akun_siswa a ON s.id_siswa = a.id_siswa
                WHERE s.id_siswa = :id_siswa
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah siswa baru
     */
    public function addSiswa($nis, $nama, $jenis_kelamin, $id_kelas, $tgl_lahir = null, $alamat = null, $telepon = null): bool {
        $data = [
            'nis' => $nis,
            'nama' => $nama,
            'jenis_kelamin' => $jenis_kelamin,
            'kelas' => $id_kelas,
            'tgl_lahir' => $tgl_lahir,
            'alamat' => $alamat,
            'telepon' => $telepon
        ];
        
        return $this->create($data) !== false;
    }

    /**
     * Update informasi siswa
     */
    public function updateSiswa($id_siswa, $data): bool {
        // Filter hanya field yang valid
        $validFields = ['nis', 'nama', 'jenis_kelamin', 'kelas', 'tgl_lahir', 'alamat', 'telepon'];
        $filteredData = [];
        
        foreach ($validFields as $field) {
            if (isset($data[$field])) {
                $filteredData[$field] = $data[$field];
            }
        }
        
        if (empty($filteredData)) {
            return false;
        }
        
        return $this->update($id_siswa, $filteredData);
    }

    /**
     * Ambil statistik siswa
     */
    public function getStatistik(): array {
        $sql = 'SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN jenis_kelamin = "L" THEN 1 ELSE 0 END) as laki_laki,
                    SUM(CASE WHEN jenis_kelamin = "P" THEN 1 ELSE 0 END) as perempuan
                FROM `siswa`';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total' => 0,
            'laki_laki' => 0,
            'perempuan' => 0
        ];
    }

    /**
     * Ambil statistik siswa per kelas
     */
    public function getStatistikPerKelas(): array {
        $sql = 'SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total,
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
     * Ambil siswa aktif (yang memiliki akun)
     */
    public function getAktif(): array {
        $sql = 'SELECT DISTINCT
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas,
                    a.username
                FROM `siswa` s
                INNER JOIN akun_siswa a ON s.id_siswa = a.id_siswa
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                ORDER BY k.nama_kelas ASC, s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil siswa yang belum memiliki akun
     */
    public function getYangBelumMemilikiAkun(): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE s.id_siswa NOT IN (
                    SELECT id_siswa FROM akun_siswa
                )
                ORDER BY k.nama_kelas ASC, s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cek apakah NIS sudah ada
     */
    public function isNisExists($nis, $excludeId = null): bool {
        $sql = 'SELECT id_siswa FROM `siswa` WHERE nis = :nis';
        
        if ($excludeId) {
            $sql .= ' AND id_siswa != :exclude_id';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nis', $nis);
        
        if ($excludeId) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Ambil siswa dengan filter (laporan)
     */
    public function getLaporan($id_kelas = null, $jenis_kelamin = null, $search = null): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.kelas,
                    s.alamat,
                    s.tgl_lahir,
                    s.telepon,
                    k.nama_kelas
                FROM `siswa` s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE 1=1';
        
        $params = [];
        
        if ($id_kelas) {
            $sql .= ' AND s.kelas = :id_kelas';
            $params[':id_kelas'] = $id_kelas;
        }
        
        if ($jenis_kelamin) {
            $sql .= ' AND s.jenis_kelamin = :jenis_kelamin';
            $params[':jenis_kelamin'] = $jenis_kelamin;
        }
        
        if ($search) {
            $sql .= ' AND (s.nis LIKE :search OR s.nama LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }
        
        $sql .= ' ORDER BY k.nama_kelas ASC, s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Dapatkan umur siswa dari tanggal lahir
     */
    public function getUmur($tgl_lahir) {
        if (!$tgl_lahir) return null;
        
        $birthDate = new DateTime($tgl_lahir);
        $today = new DateTime();
        $age = $today->diff($birthDate);
        return $age->y;
    }
}
?>
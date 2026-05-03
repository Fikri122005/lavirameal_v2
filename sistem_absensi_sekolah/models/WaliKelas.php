<?php
require_once __DIR__ . '/../config/database.php';

/**
 * WaliKelas Model
 * Mengelola data wali kelas (guru pembimbing kelas)
 */
class WaliKelas extends ModelBase {
    protected $table = 'wali_kelas';
    protected $primaryKey = 'id_wali';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua wali kelas dengan informasi lengkap
     */
    public function allWithRelations(): array {
        $sql = 'SELECT 
                    w.id_wali,
                    w.username,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip,
                    g.telepon as guru_telepon,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM `wali_kelas` w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                LEFT JOIN siswa s ON s.kelas = k.id_kelas
                GROUP BY w.id_wali
                ORDER BY k.nama_kelas ASC, g.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil wali kelas berdasarkan kelas
     */
    public function getByKelas($id_kelas) {
        $sql = 'SELECT 
                    w.id_wali,
                    w.username,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip,
                    g.telepon as guru_telepon,
                    g.alamat as guru_alamat,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM `wali_kelas` w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                LEFT JOIN siswa s ON s.kelas = k.id_kelas
                WHERE k.id_kelas = :id_kelas
                GROUP BY w.id_wali
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil wali kelas berdasarkan guru
     */
    public function getByGuru($id_guru): array {
        $sql = 'SELECT 
                    w.id_wali,
                    w.username,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM `wali_kelas` w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                LEFT JOIN siswa s ON s.kelas = k.id_kelas
                WHERE w.id_guru = :id_guru
                GROUP BY w.id_wali
                ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil wali kelas berdasarkan username
     */
    public function getByUsername($username) {
        $sql = 'SELECT 
                    w.id_wali,
                    w.username,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip,
                    k.nama_kelas
                FROM `wali_kelas` w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                WHERE w.username = :username
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cek apakah guru sudah menjadi wali kelas untuk kelas tertentu
     */
    public function isWaliForKelas($id_guru, $id_kelas): bool {
        $sql = 'SELECT id_wali FROM `wali_kelas` 
                WHERE id_guru = :id_guru AND id_kelas = :id_kelas
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Cek apakah kelas sudah memiliki wali
     */
    public function hasWali($id_kelas): bool {
        $sql = 'SELECT id_wali FROM `wali_kelas` 
                WHERE id_kelas = :id_kelas
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Cek apakah username sudah ada
     */
    public function isUsernameExists($username, $excludeId = null): bool {
        $sql = 'SELECT id_wali FROM `wali_kelas` WHERE username = :username';
        
        if ($excludeId) {
            $sql .= ' AND id_wali != :exclude_id';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':username', $username);
        
        if ($excludeId) {
            $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Tambah wali kelas baru
     */
    public function addWali($username, $password, $id_guru, $id_kelas): bool {
        // Cek apakah username sudah ada
        if ($this->isUsernameExists($username)) {
            return false;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'username' => $username,
            'password' => $hashedPassword,
            'id_guru' => $id_guru,
            'id_kelas' => $id_kelas
        ];

        return $this->create($data) !== false;
    }

    /**
     * Update wali kelas
     */
    public function updateWali($id_wali, $username, $id_guru, $id_kelas): bool {
        // Cek username duplikat jika username berubah
        $current = $this->find($id_wali);
        if ($current && $current['username'] !== $username && $this->isUsernameExists($username)) {
            return false;
        }

        $data = [
            'username' => $username,
            'id_guru' => $id_guru,
            'id_kelas' => $id_kelas
        ];

        return $this->update($id_wali, $data);
    }

    /**
     * Update password wali
     */
    public function updatePassword($id_wali, $password): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->update($id_wali, ['password' => $hashedPassword]);
    }

    /**
     * Ambil siswa dalam kelas yang dipimpin wali
     */
    public function getSiswaInKelas($id_wali): array {
        $sql = 'SELECT 
                    s.id_siswa,
                    s.nis,
                    s.nama,
                    s.jenis_kelamin,
                    s.tgl_lahir,
                    s.telepon,
                    s.alamat,
                    k.nama_kelas
                FROM siswa s
                LEFT JOIN kelas k ON s.kelas = k.id_kelas
                WHERE s.kelas = (
                    SELECT id_kelas FROM wali_kelas WHERE id_wali = :id_wali
                )
                ORDER BY s.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_wali', $id_wali, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung jumlah kelas yang dibimbing satu guru
     */
    public function countKelasForGuru($id_guru): int {
        $sql = 'SELECT COUNT(*) as total FROM `wali_kelas` WHERE id_guru = :id_guru';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Ambil statistik wali kelas
     */
    public function getStatistik(): array {
        $sql = 'SELECT 
                    COUNT(DISTINCT id_wali) as total_wali,
                    COUNT(DISTINCT id_kelas) as total_kelas,
                    COUNT(DISTINCT id_guru) as total_guru
                FROM `wali_kelas`';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?? [
            'total_wali' => 0,
            'total_kelas' => 0,
            'total_guru' => 0
        ];
    }

    /**
     * Ambil guru yang belum menjadi wali kelas
     */
    public function getGuruTanpaWali(): array {
        $sql = 'SELECT 
                    g.id_guru,
                    g.nip,
                    g.nama,
                    g.jenis_kelamin,
                    g.telepon
                FROM guru g
                WHERE g.id_guru NOT IN (
                    SELECT id_guru FROM wali_kelas WHERE id_guru IS NOT NULL
                )
                ORDER BY g.nama ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil kelas yang belum memiliki wali
     */
    public function getKelasYangBelumMemilikiWali(): array {
        $sql = 'SELECT 
                    k.id_kelas,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM kelas k
                LEFT JOIN siswa s ON k.id_kelas = s.kelas
                WHERE k.id_kelas NOT IN (
                    SELECT id_kelas FROM wali_kelas WHERE id_kelas IS NOT NULL
                )
                GROUP BY k.id_kelas
                ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil laporan wali kelas dengan filter
     */
    public function getLaporan($id_guru = null, $id_kelas = null): array {
        $sql = 'SELECT 
                    w.id_wali,
                    w.username,
                    w.id_guru,
                    w.id_kelas,
                    g.nama as guru_nama,
                    g.nip,
                    g.telepon as guru_telepon,
                    k.nama_kelas,
                    COUNT(s.id_siswa) as total_siswa
                FROM `wali_kelas` w
                LEFT JOIN guru g ON w.id_guru = g.id_guru
                LEFT JOIN kelas k ON w.id_kelas = k.id_kelas
                LEFT JOIN siswa s ON s.kelas = k.id_kelas
                WHERE 1=1';
        
        $params = [];
        
        if ($id_guru) {
            $sql .= ' AND w.id_guru = :id_guru';
            $params[':id_guru'] = $id_guru;
        }
        
        if ($id_kelas) {
            $sql .= ' AND w.id_kelas = :id_kelas';
            $params[':id_kelas'] = $id_kelas;
        }
        
        $sql .= ' GROUP BY w.id_wali ORDER BY k.nama_kelas ASC';
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
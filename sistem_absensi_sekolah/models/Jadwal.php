<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Jadwal Model
 * Mengelola data jadwal pelajaran
 */
class Jadwal extends ModelBase {
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua jadwal dengan informasi lengkap
     */
    public function allWithRelations(): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                ORDER BY j.hari ASC, j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil jadwal berdasarkan kelas
     */
    public function getByKelas($id_kelas): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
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
     * Ambil jadwal berdasarkan guru
     */
    public function getByGuru($id_guru): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE j.id_guru = :id_guru
                ORDER BY j.hari ASC, j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil jadwal berdasarkan hari
     */
    public function getByHari($hari): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE j.hari = :hari
                ORDER BY j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':hari', $hari);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil data pelajaran berdasarkan ID
     */
    public function getPelajaran($id_pelajaran) {
        $sql = 'SELECT * FROM pelajaran WHERE id_pelajaran = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_pelajaran, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil data kelas berdasarkan ID
     */
    public function getKelas($id_kelas) {
        $sql = 'SELECT * FROM kelas WHERE id_kelas = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil data guru berdasarkan ID
     */
    public function getGuru($id_guru) {
        $sql = 'SELECT * FROM guru WHERE id_guru = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil data ruangan berdasarkan ID
     */
    public function getRuangan($id_ruangan) {
        $sql = 'SELECT * FROM ruangan WHERE id_ruangan = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_ruangan, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil jadwal dengan detail lengkap berdasarkan ID
     */
    public function findWithRelations($id) {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE j.id_jadwal = :id
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total jadwal
     */
    public function countAll(): int {
        $sql = 'SELECT COUNT(*) as total FROM `jadwal`';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Hitung jadwal per kelas
     */
    public function countByKelas($id_kelas): int {
        $sql = 'SELECT COUNT(*) as total FROM `jadwal` WHERE id_kelas = :id_kelas';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Hitung jadwal per guru
     */
    public function countByGuru($id_guru): int {
        $sql = 'SELECT COUNT(*) as total FROM `jadwal` WHERE id_guru = :id_guru';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Cek apakah ada jadwal yang bentrok
     */
    public function isBentrok($id_jadwal, $id_guru, $hari, $jam_mulai, $jam_selesai): bool {
        $sql = 'SELECT id_jadwal FROM `jadwal`
                WHERE id_guru = :id_guru
                AND hari = :hari
                AND id_jadwal != :id_jadwal
                AND (
                    (jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai)
                )
                LIMIT 1';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_guru', $id_guru, PDO::PARAM_INT);
        $stmt->bindValue(':hari', $hari);
        $stmt->bindValue(':jam_mulai', $jam_mulai);
        $stmt->bindValue(':jam_selesai', $jam_selesai);
        $stmt->bindValue(':id_jadwal', $id_jadwal, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Tambah jadwal baru
     */
    public function addJadwal($id_pelajaran, $id_kelas, $id_guru, $id_ruangan, $hari, $jam_mulai, $jam_selesai): bool {
        $data = [
            'id_pelajaran' => $id_pelajaran,
            'id_kelas' => $id_kelas,
            'id_guru' => $id_guru,
            'id_ruangan' => $id_ruangan,
            'hari' => $hari,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai
        ];
        
        return $this->create($data) !== false;
    }

    /**
     * Ambil semua hari yang tersedia
     */
    public function getSemuaHari(): array {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    }

    /**
     * Ambil jadwal dengan filter (laporan)
     */
    public function getLaporan($id_kelas = null, $id_guru = null, $hari = null): array {
        $sql = 'SELECT 
                    j.id_jadwal,
                    j.id_pelajaran,
                    j.id_kelas,
                    j.id_guru,
                    j.id_ruangan,
                    j.hari,
                    j.jam_mulai,
                    j.jam_selesai,
                    p.mata_pelajaran,
                    k.nama_kelas,
                    g.nama as guru_nama,
                    r.nama_ruangan
                FROM `jadwal` j
                LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                LEFT JOIN guru g ON j.id_guru = g.id_guru
                LEFT JOIN ruangan r ON j.id_ruangan = r.id_ruangan
                WHERE 1=1';
        
        $params = [];
        
        if ($id_kelas) {
            $sql .= ' AND j.id_kelas = :id_kelas';
            $params[':id_kelas'] = $id_kelas;
        }
        
        if ($id_guru) {
            $sql .= ' AND j.id_guru = :id_guru';
            $params[':id_guru'] = $id_guru;
        }
        
        if ($hari) {
            $sql .= ' AND j.hari = :hari';
            $params[':hari'] = $hari;
        }
        
        $sql .= ' ORDER BY j.hari ASC, j.jam_mulai ASC';
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
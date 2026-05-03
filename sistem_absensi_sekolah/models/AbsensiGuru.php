<?php
/**
 * Model: AbsensiGuru
 * Handle semua operasi untuk absensi guru
 */

require_once __DIR__ . '/../config/config.php';

class AbsensiGuru {
    private $db;
    private $table = 'absensi_guru';

    
    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Buat absensi guru baru
     */
    public function create($id_guru, $id_jadwal, $id_ruangan, $tanggal, $jam_absen, $status, $token_used = null, $keterangan = null) {
        try {
            $query = "INSERT INTO {$this->table} 
                      (id_guru, id_jadwal, id_ruangan, tanggal, jam_absen, status, token_used, keterangan) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $this->db->query($query);
            $this->db->bind(1, $id_guru);
            $this->db->bind(2, $id_jadwal);
            $this->db->bind(3, $id_ruangan);
            $this->db->bind(4, $tanggal);
            $this->db->bind(5, $jam_absen);
            $this->db->bind(6, $status);
            $this->db->bind(7, $token_used);
            $this->db->bind(8, $keterangan);

            if ($this->db->execute()) {
                return ['success' => true, 'message' => 'Absensi berhasil dicatat'];
            }
            return ['success' => false, 'message' => 'Gagal mencatat absensi'];
        } catch (Exception $e) {
            error_log('Error in create: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update absensi guru
     */
    public function update($id_absen_guru, $status, $keterangan = null) {
        try {
            $query = "UPDATE {$this->table} 
                      SET status = ?, keterangan = ?, updated_at = NOW()
                      WHERE id_absen_guru = ?";
            
            $this->db->query($query);
            $this->db->bind(1, $status);
            $this->db->bind(2, $keterangan);
            $this->db->bind(3, $id_absen_guru);

            if ($this->db->execute()) {
                return ['success' => true, 'message' => 'Absensi berhasil diperbarui'];
            }
            return ['success' => false, 'message' => 'Gagal memperbarui absensi'];
        } catch (Exception $e) {
            error_log('Error in update: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Cek absensi sudah ada
     */
    public function checkAbsensiExists($id_guru, $id_jadwal, $tanggal) {
        try {
            $query = "SELECT id_absen_guru, status FROM {$this->table}
                      WHERE id_guru = ? AND id_jadwal = ? AND tanggal = ?
                      LIMIT 1";
            
            $this->db->query($query);
            $this->db->bind(1, $id_guru);
            $this->db->bind(2, $id_jadwal);
            $this->db->bind(3, $tanggal);

            return $this->db->single();
        } catch (Exception $e) {
            error_log('Error in checkAbsensiExists: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ambil absensi berdasarkan ID
     */
    public function getById($id_absen_guru) {
        try {
            $query = "SELECT ag.*, g.nama as guru_nama, g.nip,
                             p.mata_pelajaran, k.nama_kelas, r.nama_ruangan
                      FROM {$this->table} ag
                      LEFT JOIN guru g ON ag.id_guru = g.id_guru
                      LEFT JOIN jadwal j ON ag.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN ruangan r ON ag.id_ruangan = r.id_ruangan
                      WHERE ag.id_absen_guru = ?";
            
            $this->db->query($query);
            $this->db->bind(1, $id_absen_guru);

            return $this->db->single();
        } catch (Exception $e) {
            error_log('Error in getById: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ambil absensi guru dengan filter dan relasi
     */
    public function allWithRelations($id_guru = null, $tanggal = null, $status = null, $id_kelas = null, $limit = null, $offset = 0) {
        try {
            $query = "SELECT ag.id_absen_guru, ag.id_guru, ag.id_jadwal, ag.tanggal, 
                             ag.jam_absen, ag.status, ag.token_used, ag.keterangan,
                             ag.created_at, ag.updated_at,
                             g.nama as guru_nama, g.nip,
                             p.mata_pelajaran, k.nama_kelas, r.nama_ruangan
                      FROM {$this->table} ag
                      LEFT JOIN guru g ON ag.id_guru = g.id_guru
                      LEFT JOIN jadwal j ON ag.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN ruangan r ON ag.id_ruangan = r.id_ruangan
                      WHERE 1=1";
            
            $bindIndex = 1;
            
            if ($id_guru) {
                $query .= " AND ag.id_guru = ?";
            }
            if ($tanggal) {
                $query .= " AND ag.tanggal = ?";
            }
            if ($status) {
                $query .= " AND ag.status = ?";
            }
            if ($id_kelas) {
                $query .= " AND k.id_kelas = ?";
            }
            
            $query .= " ORDER BY ag.tanggal DESC, ag.jam_absen DESC";
            
            if ($limit) {
                $query .= " LIMIT ? OFFSET ?";
            }
            
            $this->db->query($query);
            
            if ($id_guru) $this->db->bind($bindIndex++, $id_guru);
            if ($tanggal) $this->db->bind($bindIndex++, $tanggal);
            if ($status) $this->db->bind($bindIndex++, $status);
            if ($id_kelas) $this->db->bind($bindIndex++, $id_kelas);
            if ($limit) {
                $this->db->bind($bindIndex++, $limit);
                $this->db->bind($bindIndex++, $offset);
            }

            return $this->db->resultSet() ?? [];
        } catch (Exception $e) {
            error_log('Error in allWithRelations: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Hitung total absensi dengan filter
     */
    public function countAbsensi($id_guru = null, $tanggal = null, $status = null, $id_kelas = null) {
        try {
            $query = "SELECT COUNT(*) as total FROM {$this->table} ag
                      LEFT JOIN jadwal j ON ag.id_jadwal = j.id_jadwal
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      WHERE 1=1";
            
            $bindIndex = 1;
            
            if ($id_guru) {
                $query .= " AND ag.id_guru = ?";
            }
            if ($tanggal) {
                $query .= " AND ag.tanggal = ?";
            }
            if ($status) {
                $query .= " AND ag.status = ?";
            }
            if ($id_kelas) {
                $query .= " AND k.id_kelas = ?";
            }
            
            $this->db->query($query);
            
            if ($id_guru) $this->db->bind($bindIndex++, $id_guru);
            if ($tanggal) $this->db->bind($bindIndex++, $tanggal);
            if ($status) $this->db->bind($bindIndex++, $status);
            if ($id_kelas) $this->db->bind($bindIndex++, $id_kelas);

            $result = $this->db->single();
            return $result ? $result['total'] : 0;
        } catch (Exception $e) {
            error_log('Error in countAbsensi: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Ambil absensi per guru per tanggal
     */
    public function getAbsensiByGuru($id_guru, $tanggal_mulai = null, $tanggal_akhir = null) {
        try {
            $query = "SELECT ag.tanggal, ag.status, COUNT(*) as jumlah
                      FROM {$this->table} ag
                      WHERE ag.id_guru = ?";
            
            $bindIndex = 1;
            $this->db->bind($bindIndex++, $id_guru);
            
            if ($tanggal_mulai) {
                $query .= " AND ag.tanggal >= ?";
                $this->db->bind($bindIndex++, $tanggal_mulai);
            }
            if ($tanggal_akhir) {
                $query .= " AND ag.tanggal <= ?";
                $this->db->bind($bindIndex++, $tanggal_akhir);
            }
            
            $query .= " GROUP BY ag.tanggal, ag.status ORDER BY ag.tanggal DESC";
            
            $this->db->query($query);

            return $this->db->resultSet() ?? [];
        } catch (Exception $e) {
            error_log('Error in getAbsensiByGuru: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Statistik absensi per hari
     */
    public function getStatisticsDaily($tanggal = null) {
        try {
            if (!$tanggal) $tanggal = date('Y-m-d');
            
            $query = "SELECT 
                        COUNT(*) as total_absensi,
                        COUNT(CASE WHEN status = 'hadir' THEN 1 END) as hadir,
                        COUNT(CASE WHEN status = 'alpha' THEN 1 END) as alpha,
                        COUNT(CASE WHEN status = 'sakit' THEN 1 END) as sakit,
                        COUNT(CASE WHEN status = 'ijin' THEN 1 END) as ijin
                      FROM {$this->table}
                      WHERE tanggal = ?";
            
            $this->db->query($query);
            $this->db->bind(1, $tanggal);
            
            $result = $this->db->single();
            return $result ?? [
                'total_absensi' => 0,
                'hadir' => 0,
                'alpha' => 0,
                'sakit' => 0,
                'ijin' => 0
            ];
        } catch (Exception $e) {
            error_log('Error in getStatisticsDaily: ' . $e->getMessage());
            return [
                'total_absensi' => 0,
                'hadir' => 0,
                'alpha' => 0,
                'sakit' => 0,
                'ijin' => 0
            ];
        }
    }

    /**
     * Statistik absensi per guru (range tanggal)
     */
    public function getStatisticsByGuru($id_guru, $tanggal_mulai = null, $tanggal_akhir = null) {
        try {
            $query = "SELECT 
                        g.id_guru, g.nama, g.nip,
                        COUNT(*) as total_absensi,
                        COUNT(CASE WHEN status = 'hadir' THEN 1 END) as hadir,
                        COUNT(CASE WHEN status = 'alpha' THEN 1 END) as alpha,
                        COUNT(CASE WHEN status = 'sakit' THEN 1 END) as sakit,
                        COUNT(CASE WHEN status = 'ijin' THEN 1 END) as ijin
                      FROM {$this->table} ag
                      LEFT JOIN guru g ON ag.id_guru = g.id_guru
                      WHERE ag.id_guru = ?";
            
            $bindIndex = 1;
            $this->db->bind($bindIndex++, $id_guru);
            
            if ($tanggal_mulai) {
                $query .= " AND ag.tanggal >= ?";
                $this->db->bind($bindIndex++, $tanggal_mulai);
            }
            if ($tanggal_akhir) {
                $query .= " AND ag.tanggal <= ?";
                $this->db->bind($bindIndex++, $tanggal_akhir);
            }
            
            $query .= " GROUP BY g.id_guru";
            
            $this->db->query($query);

            $result = $this->db->single();
            return $result ?? [
                'total_absensi' => 0,
                'hadir' => 0,
                'alpha' => 0,
                'sakit' => 0,
                'ijin' => 0
            ];
        } catch (Exception $e) {
            error_log('Error in getStatisticsByGuru: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Hapus absensi
     */
    public function delete($id_absen_guru) {
        try {
            $query = "DELETE FROM {$this->table} WHERE id_absen_guru = ?";
            $this->db->query($query);
            $this->db->bind(1, $id_absen_guru);

            if ($this->db->execute()) {
                return ['success' => true, 'message' => 'Absensi berhasil dihapus'];
            }
            return ['success' => false, 'message' => 'Gagal menghapus absensi'];
        } catch (Exception $e) {
            error_log('Error in delete: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Hapus absensi berdasarkan tanggal
     */
    public function deleteByTanggal($tanggal) {
        try {
            $query = "DELETE FROM {$this->table} WHERE tanggal = ?";
            $this->db->query($query);
            $this->db->bind(1, $tanggal);

            return $this->db->execute();
        } catch (Exception $e) {
            error_log('Error in deleteByTanggal: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Export data absensi ke array
     */
    public function exportData($tanggal_mulai, $tanggal_akhir, $id_kelas = null) {
        try {
            $query = "SELECT ag.*, g.nama as guru_nama, g.nip,
                             p.mata_pelajaran, k.nama_kelas, r.nama_ruangan
                      FROM {$this->table} ag
                      LEFT JOIN guru g ON ag.id_guru = g.id_guru
                      LEFT JOIN jadwal j ON ag.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN ruangan r ON ag.id_ruangan = r.id_ruangan
                      WHERE ag.tanggal >= ? AND ag.tanggal <= ?";
            
            $bindIndex = 1;
            $this->db->bind($bindIndex++, $tanggal_mulai);
            $this->db->bind($bindIndex++, $tanggal_akhir);
            
            if ($id_kelas) {
                $query .= " AND k.id_kelas = ?";
                $this->db->bind($bindIndex++, $id_kelas);
            }
            
            $query .= " ORDER BY ag.tanggal DESC, ag.jam_absen DESC";
            
            $this->db->query($query);

            return $this->db->resultSet() ?? [];
        } catch (Exception $e) {
            error_log('Error in exportData: ' . $e->getMessage());
            return [];
        }
    }
}
?>
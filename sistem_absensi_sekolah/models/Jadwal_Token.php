<?php
/**
 * Model: Jadwal_Token
 * Handle semua operasi untuk jadwal token absensi
 * 
 * Fixed: Menghilangkan kolom id_ruangan dari SELECT (hanya di WHERE)
 */

require_once __DIR__ . '/../config/config.php';

class Jadwal_Token {
    private $db;
    private $table = 'jadwal_token';

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Generate token unik
     */
    private function generateUniqueToken() {
        return strtoupper('TKN' . date('YmdHis') . str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT));
    }

    /**
     * Buat token baru untuk jadwal
     */
    public function createToken($id_jadwal, $id_ruangan, $tanggal, $durasi_menit = 30) {
        try {
            $token = $this->generateUniqueToken();
            $expired_at = date('Y-m-d H:i:s', strtotime("+{$durasi_menit} minutes"));

            $pdo = $this->db->getConnection();
            $query = "INSERT INTO {$this->table} 
                      (id_jadwal, id_ruangan, tanggal, token, expired_at) 
                      VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($query);
            $executed = $stmt->execute([
                $id_jadwal,
                $id_ruangan,
                $tanggal,
                $token,
                $expired_at
            ]);

            if ($executed) {
                return [
                    'success' => true,
                    'token' => $token,
                    'expired_at' => $expired_at,
                    'durasi_menit' => $durasi_menit
                ];
            }
            return ['success' => false, 'message' => 'Gagal membuat token'];
        } catch (Exception $e) {
            error_log('Error in createToken: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Validasi token
     */
    public function validateToken($token, $id_jadwal, $id_ruangan, $tanggal) {
        try {
            // Ensure token is uppercase
            $token = strtoupper($token);
            
            $pdo = $this->db->getConnection();
            $query = "SELECT id_token, status, expired_at 
                      FROM {$this->table}
                      WHERE UPPER(token) = ? 
                      AND id_jadwal = ? 
                      AND id_ruangan = ? 
                      AND tanggal = ?
                      LIMIT 1";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$token, $id_jadwal, $id_ruangan, $tanggal]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                // Debug: cek apakah token ada tapi dengan jadwal/ruangan/tanggal berbeda
                $debugQuery = "SELECT id_token, id_jadwal, id_ruangan, tanggal, status FROM {$this->table} WHERE UPPER(token) = ? LIMIT 1";
                $debugStmt = $pdo->prepare($debugQuery);
                $debugStmt->execute([$token]);
                $debugResult = $debugStmt->fetch(PDO::FETCH_ASSOC);
                
                if ($debugResult) {
                    return [
                        'valid' => false, 
                        'message' => 'Token cocok tapi jadwal/ruangan/tanggal tidak sesuai. Token untuk jadwal ' . $debugResult['id_jadwal'] . ', ruangan ' . $debugResult['id_ruangan'] . ', tanggal ' . $debugResult['tanggal']
                    ];
                }
                
                return ['valid' => false, 'message' => 'Token tidak ditemukan'];
            }

            if ($result['status'] === 'used') {
                return ['valid' => false, 'message' => 'Token sudah digunakan'];
            }

            if ($result['status'] === 'expired') {
                return ['valid' => false, 'message' => 'Token sudah kadaluarsa'];
            }

            if (strtotime($result['expired_at']) < time()) {
                $this->updateTokenStatus($result['id_token'], 'expired');
                return ['valid' => false, 'message' => 'Token sudah kadaluarsa'];
            }

            return ['valid' => true, 'id_token' => $result['id_token']];
        } catch (Exception $e) {
            error_log('Error in validateToken: ' . $e->getMessage());
            return ['valid' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update status token
     */
    public function updateTokenStatus($id_token, $status) {
        try {
            $pdo = $this->db->getConnection();
            $used_at = ($status === 'used') ? date('Y-m-d H:i:s') : NULL;

            $query = "UPDATE {$this->table} 
                      SET status = ?, used_at = ? 
                      WHERE id_token = ?";
            
            $stmt = $pdo->prepare($query);
            return $stmt->execute([$status, $used_at, $id_token]);
        } catch (Exception $e) {
            error_log('Error in updateTokenStatus: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ambil token berdasarkan ID
     */
    public function getTokenById($id_token) {
        try {
            $query = "SELECT jt.id_token, jt.token, jt.status, jt.tanggal, 
                             jt.generated_at, jt.expired_at, jt.used_at,
                             p.mata_pelajaran, k.nama_kelas, g.nama as guru_nama,
                             r.nama_ruangan
                      FROM {$this->table} jt
                      LEFT JOIN jadwal j ON jt.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN guru g ON j.id_guru = g.id_guru
                      LEFT JOIN ruangan r ON jt.id_ruangan = r.id_ruangan
                      WHERE jt.id_token = ?";
            
            $this->db->query($query);
            $this->db->bind(1, $id_token);

            return $this->db->single();
        } catch (Exception $e) {
            error_log('Error in getTokenById: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ambil semua token aktif untuk jadwal tertentu
     */
    public function getActiveTokens($id_jadwal = null, $tanggal = null) {
        try {
            $query = "SELECT jt.id_token, jt.token, jt.status, jt.tanggal, 
                             jt.generated_at, jt.expired_at, jt.used_at,
                             p.mata_pelajaran, k.nama_kelas, g.nama as guru_nama,
                             r.nama_ruangan
                      FROM {$this->table} jt
                      LEFT JOIN jadwal j ON jt.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN guru g ON j.id_guru = g.id_guru
                      LEFT JOIN ruangan r ON jt.id_ruangan = r.id_ruangan
                      WHERE jt.status = 'active' AND NOW() < jt.expired_at";
            
            $bindIndex = 1;
            if ($id_jadwal) {
                $query .= " AND jt.id_jadwal = ?";
            }
            if ($tanggal) {
                $query .= " AND jt.tanggal = ?";
            }
            
            $query .= " ORDER BY jt.expired_at ASC";
            
            $this->db->query($query);
            if ($id_jadwal) $this->db->bind($bindIndex++, $id_jadwal);
            if ($tanggal) $this->db->bind($bindIndex++, $tanggal);

            return $this->db->resultSet() ?? [];
        } catch (Exception $e) {
            error_log('Error in getActiveTokens: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Ambil semua token dengan filter
     */
    public function allWithRelations($status = null, $tanggal = null) {
        try {
            $query = "SELECT jt.id_token, jt.token, jt.status, jt.tanggal, 
                             jt.generated_at, jt.expired_at, jt.used_at,
                             p.mata_pelajaran, k.nama_kelas, g.nama as guru_nama,
                             r.nama_ruangan
                      FROM {$this->table} jt
                      LEFT JOIN jadwal j ON jt.id_jadwal = j.id_jadwal
                      LEFT JOIN pelajaran p ON j.id_pelajaran = p.id_pelajaran
                      LEFT JOIN kelas k ON j.id_kelas = k.id_kelas
                      LEFT JOIN guru g ON j.id_guru = g.id_guru
                      LEFT JOIN ruangan r ON jt.id_ruangan = r.id_ruangan
                      WHERE 1=1";
            
            $bindIndex = 1;
            if ($status) {
                $query .= " AND jt.status = ?";
            }
            if ($tanggal) {
                $query .= " AND jt.tanggal = ?";
            }
            
            $query .= " ORDER BY jt.generated_at DESC";
            
            $this->db->query($query);
            if ($status) $this->db->bind($bindIndex++, $status);
            if ($tanggal) $this->db->bind($bindIndex++, $tanggal);

            return $this->db->resultSet() ?? [];
        } catch (Exception $e) {
            error_log('Error in allWithRelations: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Hapus token
     */
    public function deleteToken($id_token) {
        try {
            $query = "DELETE FROM {$this->table} WHERE id_token = ?";
            $this->db->query($query);
            $this->db->bind(1, $id_token);

            return $this->db->execute();
        } catch (Exception $e) {
            error_log('Error in deleteToken: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus token expired otomatis
     */
    public function deleteExpiredTokens() {
        try {
            $query = "DELETE FROM {$this->table} 
                      WHERE status = 'expired' AND expired_at < NOW()";
            
            $this->db->query($query);
            return $this->db->execute();
        } catch (Exception $e) {
            error_log('Error in deleteExpiredTokens: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Statistik token (semua token, tidak hanya hari ini)
     */
    public function getStatistics() {
        try {
            $query = "SELECT 
                        COUNT(*) as total_token,
                        COUNT(CASE WHEN status = 'active' AND NOW() < expired_at THEN 1 END) as token_aktif,
                        COUNT(CASE WHEN status = 'used' THEN 1 END) as token_digunakan,
                        COUNT(CASE WHEN (status = 'active' AND NOW() >= expired_at) OR status = 'expired' THEN 1 END) as token_expired
                      FROM {$this->table}";
            
            $this->db->query($query);
            $result = $this->db->single();
            
            return $result ?? [
                'total_token' => 0,
                'token_aktif' => 0,
                'token_digunakan' => 0,
                'token_expired' => 0
            ];
        } catch (Exception $e) {
            error_log('Error in getStatistics: ' . $e->getMessage());
            return [
                'total_token' => 0,
                'token_aktif' => 0,
                'token_digunakan' => 0,
                'token_expired' => 0
            ];
        }
    }

    /**
     * Statistik token dengan filter (untuk tampilan yang sesuai dengan daftar)
     */
    public function getStatisticsFiltered($status = null, $tanggal = null) {
        try {
            $query = "SELECT 
                        COUNT(*) as total_token,
                        COUNT(CASE WHEN status = 'active' AND NOW() < expired_at THEN 1 END) as token_aktif,
                        COUNT(CASE WHEN status = 'used' THEN 1 END) as token_digunakan,
                        COUNT(CASE WHEN (status = 'active' AND NOW() >= expired_at) OR status = 'expired' THEN 1 END) as token_expired
                      FROM {$this->table}
                      WHERE 1=1";
            
            $bindIndex = 1;
            if ($status) {
                $query .= " AND status = ?";
            }
            if ($tanggal) {
                $query .= " AND tanggal = ?";
            }
            
            $this->db->query($query);
            if ($status) $this->db->bind($bindIndex++, $status);
            if ($tanggal) $this->db->bind($bindIndex++, $tanggal);
            
            $result = $this->db->single();
            
            return $result ?? [
                'total_token' => 0,
                'token_aktif' => 0,
                'token_digunakan' => 0,
                'token_expired' => 0
            ];
        } catch (Exception $e) {
            error_log('Error in getStatisticsFiltered: ' . $e->getMessage());
            return [
                'total_token' => 0,
                'token_aktif' => 0,
                'token_digunakan' => 0,
                'token_expired' => 0
            ];
        }
    }

    /**
     * Cek token sudah ada untuk jadwal hari ini
     */
    public function checkTokenExists($id_jadwal, $id_ruangan, $tanggal) {
        try {
            $query = "SELECT COUNT(*) as count FROM {$this->table}
                      WHERE id_jadwal = ? AND id_ruangan = ? AND tanggal = ?
                      AND status = 'active' AND NOW() < expired_at
                      LIMIT 1";
            
            $this->db->query($query);
            $this->db->bind(1, $id_jadwal);
            $this->db->bind(2, $id_ruangan);
            $this->db->bind(3, $tanggal);

            $result = $this->db->single();
            return $result && $result['count'] > 0;
        } catch (Exception $e) {
            error_log('Error in checkTokenExists: ' . $e->getMessage());
            return false;
        }
    }
}
?>
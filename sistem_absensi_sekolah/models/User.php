<?php
/**
 * models/User.php — versi dengan email
 */
require_once __DIR__ . '/ModelBase.php';

class User extends ModelBase
{
    protected $table = 'user'; // sesuaikan dengan nama tabel
    protected $primaryKey = 'id_user';

    /**
     * Mengecek apakah username sudah ada
     */
    public function exists(string $username): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE username = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Mengecek apakah email sudah ada
     */
    public function emailExists(string $email): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Ambil user berdasarkan username
     */
    public function findByUsername(string $username)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil user berdasarkan email
     */
    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Simpan token reset password
     */
    public function saveResetToken(string $email, string $token, string $expires): bool
    {
        $sql = "UPDATE {$this->table} 
                SET reset_token = ?, reset_expires = ?
                WHERE email = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$token, $expires, $email]);
    }



    /**
     * Register user baru (dengan email)
     */
    public function register(string $username, string $password, string $nama_lengkap, string $akses, string $email): bool
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO {$this->table} 
                (username, password, nama_lengkap, akses, email)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$username, $hashed, $nama_lengkap, $akses, $email]);
    }

    /**
     * Login user
     */
    public function login(string $username, string $password)
    {
        $user = $this->findByUsername($username);

        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Ambil semua user
     */
    public function getAllUsers(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id_user DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hapus user
     */
    public function deleteUser(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}

<?php
require_once __DIR__ . '/ModelBase.php';

class AkunSiswa extends ModelBase
{
    protected $table = 'akun_siswa';

    // Find account by username
    public function findByUsername(string $username)
    {
        $stmt = $this->db->prepare('SELECT * FROM akun_siswa WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Find account by id_akun_siswa
    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM akun_siswa WHERE id_akun_siswa = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Create a new akun_siswa row. Password will be hashed.
    public function create(array $data)
    {
        $sql = 'INSERT INTO akun_siswa (id_siswa, username, password) VALUES (:id_siswa, :username, :password)';
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            ':id_siswa' => $data['id_siswa'],
            ':username' => $data['username'],
            ':password' => $hash,
        ]);
        return $this->db->lastInsertId();
    }

    // Update password for an account (hashes the password)
    public function setPassword($id, string $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE akun_siswa SET password = :password WHERE id_akun_siswa = :id');
        return $stmt->execute([':password' => $hash, ':id' => $id]);
    }

    // Authenticate a username + password.
    // Supports legacy plaintext passwords by migrating to hashed value on successful plaintext match.
    public function authenticate(string $username, string $password)
    {
        $account = $this->findByUsername($username);
        if (!$account) {
            return null;
        }

        $stored = $account['password'] ?? '';

        // If stored password looks like a hash, use password_verify
        if (password_get_info($stored)['algo'] !== 0) {
            if (password_verify($password, $stored)) {
                return $account;
            }
            return null;
        }

        // Fallback: legacy plaintext comparison
        if (hash_equals($stored, $password)) {
            // Migrate to hashed password
            $this->setPassword($account['id_akun_siswa'], $password);
            // reload account
            return $this->findById($account['id_akun_siswa']);
        }

        return null;
    }
}

?>

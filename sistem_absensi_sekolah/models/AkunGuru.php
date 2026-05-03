<?php
require_once __DIR__ . '/ModelBase.php';

class AkunGuru extends ModelBase
{
    protected $table = 'akun_guru';

    public function findByUsername(PDO $db, string $username)
    {
        $stmt = $db->prepare('SELECT * FROM akun_guru WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findById(PDO $db, $id)
    {
        $stmt = $db->prepare('SELECT * FROM akun_guru WHERE id_akun_guru = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(PDO $db, array $data)
    {
        $sql = 'INSERT INTO akun_guru (id_guru, username, password) VALUES (:id_guru, :username, :password)';
        $stmt = $db->prepare($sql);
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            ':id_guru' => $data['id_guru'],
            ':username' => $data['username'],
            ':password' => $hash,
        ]);
        return $db->lastInsertId();
    }

    public function setPassword(PDO $db, $id, string $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE akun_guru SET password = :password WHERE id_akun_guru = :id');
        return $stmt->execute([':password' => $hash, ':id' => $id]);
    }

    public function authenticate(PDO $db, string $username, string $password)
    {
        $account = $this->findByUsername($db, $username);
        if (!$account) return null;

        $stored = $account['password'] ?? '';
        if (password_get_info($stored)['algo'] !== 0) {
            if (password_verify($password, $stored)) return $account;
            return null;
        }

        if (hash_equals($stored, $password)) {
            $this->setPassword($db, $account['id_akun_guru'], $password);
            return $this->findById($db, $account['id_akun_guru']);
        }

        return null;
    }
}

?>

<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Light-weight base model providing common CRUD helpers.
 * Child classes should set $table and optionally $primaryKey.
 */
class ModelBase {
    protected $db;
    protected $table = '';
    protected $primaryKey = 'id';

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function all(): array {
        $stmt = $this->db->prepare('SELECT * FROM `' . $this->table . '`');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare('SELECT * FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id LIMIT 1');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    protected function getTableColumns(): array {
        $cols = [];
        $stmt = $this->db->prepare('SHOW COLUMNS FROM `' . $this->table . '`');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) $cols[] = $r['Field'];
        return $cols;
    }

    public function create(array $data) {
        $cols = $this->getTableColumns();
        $fields = [];
        $placeholders = [];
        $values = [];
        foreach ($data as $k => $v) {
            if (in_array($k, $cols)) {
                $fields[] = "`$k`";
                $placeholders[] = ':' . $k;
                $values[':' . $k] = $v;
            }
        }
        if (empty($fields)) return false;
        $sql = 'INSERT INTO `' . $this->table . '` (' . implode(',', $fields) . ') VALUES (' . implode(',', $placeholders) . ')';
        $stmt = $this->db->prepare($sql);
        foreach ($values as $ph => $val) $stmt->bindValue($ph, $val);
        $res = $stmt->execute();
        if ($res) return $this->db->lastInsertId();
        return false;
    }

    public function update($id, array $data) {
        $cols = $this->getTableColumns();
        $sets = [];
        $values = [];
        foreach ($data as $k => $v) {
            if (in_array($k, $cols) && $k !== $this->primaryKey) {
                $sets[] = "`$k` = :$k";
                $values[':' . $k] = $v;
            }
        }
        if (empty($sets)) return false;
        $sql = 'UPDATE `' . $this->table . '` SET ' . implode(',', $sets) . ' WHERE `' . $this->primaryKey . '` = :id';
        $stmt = $this->db->prepare($sql);
        foreach ($values as $ph => $val) $stmt->bindValue($ph, $val);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id');
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}

?>
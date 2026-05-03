<?php
require_once __DIR__ . '/ModelBase.php';

class Pelajaran extends ModelBase {
    protected $table = 'pelajaran';
    protected $primaryKey = 'id_pelajaran';

    /**
     * Return an associative array of id => mata_pelajaran
     * Useful for select inputs.
     */
    public function listPairs(): array {
        $rows = $this->all();
        $out = [];
        foreach ($rows as $r) {
            $out[$r[$this->primaryKey]] = $r['mata_pelajaran'] ?? '';
        }
        return $out;
    }

    /**
     * Find a pelajaran row by exact name.
     * Returns associative array or false.
     */
    public function findByName(string $name) {
        $sql = "SELECT * FROM `{$this->table}` WHERE `mata_pelajaran` = :n LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':n', $name);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create a pelajaran if it does not already exist (returns id).
     */
    public function createIfNotExists(string $name) {
        $found = $this->findByName($name);
        if ($found && isset($found[$this->primaryKey])) {
            return intval($found[$this->primaryKey]);
        }
        $this->create(['mata_pelajaran' => $name]);
        $db = new Database();
        return intval($db->getConnection()->lastInsertId());
    }
}

?>

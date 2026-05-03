<?php
require_once __DIR__ . '/ModelBase.php';

/**
 * Model for `ruangan` table
 * Provides convenience helpers used by the admin UI.
 */
class Ruangan extends ModelBase {
    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';

    /**
     * Return associative array id => nama_ruangan for selects
     * @return array<int,string>
     */
    public function listPairs(): array {
        $stmt = $this->db->prepare('SELECT id_ruangan, nama_ruangan FROM ' . $this->table . ' ORDER BY nama_ruangan');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $r) {
            $out[(int)$r['id_ruangan']] = $r['nama_ruangan'];
        }
        return $out;
    }

    /**
     * Find a ruangan row by its kode_ruangan
     * @param string $kode
     * @return array|false
     */
    public function findByKode(string $kode) {
        $stmt = $this->db->prepare('SELECT * FROM ' . $this->table . ' WHERE kode_ruangan = :k LIMIT 1');
        $stmt->bindValue(':k', $kode);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

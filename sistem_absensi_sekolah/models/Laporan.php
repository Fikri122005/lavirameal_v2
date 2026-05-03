<?php
require_once __DIR__ . '/ModelBase.php';

class Laporan extends ModelBase {
    protected $table = 'laporan';

    public function getAttendanceSummary(int $id_kelas, ?string $from = null, ?string $to = null) : array {
        $sql = "
        SELECT s.id_siswa, s.nis, s.nama,
            COALESCE(SUM(CASE WHEN ab.status = 'hadir' THEN 1 ELSE 0 END), 0) AS hadir,
            COALESCE(COUNT(ab.id_absen), 0) AS total_absensi
        FROM siswa s
        LEFT JOIN absensi_siswa ab ON ab.id_siswa = s.id_siswa
            AND (:has_from = 0 OR ab.tanggal >= :from)
            AND (:has_to = 0 OR ab.tanggal <= :to)
        WHERE s.kelas = :id_kelas
        GROUP BY s.id_siswa
        ORDER BY s.nama ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_kelas', $id_kelas, PDO::PARAM_INT);
        $stmt->bindValue(':from', $from);
        $stmt->bindValue(':to', $to);
        $stmt->bindValue(':has_from', $from ? 1 : 0, PDO::PARAM_INT);
        $stmt->bindValue(':has_to', $to ? 1 : 0, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveGeneratedReport(int $id_kelas, string $tanggal, string $nama_file) {
        $stmt = $this->db->prepare(
            'INSERT INTO laporan_pdf (id_kelas, tanggal, nama_file) VALUES (:k, :t, :n)'
        );
        return $stmt->execute([':k' => $id_kelas, ':t' => $tanggal, ':n' => $nama_file]);
    }
}
?>

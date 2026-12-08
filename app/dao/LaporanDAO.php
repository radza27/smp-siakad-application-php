<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model/BaseDAO.php';

class LaporanDAO extends BaseDAO
{
    public function getJadwalKelas(?int $idKelas = null): array
    {
        $sql = "SELECT *
                FROM v_jadwal_kelas";
        $params = [];

        if ($idKelas !== null) {
            $sql .= " WHERE id_kelas = ?";
            $params[] = $idKelas;
        }

        $sql .= " ORDER BY tingkat, nama_kelas, id_hari, waktu_mulai";

        return $this->fetchAll($sql, $params);
    }

    public function getNilaiSiswa(
        ?int $idKelas = null,
        ?int $idMapel = null
    ): array {
        $sql = "SELECT *
                FROM v_nilai_siswa
                WHERE 1 = 1";
        $params = [];

        if ($idKelas !== null) {
            $sql .= " AND id_kelas = ?";
            $params[] = $idKelas;
        }

        if ($idMapel !== null) {
            $sql .= " AND id_mapel = ?";
            $params[] = $idMapel;
        }

        $sql .= " ORDER BY nama_kelas, nama_siswa, nama_mapel";

        return $this->fetchAll($sql, $params);
    }
}

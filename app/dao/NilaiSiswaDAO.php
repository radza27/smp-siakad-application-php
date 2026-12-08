<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model/BaseDAO.php';
require_once __DIR__ . '/../models/NilaiSiswa.php';

class NilaiSiswaDAO extends BaseDAO
{
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT * FROM v_nilai_siswa ORDER BY nama_siswa, nama_mapel"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM v_nilai_siswa WHERE id_nilai = ?",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            "INSERT INTO nilai_siswa
                (id_siswa, id_mapel, nilai_tugas, nilai_uts, nilai_uas)
             VALUES (?, ?, ?, ?, ?)",
            [
                $data['id_siswa'],
                $data['id_mapel'],
                $data['nilai_tugas'],
                $data['nilai_uts'],
                $data['nilai_uas']
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->execute(
            "UPDATE nilai_siswa
             SET id_siswa = ?,
                 id_mapel = ?,
                 nilai_tugas = ?,
                 nilai_uts = ?,
                 nilai_uas = ?
             WHERE id_nilai = ?",
            [
                $data['id_siswa'],
                $data['id_mapel'],
                $data['nilai_tugas'],
                $data['nilai_uts'],
                $data['nilai_uas'],
                $id
            ]
        );
    }

    public function delete(int $id): int
    {
        return $this->execute(
            "DELETE FROM nilai_siswa WHERE id_nilai = ?",
            [$id]
        );
    }

    public function existsBySiswaMapel(
        int $idSiswa,
        int $idMapel,
        ?int $excludeId = null
    ): bool {
        $sql = "SELECT id_nilai
                FROM nilai_siswa
                WHERE id_siswa = ? AND id_mapel = ?";
        $params = [$idSiswa, $idMapel];

        if ($excludeId !== null) {
            $sql .= " AND id_nilai != ?";
            $params[] = $excludeId;
        }

        return $this->fetchOne($sql, $params) !== null;
    }
}

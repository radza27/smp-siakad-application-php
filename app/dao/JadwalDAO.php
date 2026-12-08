<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model/BaseDAO.php';

class JadwalDAO extends BaseDAO
{
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT j.*, h.nama AS nama_hari,
                    k.nama AS nama_kelas,
                    g.nama AS nama_guru,
                    m.nama AS nama_mapel
             FROM jadwal j
             JOIN hari h ON j.id_hari = h.id_hari
             JOIN kelas k ON j.id_kelas = k.id_kelas
             JOIN ampu_mapel a ON j.id_ampu = a.id_ampu
             JOIN guru g ON a.id_guru = g.id_guru
             JOIN mapel m ON a.id_mapel = m.id_mapel
             ORDER BY j.id_hari, j.waktu_mulai"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne(
            "SELECT j.*, h.nama AS nama_hari,
                    k.nama AS nama_kelas,
                    g.nama AS nama_guru,
                    m.nama AS nama_mapel
             FROM jadwal j
             JOIN hari h ON j.id_hari = h.id_hari
             JOIN kelas k ON j.id_kelas = k.id_kelas
             JOIN ampu_mapel a ON j.id_ampu = a.id_ampu
             JOIN guru g ON a.id_guru = g.id_guru
             JOIN mapel m ON a.id_mapel = m.id_mapel
             WHERE j.id_jadwal = ?",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            "INSERT INTO jadwal
             (id_ampu, id_hari, id_kelas, waktu_mulai, waktu_selesai)
             VALUES (?, ?, ?, ?, ?)",
            [
                $data['id_ampu'],
                $data['id_hari'],
                $data['id_kelas'],
                $data['waktu_mulai'],
                $data['waktu_selesai']
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->execute(
            "UPDATE jadwal
             SET id_ampu = ?, id_hari = ?, id_kelas = ?,
                 waktu_mulai = ?, waktu_selesai = ?
             WHERE id_jadwal = ?",
            [
                $data['id_ampu'],
                $data['id_hari'],
                $data['id_kelas'],
                $data['waktu_mulai'],
                $data['waktu_selesai'],
                $id
            ]
        );
    }

    public function delete(int $id): int
    {
        return $this->execute(
            "DELETE FROM jadwal WHERE id_jadwal = ?",
            [$id]
        );
    }

    public function checkConflict(
        array $data,
        ?int $excludeId = null
    ): ?array {
        $sql = "
            SELECT j.id_jadwal
            FROM jadwal j
            JOIN ampu_mapel a ON j.id_ampu = a.id_ampu
            WHERE j.id_hari = ?
              AND (
                    j.id_kelas = ?
                    OR a.id_guru = (
                        SELECT id_guru
                        FROM ampu_mapel
                        WHERE id_ampu = ?
                    )
                  )
              AND j.waktu_mulai < ?
              AND j.waktu_selesai > ?
        ";

        $params = [
            $data['id_hari'],
            $data['id_kelas'],
            $data['id_ampu'],
            $data['waktu_selesai'],
            $data['waktu_mulai']
        ];

        if ($excludeId !== null) {
            $sql .= " AND j.id_jadwal != ?";
            $params[] = $excludeId;
        }

        return $this->fetchOne($sql, $params);
    }
}

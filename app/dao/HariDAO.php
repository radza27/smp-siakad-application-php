<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model/BaseDAO.php';

class HariDAO extends BaseDAO
{
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT * FROM hari ORDER BY id_hari ASC"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM hari WHERE id_hari = ?",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            "INSERT INTO hari (nama) VALUES (?)",
            [$data['nama']]
        );

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->execute(
            "UPDATE hari SET nama = ? WHERE id_hari = ?",
            [$data['nama'], $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->execute(
            "DELETE FROM hari WHERE id_hari = ?",
            [$id]
        );
    }
}

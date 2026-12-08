<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model/BaseDAO.php';

class AmpuMapelDAO extends BaseDAO
{
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT a.*, g.nama AS nama_guru,
                    m.nama AS nama_mapel
             FROM ampu_mapel a
             JOIN guru g ON a.id_guru = g.id_guru
             JOIN mapel m ON a.id_mapel = m.id_mapel
             ORDER BY a.id_ampu ASC"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->fetchOne(
            "SELECT a.*, g.nama AS nama_guru,
                    m.nama AS nama_mapel
             FROM ampu_mapel a
             JOIN guru g ON a.id_guru = g.id_guru
             JOIN mapel m ON a.id_mapel = m.id_mapel
             WHERE a.id_ampu = ?",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            "INSERT INTO ampu_mapel (id_guru, id_mapel)
             VALUES (?, ?)",
            [$data['id_guru'], $data['id_mapel']]
        );

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->execute(
            "UPDATE ampu_mapel
             SET id_guru = ?, id_mapel = ?
             WHERE id_ampu = ?",
            [$data['id_guru'], $data['id_mapel'], $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->execute(
            "DELETE FROM ampu_mapel WHERE id_ampu = ?",
            [$id]
        );
    }
}

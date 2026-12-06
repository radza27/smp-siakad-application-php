<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Model/BaseDAO.php';
require_once __DIR__ . '/../models/Mapel.php';

class MapelDAO extends BaseDAO
{
    public function getAll(): array
    {
        return array_map(fn(array $row) => new Mapel($row), $this->fetchAll(
            'SELECT id_mapel, nama FROM mapel ORDER BY nama'
        ));
    }

    public function getById(int $id): ?Mapel
    {
        $row = $this->fetchOne('SELECT id_mapel, nama FROM mapel WHERE id_mapel = ?', [$id]);
        return $row ? new Mapel($row) : null;
    }

    public function insert(Mapel $mapel): int
    {
        $this->execute('INSERT INTO mapel (nama) VALUES (?)', [$mapel->nama]);
        return (int) $this->db->lastInsertId();
    }

    public function update(Mapel $mapel): bool
    {
        return $this->execute('UPDATE mapel SET nama = ? WHERE id_mapel = ?',
            [$mapel->nama, $mapel->id_mapel]) >= 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM mapel WHERE id_mapel = ?', [$id]) > 0;
    }
}

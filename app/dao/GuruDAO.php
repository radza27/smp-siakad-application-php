<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Model/BaseDAO.php';
require_once __DIR__ . '/../models/Guru.php';

class GuruDAO extends BaseDAO
{
    public function getAll(): array
    {
        return array_map(fn(array $row) => new Guru($row), $this->fetchAll(
            'SELECT id_guru, nama, jenis_kelamin, nip FROM guru ORDER BY nama'
        ));
    }

    public function getById(int $id): ?Guru
    {
        $row = $this->fetchOne('SELECT id_guru, nama, jenis_kelamin, nip FROM guru WHERE id_guru = ?', [$id]);
        return $row ? new Guru($row) : null;
    }

    public function insert(Guru $guru): int
    {
        $this->execute('INSERT INTO guru (nama, jenis_kelamin, nip) VALUES (?, ?, ?)',
            [$guru->nama, $guru->jenis_kelamin, $guru->nip ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function update(Guru $guru): bool
    {
        return $this->execute('UPDATE guru SET nama = ?, jenis_kelamin = ?, nip = ? WHERE id_guru = ?',
            [$guru->nama, $guru->jenis_kelamin, $guru->nip ?: null, $guru->id_guru]) >= 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM guru WHERE id_guru = ?', [$id]) > 0;
    }
}

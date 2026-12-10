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

    /** Satu halaman data guru dengan pencarian dan filter jenis kelamin. */
    public function getPage(
        int $page,
        int $limit,
        string $search = '',
        ?string $gender = null
    ): array {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $like = '%' . addcslashes($search, '\\%_') . '%';
            $conditions[] = '(nama LIKE ? OR nip LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }

        if ($gender !== null && $gender !== '') {
            $conditions[] = 'jenis_kelamin = ?';
            $params[] = $gender;
        }

        $where = $conditions
            ? ' WHERE ' . implode(' AND ', $conditions)
            : '';

        $total = (int) (
            $this->fetchOne(
                'SELECT COUNT(*) AS total FROM guru' . $where,
                $params
            )['total'] ?? 0
        );

        $offset = ($page - 1) * $limit;

        $rows = $this->fetchAll(
            'SELECT id_guru, nama, jenis_kelamin, nip FROM guru'
            . $where
            . ' ORDER BY nama, id_guru LIMIT ' . $limit
            . ' OFFSET ' . $offset,
            $params
        );

        return [
            'items' => array_map(
                fn(array $row) => new Guru($row),
                $rows
            ),
            'total' => $total
        ];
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

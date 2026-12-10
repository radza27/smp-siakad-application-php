<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Model/BaseDAO.php';
require_once __DIR__ . '/../models/Siswa.php';

class SiswaDAO extends BaseDAO
{
    private string $select = 'SELECT s.id_siswa, s.nama, s.jenis_kelamin, s.nisn, s.id_kelas, k.nama AS nama_kelas, k.tingkat FROM siswa s INNER JOIN kelas k ON k.id_kelas = s.id_kelas';

    public function getAll(): array
    {
        return array_map(fn(array $row) => new Siswa($row), $this->fetchAll($this->select . ' ORDER BY s.nama'));
    }

    /** Satu halaman data siswa dengan pencarian dan filter kelas. */
    public function getPage(int $page, int $limit, string $search = '', ?int $idKelas = null): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $like = '%' . addcslashes($search, '\\%_') . '%';
            $conditions[] = '(s.nama LIKE ? OR s.nisn LIKE ? OR k.nama LIKE ?)';
            array_push($params, $like, $like, $like);
        }

        if ($idKelas !== null) {
            $conditions[] = 's.id_kelas = ?';
            $params[] = $idKelas;
        }

        $where = $conditions
            ? ' WHERE ' . implode(' AND ', $conditions)
            : '';

        $total = (int) ($this->fetchOne(
            'SELECT COUNT(*) AS total FROM siswa s INNER JOIN kelas k ON k.id_kelas = s.id_kelas' . $where,
            $params
        )['total'] ?? 0);

        $offset = ($page - 1) * $limit;
        $rows = $this->fetchAll(
            $this->select . $where . ' ORDER BY s.nama, s.id_siswa LIMIT ' . $limit . ' OFFSET ' . $offset,
            $params
        );

        return [
            'items' => array_map(fn(array $row) => new Siswa($row), $rows),
            'total' => $total
        ];
    }
    public function getById(int $id): ?Siswa
    {
        $row = $this->fetchOne($this->select . ' WHERE s.id_siswa = ?', [$id]);
        return $row ? new Siswa($row) : null;
    }

    public function insert(Siswa $siswa): int
    {
        $this->execute('INSERT INTO siswa (nama, jenis_kelamin, nisn, id_kelas) VALUES (?, ?, ?, ?)',
            [$siswa->nama, $siswa->jenis_kelamin, $siswa->nisn, $siswa->id_kelas]);
        return (int) $this->db->lastInsertId();
    }

    public function update(Siswa $siswa): bool
    {
        return $this->execute('UPDATE siswa SET nama = ?, jenis_kelamin = ?, nisn = ?, id_kelas = ? WHERE id_siswa = ?',
            [$siswa->nama, $siswa->jenis_kelamin, $siswa->nisn, $siswa->id_kelas, $siswa->id_siswa]) >= 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM siswa WHERE id_siswa = ?', [$id]) > 0;
    }
}

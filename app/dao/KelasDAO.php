<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Model/BaseDAO.php';
require_once __DIR__ . '/../models/Kelas.php';

class KelasDAO extends BaseDAO
{
    private string $select = 'SELECT k.id_kelas, k.nama, k.wali_kelas, k.tingkat, g.nama AS nama_wali_kelas FROM kelas k LEFT JOIN guru g ON g.id_guru = k.wali_kelas';

    public function getAll(): array
    {
        return array_map(fn(array $row) => new Kelas($row), $this->fetchAll($this->select . ' ORDER BY k.tingkat, k.nama'));
    }

    public function getById(int $id): ?Kelas
    {
        $row = $this->fetchOne($this->select . ' WHERE k.id_kelas = ?', [$id]);
        return $row ? new Kelas($row) : null;
    }

    public function insert(Kelas $kelas): int
    {
        $this->execute('INSERT INTO kelas (nama, wali_kelas, tingkat) VALUES (?, ?, ?)',
            [$kelas->nama, $kelas->wali_kelas ?: null, $kelas->tingkat]);
        return (int) $this->db->lastInsertId();
    }

    public function update(Kelas $kelas): bool
    {
        return $this->execute('UPDATE kelas SET nama = ?, wali_kelas = ?, tingkat = ? WHERE id_kelas = ?',
            [$kelas->nama, $kelas->wali_kelas ?: null, $kelas->tingkat, $kelas->id_kelas]) >= 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM kelas WHERE id_kelas = ?', [$id]) > 0;
    }
}

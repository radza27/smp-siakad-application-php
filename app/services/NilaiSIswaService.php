<?php
declare(strict_types=1);

require_once __DIR__ . '/../dao/NilaiSiswaDAO.php';

class NilaiSiswaService
{
    private NilaiSiswaDAO $dao;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->dao = new NilaiSiswaDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): array
    {
        $row = $this->dao->getById($id);

        if (!$row) {
            throw new RuntimeException('Data nilai tidak ditemukan.');
        }

        return $row;
    }

    public function create(array $data): array
    {
        $data = $this->validate($data);

        if ($this->dao->existsBySiswaMapel(
            $data['id_siswa'],
            $data['id_mapel']
        )) {
            throw new InvalidArgumentException(
                'Nilai untuk siswa dan mata pelajaran tersebut sudah tersedia.'
            );
        }

        $id = $this->dao->create($data);

        return $this->getById($id);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $data = $this->validate($data);

        if ($this->dao->existsBySiswaMapel(
            $data['id_siswa'],
            $data['id_mapel'],
            $id
        )) {
            throw new InvalidArgumentException(
                'Nilai untuk siswa dan mata pelajaran tersebut sudah tersedia.'
            );
        }

        $this->dao->update($id, $data);

        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        $this->dao->delete($id);
    }

    private function validate(array $data): array
    {
        $idSiswa = filter_var(
            $data['id_siswa'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idMapel = filter_var(
            $data['id_mapel'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idSiswa || $idSiswa < 1) {
            throw new InvalidArgumentException('ID siswa tidak valid.');
        }

        if (!$idMapel || $idMapel < 1) {
            throw new InvalidArgumentException('ID mata pelajaran tidak valid.');
        }

        foreach (['nilai_tugas', 'nilai_uts', 'nilai_uas'] as $field) {
            if (!array_key_exists($field, $data)) {
                throw new InvalidArgumentException(
                    "Field {$field} wajib diisi."
                );
            }

            if ($data[$field] === null || $data[$field] === '') {
                continue;
            }

            if (!is_numeric($data[$field])) {
                throw new InvalidArgumentException(
                    "Field {$field} harus berupa angka."
                );
            }

            $nilai = (float) $data[$field];

            if ($nilai < 0 || $nilai > 100) {
                throw new InvalidArgumentException(
                    "Field {$field} harus berada di antara 0 sampai 100."
                );
            }

            $data[$field] = $nilai;
        }

        $data['id_siswa'] = $idSiswa;
        $data['id_mapel'] = $idMapel;

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM siswa WHERE id_siswa = ?"
        );
        $stmt->execute([$idSiswa]);

        if ((int) $stmt->fetchColumn() === 0) {
            throw new InvalidArgumentException('Siswa tidak ditemukan.');
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM mapel WHERE id_mapel = ?"
        );
        $stmt->execute([$idMapel]);

        if ((int) $stmt->fetchColumn() === 0) {
            throw new InvalidArgumentException('Mata pelajaran tidak ditemukan.');
        }

        return $data;
    }
}

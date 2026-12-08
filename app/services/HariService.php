<?php
declare(strict_types=1);

require_once __DIR__ . '/../dao/HariDAO.php';
require_once __DIR__ . '/../models/Hari.php';

class HariService
{
    private HariDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new HariDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): array
    {
        $data = $this->dao->getById($id);

        if (!$data) {
            throw new RuntimeException('Data hari tidak ditemukan.');
        }

        return $data;
    }

    public function create(array $data): array
    {
        $data = $this->validate($data);
        $id = $this->dao->create($data);

        return $this->getById($id);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $data = $this->validate($data);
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
        $nama = trim($data['nama'] ?? '');

        $daftarHari = [
            'Senin', 'Selasa', 'Rabu',
            'Kamis', 'Jumat', 'Sabtu'
        ];

        if (!in_array($nama, $daftarHari, true)) {
            throw new InvalidArgumentException(
                'Nama hari tidak valid.'
            );
        }

        return ['nama' => $nama];
    }
}

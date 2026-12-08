<?php
declare(strict_types=1);

require_once __DIR__ . '/../dao/JadwalDAO.php';
require_once __DIR__ . '/../models/Jadwal.php';

class JadwalService
{
    private JadwalDAO $dao;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->dao = new JadwalDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): array
    {
        $data = $this->dao->getById($id);

        if (!$data) {
            throw new RuntimeException(
                'Data jadwal tidak ditemukan.'
            );
        }

        return $data;
    }

    public function create(array $data): array
    {
        $data = $this->validate($data);
        $this->checkConflict($data);

        $id = $this->dao->create($data);

        return $this->getById($id);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);

        $data = $this->validate($data);
        $this->checkConflict($data, $id);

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
        $idAmpu = filter_var(
            $data['id_ampu'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idHari = filter_var(
            $data['id_hari'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idKelas = filter_var(
            $data['id_kelas'] ?? null,
            FILTER_VALIDATE_INT
        );

        $mulai = $data['waktu_mulai'] ?? '';
        $selesai = $data['waktu_selesai'] ?? '';

        if (!$idAmpu || !$idHari || !$idKelas) {
            throw new InvalidArgumentException(
                'ID ampu, hari, dan kelas wajib diisi.'
            );
        }

        if (
            !is_string($mulai) ||
            !is_string($selesai) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $mulai) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $selesai) ||
            $mulai >= $selesai
        ) {
            throw new InvalidArgumentException(
                'Rentang waktu jadwal tidak valid.'
            );
        }

        return [
            'id_ampu' => $idAmpu,
            'id_hari' => $idHari,
            'id_kelas' => $idKelas,
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai
        ];
    }

    private function checkConflict(
        array $data,
        ?int $excludeId = null
    ): void {
        $conflict = $this->dao->checkConflict(
            $data,
            $excludeId
        );

        if ($conflict) {
            throw new RuntimeException(
                'Jadwal bentrok dengan jadwal lain pada kelas atau guru yang sama.'
            );
        }
    }
}

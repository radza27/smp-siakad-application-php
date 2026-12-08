<?php
declare(strict_types=1);

require_once __DIR__ . '/../dao/AmpuMapelDAO.php';
require_once __DIR__ . '/../models/AmpuMapel.php';

class AmpuMapelService
{
    private AmpuMapelDAO $dao;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->dao = new AmpuMapelDAO($db);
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
                'Data ampu mata pelajaran tidak ditemukan.'
            );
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
        $idGuru = filter_var(
            $data['id_guru'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idMapel = filter_var(
            $data['id_mapel'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idGuru || !$idMapel || $idGuru < 1 || $idMapel < 1) {
            throw new InvalidArgumentException(
                'ID guru dan ID mata pelajaran wajib diisi.'
            );
        }

        $stmt = $this->db->prepare(
            "SELECT id_guru FROM guru WHERE id_guru = ?"
        );
        $stmt->execute([$idGuru]);

        if (!$stmt->fetch()) {
            throw new InvalidArgumentException(
                'Guru tidak ditemukan.'
            );
        }

        $stmt = $this->db->prepare(
            "SELECT id_mapel FROM mapel WHERE id_mapel = ?"
        );
        $stmt->execute([$idMapel]);

        if (!$stmt->fetch()) {
            throw new InvalidArgumentException(
                'Mata pelajaran tidak ditemukan.'
            );
        }

        return [
            'id_guru' => $idGuru,
            'id_mapel' => $idMapel
        ];
    }
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/MapelDAO.php';
require_once __DIR__ . '/../models/Mapel.php';

class MapelService
{
    private MapelDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new MapelDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): Mapel
    {
        $row = $this->dao->getById($id);
        if (!$row) throw new InvalidArgumentException('Mapel tidak ditemukan.');
        return $row;
    }

    public function create(array $input): Mapel
    {
        $data = $this->validate($input);
        $model = new Mapel(['nama' => $data['nama']]);
        $id = $this->dao->insert($model);
        return $this->getById($id);
    }

    public function update(int $id, array $input): Mapel
    {
        $this->getById($id);
        $data = $this->validate($input);
        $model = new Mapel(['nama' => $data['nama']]);
        $model->id_mapel = $id;
        $this->dao->update($model);
        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);
        $this->dao->delete($id);
    }

    private function validate(array $input): array
    {
        $required = ['nama'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $input) || $input[$field] === '') throw new InvalidArgumentException("Field {$field} wajib diisi.");
        }
        $data = [];
        foreach (['nama'] as $field) $data[$field] = $input[$field] ?? null;
        if (!is_string($data['nama']) || trim($data['nama']) === '' || mb_strlen(trim($data['nama'])) > 100) throw new InvalidArgumentException('nama wajib diisi dan panjangnya tidak valid.');
        $data['nama'] = trim($data['nama']);
        
        return $data;
    }
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/KelasDAO.php';
require_once __DIR__ . '/../models/Kelas.php';

class KelasService
{
    private KelasDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new KelasDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getById(int $id): Kelas
    {
        $row = $this->dao->getById($id);
        if (!$row) throw new InvalidArgumentException('Kelas tidak ditemukan.');
        return $row;
    }

    public function create(array $input): Kelas
    {
        $data = $this->validate($input);
        $model = new Kelas(['nama' => $data['nama'], 'wali_kelas' => $data['wali_kelas'], 'tingkat' => $data['tingkat']]);
        $id = $this->dao->insert($model);
        return $this->getById($id);
    }

    public function update(int $id, array $input): Kelas
    {
        $this->getById($id);
        $data = $this->validate($input);
        $model = new Kelas(['nama' => $data['nama'], 'wali_kelas' => $data['wali_kelas'], 'tingkat' => $data['tingkat']]);
        $model->id_kelas = $id;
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
        $required = ['nama', 'tingkat'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $input) || $input[$field] === '') throw new InvalidArgumentException("Field {$field} wajib diisi.");
        }
        $data = [];
        foreach (['nama', 'wali_kelas', 'tingkat'] as $field) $data[$field] = $input[$field] ?? null;
        if (!is_string($data['nama']) || trim($data['nama']) === '' || mb_strlen(trim($data['nama'])) > 10) throw new InvalidArgumentException('nama wajib diisi dan panjangnya tidak valid.');
        $data['nama'] = trim($data['nama']);
        if (!in_array($data['tingkat'], ['VII','VIII','IX'], true)) throw new InvalidArgumentException('tingkat harus VII, VIII, atau IX.');
        if ($data['wali_kelas'] !== null && $data['wali_kelas'] !== '') { $data['wali_kelas'] = filter_var($data['wali_kelas'], FILTER_VALIDATE_INT); if (!$data['wali_kelas'] || $data['wali_kelas'] < 1) throw new InvalidArgumentException('wali_kelas harus berupa id guru atau null.'); } else $data['wali_kelas'] = null;
        return $data;
    }
}

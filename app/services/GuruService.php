<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/GuruDAO.php';
require_once __DIR__ . '/../models/Guru.php';

class GuruService
{
    private GuruDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new GuruDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getPage(int $page, int $limit, string $search, ?string $gender = null): array
    {
        $result = $this->dao->getPage($page, $limit, trim($search), $gender);
        return [
            'items' => $result['items'],
            'total' => $result['total'],
            'page' => $page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($result['total'] / $limit)),
        ];
    }

    public function getById(int $id): Guru
    {
        $row = $this->dao->getById($id);
        if (!$row) throw new InvalidArgumentException('Guru tidak ditemukan.');
        return $row;
    }

    public function create(array $input): Guru
    {
        $data = $this->validate($input);
        $model = new Guru(['nama' => $data['nama'], 'jenis_kelamin' => $data['jenis_kelamin'], 'nip' => $data['nip']]);
        $id = $this->dao->insert($model);
        return $this->getById($id);
    }

    public function update(int $id, array $input): Guru
    {
        $this->getById($id);
        $data = $this->validate($input);
        $model = new Guru(['nama' => $data['nama'], 'jenis_kelamin' => $data['jenis_kelamin'], 'nip' => $data['nip']]);
        $model->id_guru = $id;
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
        $required = ['nama', 'jenis_kelamin'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $input) || $input[$field] === '') throw new InvalidArgumentException("Field {$field} wajib diisi.");
        }
        $data = [];
        foreach (['nama', 'jenis_kelamin', 'nip'] as $field) $data[$field] = $input[$field] ?? null;
        if (!is_string($data['nama']) || trim($data['nama']) === '' || mb_strlen(trim($data['nama'])) > 100) throw new InvalidArgumentException('nama wajib diisi dan panjangnya tidak valid.');
        $data['nama'] = trim($data['nama']);
        if (!in_array($data['jenis_kelamin'], ['L','P'], true)) throw new InvalidArgumentException('jenis_kelamin harus L atau P.');
        if ($data['nip'] !== null && $data['nip'] !== '' && strlen((string)$data['nip']) > 18) throw new InvalidArgumentException('nip maksimal 18 karakter.');
        $data['nip'] = $data['nip'] ?? '';
        return $data;
    }
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/SiswaDAO.php';
require_once __DIR__ . '/../models/Siswa.php';

class SiswaService
{
    private SiswaDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new SiswaDAO($db);
    }

    public function getAll(): array
    {
        return $this->dao->getAll();
    }

    public function getPage(int $page, int $limit, string $search, ?int $idKelas = null): array
    {
        $result = $this->dao->getPage($page, $limit, trim($search), $idKelas);
        return [
            'items' => $result['items'],
            'total' => $result['total'],
            'page' => $page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($result['total'] / $limit)),
        ];
    }

    public function getById(int $id): Siswa
    {
        $row = $this->dao->getById($id);
        if (!$row) throw new InvalidArgumentException('Siswa tidak ditemukan.');
        return $row;
    }

    public function create(array $input): Siswa
    {
        $data = $this->validate($input);
        $model = new Siswa(['nama' => $data['nama'], 'jenis_kelamin' => $data['jenis_kelamin'], 'nisn' => $data['nisn'], 'id_kelas' => $data['id_kelas']]);
        $id = $this->dao->insert($model);
        return $this->getById($id);
    }

    public function update(int $id, array $input): Siswa
    {
        $this->getById($id);
        $data = $this->validate($input);
        $model = new Siswa(['nama' => $data['nama'], 'jenis_kelamin' => $data['jenis_kelamin'], 'nisn' => $data['nisn'], 'id_kelas' => $data['id_kelas']]);
        $model->id_siswa = $id;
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
        $required = ['nama', 'jenis_kelamin', 'nisn', 'id_kelas'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $input) || $input[$field] === '') throw new InvalidArgumentException("Field {$field} wajib diisi.");
        }
        $data = [];
        foreach (['nama', 'jenis_kelamin', 'nisn', 'id_kelas'] as $field) $data[$field] = $input[$field] ?? null;
        if (!is_string($data['nama']) || trim($data['nama']) === '' || mb_strlen(trim($data['nama'])) > 100) throw new InvalidArgumentException('nama wajib diisi dan panjangnya tidak valid.');
        $data['nama'] = trim($data['nama']);
        if (!in_array($data['jenis_kelamin'], ['L','P'], true)) throw new InvalidArgumentException('jenis_kelamin harus L atau P.');
        if (!preg_match('/^[0-9]{10}$/', (string)$data['nisn'])) throw new InvalidArgumentException('nisn wajib terdiri dari 10 digit angka.');
        $data['id_kelas'] = filter_var($data['id_kelas'], FILTER_VALIDATE_INT); if (!$data['id_kelas'] || $data['id_kelas'] < 1) throw new InvalidArgumentException('id_kelas harus berupa bilangan bulat positif.');
        return $data;
    }
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Controller/BaseController.php';
require_once __DIR__ . '/../services/GuruService.php';

class GuruController extends BaseController
{
    private GuruService $service;
    public function __construct(PDO $db) { $this->service = new GuruService($db); }
    public function index(): void
    {
        // Dengan ?page=... data dikirim per halaman; tanpa itu tetap seluruh data (kompatibel dengan laporan).
        if (isset($_GET['page'])) {
            [$page, $limit] = $this->pagination();
                        $gender = (string) ($_GET['jenis_kelamin'] ?? '');
            if ($gender !== '' && !in_array($gender, ['L', 'P'], true)) {
                throw new InvalidArgumentException('Filter jenis kelamin tidak valid.');
            }
            $this->json(
                $this->service->getPage(
                    $page,
                    $limit,
                    (string) ($_GET['q'] ?? ''),
                    $gender !== '' ? $gender : null
                ),
                'Daftar guru berhasil diambil.'
            );
            return;
        }
        $this->json($this->service->getAll(), 'Daftar guru berhasil diambil.');
    }
    public function show(): void { $this->json($this->service->getById($this->id())); }
    public function store(): void { $row = $this->service->create($this->body()); $this->json($row, 'Guru berhasil ditambahkan.', 201); }
    public function update(): void { $row = $this->service->update($this->id(), $this->body()); $this->json($row, 'Guru berhasil diperbarui.'); }
    public function destroy(): void { $this->service->delete($this->id()); $this->json(null, 'Guru berhasil dihapus.'); }
}

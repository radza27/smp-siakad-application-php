<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/Controller/BaseController.php';
require_once __DIR__ . '/../services/SiswaService.php';

class SiswaController extends BaseController
{
    private SiswaService $service;
    public function __construct(PDO $db) { $this->service = new SiswaService($db); }
    public function index(): void
    {
        // Dengan ?page=... data dikirim per halaman; tanpa itu tetap seluruh data (kompatibel dengan laporan).
        if (isset($_GET['page'])) {
            [$page, $limit] = $this->pagination();
            $limit = min($limit, 50);
            $idKelas = null;
            if (isset($_GET['id_kelas']) && $_GET['id_kelas'] !== '') {
                $validatedIdKelas = filter_var($_GET['id_kelas'], FILTER_VALIDATE_INT);
                if ($validatedIdKelas === false || $validatedIdKelas < 1) {
                    throw new InvalidArgumentException('Filter id_kelas tidak valid.');
                }
                $idKelas = (int) $validatedIdKelas;
            }
            $this->json(
                $this->service->getPage(
                    $page,
                    $limit,
                    (string) ($_GET['q'] ?? ''),
                    $idKelas === null ? null : (int) $idKelas
                ),
                'Daftar siswa berhasil diambil.'
            );
            return;
        }
        $this->json($this->service->getAll(), 'Daftar siswa berhasil diambil.');
    }
    public function show(): void { $this->json($this->service->getById($this->id())); }
    public function store(): void { $row = $this->service->create($this->body()); $this->json($row, 'Siswa berhasil ditambahkan.', 201); }
    public function update(): void { $row = $this->service->update($this->id(), $this->body()); $this->json($row, 'Siswa berhasil diperbarui.'); }
    public function destroy(): void { $this->service->delete($this->id()); $this->json(null, 'Siswa berhasil dihapus.'); }
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Controller/BaseController.php';
require_once __DIR__ . '/../services/JadwalService.php';

class JadwalController extends BaseController
{
    private JadwalService $service;

    public function __construct(PDO $db)
    {
        $this->service = new JadwalService($db);
    }

    public function index(): void
    {
        $this->json($this->service->getAll(), 'Daftar jadwal berhasil diambil.');
    }

    public function show(): void
    {
        $this->json($this->service->getById($this->id()));
    }

    public function store(): void
    {
        $row = $this->service->create($this->body());
        $this->json($row, 'Jadwal berhasil ditambahkan.', 201);
    }

    public function update(): void
    {
        $row = $this->service->update($this->id(), $this->body());
        $this->json($row, 'Jadwal berhasil diperbarui.');
    }

    public function destroy(): void
    {
        $this->service->delete($this->id());
        $this->json(null, 'Jadwal berhasil dihapus.');
    }
}

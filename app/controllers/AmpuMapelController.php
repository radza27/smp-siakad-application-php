<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Controller/BaseController.php';
require_once __DIR__ . '/../services/AmpuMapelService.php';

class AmpuMapelController extends BaseController
{
    private AmpuMapelService $service;

    public function __construct(PDO $db)
    {
        $this->service = new AmpuMapelService($db);
    }

    public function index(): void
    {
        $this->json($this->service->getAll(), 'Daftar ampu mata pelajaran berhasil diambil.');
    }

    public function show(): void
    {
        $this->json($this->service->getById($this->id()));
    }

    public function store(): void
    {
        $row = $this->service->create($this->body());
        $this->json($row, 'Ampu mata pelajaran berhasil ditambahkan.', 201);
    }

    public function update(): void
    {
        $row = $this->service->update($this->id(), $this->body());
        $this->json($row, 'Ampu mata pelajaran berhasil diperbarui.');
    }

    public function destroy(): void
    {
        $this->service->delete($this->id());
        $this->json(null, 'Ampu mata pelajaran berhasil dihapus.');
    }
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Controller/BaseController.php';
require_once __DIR__ . '/../services/LaporanService.php';

class LaporanController extends BaseController
{
    private LaporanService $service;

    public function __construct(PDO $db)
    {
        $this->service = new LaporanService($db);
    }

    public function jadwalKelas(): void
    {
        $idKelas = $this->queryId('id_kelas');

        $this->json(
            $this->service->getJadwalKelas($idKelas),
            'Laporan jadwal kelas berhasil diambil.'
        );
    }

    public function nilaiSiswa(): void
    {
        $idKelas = $this->queryId('id_kelas');
        $idMapel = $this->queryId('id_mapel');

        $this->json(
            $this->service->getNilaiSiswa($idKelas, $idMapel),
            'Laporan nilai siswa berhasil diambil.'
        );
    }

    private function queryId(string $key): ?int
    {
        if (!isset($_GET[$key]) || $_GET[$key] === '') {
            return null;
        }

        $id = filter_var($_GET[$key], FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            throw new InvalidArgumentException(
                "Parameter {$key} harus berupa bilangan bulat positif."
            );
        }

        return $id;
    }
}

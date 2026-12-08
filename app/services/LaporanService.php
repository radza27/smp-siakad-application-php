<?php
declare(strict_types=1);

require_once __DIR__ . '/../dao/LaporanDAO.php';

class LaporanService
{
    private LaporanDAO $dao;

    public function __construct(PDO $db)
    {
        $this->dao = new LaporanDAO($db);
    }

    public function getJadwalKelas(?int $idKelas = null): array
    {
        if ($idKelas !== null && $idKelas < 1) {
            throw new InvalidArgumentException('ID kelas tidak valid.');
        }

        return $this->dao->getJadwalKelas($idKelas);
    }

    public function getNilaiSiswa(
        ?int $idKelas = null,
        ?int $idMapel = null
    ): array {
        if ($idKelas !== null && $idKelas < 1) {
            throw new InvalidArgumentException('ID kelas tidak valid.');
        }

        if ($idMapel !== null && $idMapel < 1) {
            throw new InvalidArgumentException('ID mata pelajaran tidak valid.');
        }

        return $this->dao->getNilaiSiswa($idKelas, $idMapel);
    }
}

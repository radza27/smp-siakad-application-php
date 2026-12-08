<?php
declare(strict_types=1);

class NilaiSiswa
{
    public mixed $id_nilai = null;
    public mixed $id_siswa = null;
    public mixed $id_mapel = null;
    public mixed $nilai_tugas = null;
    public mixed $nilai_uts = null;
    public mixed $nilai_uas = null;

    public function __construct(array $data = [])
    {
        $this->id_nilai = $data['id_nilai'] ?? null;
        $this->id_siswa = $data['id_siswa'] ?? null;
        $this->id_mapel = $data['id_mapel'] ?? null;
        $this->nilai_tugas = $data['nilai_tugas'] ?? null;
        $this->nilai_uts = $data['nilai_uts'] ?? null;
        $this->nilai_uas = $data['nilai_uas'] ?? null;
    }
}

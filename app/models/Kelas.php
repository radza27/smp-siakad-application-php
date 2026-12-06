<?php
declare(strict_types=1);

class Kelas
{
    public mixed $id_kelas = null;
    public mixed $nama = null;
    public mixed $wali_kelas = null;
    public mixed $tingkat = null;
    public mixed $nama_wali_kelas = null;

    public function __construct(array $data = [])
    {
        $this->id_kelas = $data['id_kelas'] ?? null;
        $this->nama = $data['nama'] ?? null;
        $this->wali_kelas = $data['wali_kelas'] ?? null;
        $this->tingkat = $data['tingkat'] ?? null;
        $this->nama_wali_kelas = $data['nama_wali_kelas'] ?? null;
    }
}

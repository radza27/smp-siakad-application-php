<?php
declare(strict_types=1);

class Siswa
{
    public mixed $id_siswa = null;
    public mixed $nama = null;
    public mixed $jenis_kelamin = null;
    public mixed $nisn = null;
    public mixed $id_kelas = null;
    public mixed $nama_kelas = null;
    public mixed $tingkat = null;

    public function __construct(array $data = [])
    {
        $this->id_siswa = $data['id_siswa'] ?? null;
        $this->nama = $data['nama'] ?? null;
        $this->jenis_kelamin = $data['jenis_kelamin'] ?? null;
        $this->nisn = $data['nisn'] ?? null;
        $this->id_kelas = $data['id_kelas'] ?? null;
        $this->nama_kelas = $data['nama_kelas'] ?? null;
        $this->tingkat = $data['tingkat'] ?? null;
    }
}

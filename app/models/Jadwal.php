<?php
declare(strict_types=1);

class Jadwal
{
    public mixed $id_jadwal = null;
    public mixed $id_ampu = null;
    public mixed $id_hari = null;
    public mixed $id_kelas = null;
    public mixed $waktu_mulai = null;
    public mixed $waktu_selesai = null;

    public function __construct(array $data = [])
    {
        $this->id_jadwal = $data['id_jadwal'] ?? null;
        $this->id_ampu = $data['id_ampu'] ?? null;
        $this->id_hari = $data['id_hari'] ?? null;
        $this->id_kelas = $data['id_kelas'] ?? null;
        $this->waktu_mulai = $data['waktu_mulai'] ?? null;
        $this->waktu_selesai = $data['waktu_selesai'] ?? null;
    }
}

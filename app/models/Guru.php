<?php
declare(strict_types=1);

class Guru
{
    public mixed $id_guru = null;
    public mixed $nama = null;
    public mixed $jenis_kelamin = null;
    public mixed $nip = null;

    public function __construct(array $data = [])
    {
        $this->id_guru = $data['id_guru'] ?? null;
        $this->nama = $data['nama'] ?? null;
        $this->jenis_kelamin = $data['jenis_kelamin'] ?? null;
        $this->nip = $data['nip'] ?? null;
    }
}

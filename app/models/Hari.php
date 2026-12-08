<?php
declare(strict_types=1);

class Hari
{
    public mixed $id_hari = null;
    public mixed $nama = null;

    public function __construct(array $data = [])
    {
        $this->id_hari = $data['id_hari'] ?? null;
        $this->nama = $data['nama'] ?? null;
    }
}

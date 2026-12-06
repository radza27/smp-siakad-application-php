<?php
declare(strict_types=1);

class Mapel
{
    public mixed $id_mapel = null;
    public mixed $nama = null;

    public function __construct(array $data = [])
    {
        $this->id_mapel = $data['id_mapel'] ?? null;
        $this->nama = $data['nama'] ?? null;
    }
}

<?php
declare(strict_types=1);

class AmpuMapel
{
    public mixed $id_ampu = null;
    public mixed $id_guru = null;
    public mixed $id_mapel = null;

    public function __construct(array $data = [])
    {
        $this->id_ampu = $data['id_ampu'] ?? null;
        $this->id_guru = $data['id_guru'] ?? null;
        $this->id_mapel = $data['id_mapel'] ?? null;
    }
}

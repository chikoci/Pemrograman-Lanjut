<?php

namespace App\Models;

use App\Interfaces\CanAssist;

class AsistenDosen extends Mahasiswa implements CanAssist {
    public function assist(string $mataKuliah): string {
        return $this->getNama() . " membantu mengajar mata kuliah " . $mataKuliah;
    }
}

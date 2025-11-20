<?php

namespace App\Traits;

trait CanTeach {
    public function teach(string $mataKuliah): string {
        return $this->getNama() . " sedang mengajar mata kuliah " . $mataKuliah;
    }
}

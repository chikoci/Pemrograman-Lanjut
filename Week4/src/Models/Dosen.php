<?php

namespace App\Models;

use App\Interfaces\HasContact;
use App\Traits\CanTeach;

class Dosen extends Person implements HasContact {
    use CanTeach;

    private string $nidn;
    private string $keahlian;

    public function __construct(string $id, string $nama, string $nidn, string $keahlian) {
        parent::__construct($id, $nama);
        $this->nidn = $nidn;
        $this->keahlian = $keahlian;
    }

    public function getRole(): string {
        return 'Dosen';
    }

    public function deskripsi(): string {
        return $this->nidn . ' - ' . $this->getNama() . ' (' . $this->keahlian . ')';
    }

    public function getEmail(): string {
        $emailNama = strtolower(str_replace(' ', '.', $this->getNama()));
        return $emailNama . '@kampus.ac.id';
    }
}

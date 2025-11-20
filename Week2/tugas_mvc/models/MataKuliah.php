<?php

class MataKuliah {
    public $kode;
    public $nama;
    public $sks;
    public $semester;

    public function __construct($kode, $nama, $sks, $semester) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
        $this->semester = $semester;
    }
}

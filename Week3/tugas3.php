<?php

class MataKuliah {
    private $kode;
    private $nama;
    private $sks;
    public function __construct($kode, $nama, $sks) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
    }
    public function ringkas() {
        return "{$this->kode} - {$this->nama} ({$this->sks} SKS)";
    }
    public function getSks() {
        return $this->sks;
    }
    public function getKode() {
        return $this->kode;
    }
    public function getNama() {
        return $this->nama;
    }
}

class KRS {
    private $daftarMataKuliah;
    private $maxSks;
    public function __construct($maxSks = 24) {
        $this->daftarMataKuliah = [];
        $this->maxSks = $maxSks;
    }
    public function tambah(MataKuliah $mk) {
        $totalSksBaru = $this->totalSks() + $mk->getSks();
        if ($totalSksBaru > $this->maxSks) {
            return "<span class='gagal'>❌ Gagal menambahkan {$mk->getNama()}. Total SKS melebihi batas ({$this->maxSks} SKS).</span>";
        }
        $this->daftarMataKuliah[] = $mk;
        return "<span class='berhasil'>✅ Berhasil menambahkan {$mk->getNama()} ke KRS.</span>";
    }
    public function totalSks() {
        $total = 0;
        foreach ($this->daftarMataKuliah as $mk) {
            $total += $mk->getSks();
        }
        return $total;
    }
    public function daftar() {
        if (empty($this->daftarMataKuliah)) {
            return "KRS masih kosong.";
        }
        $result = "<ul>";
        foreach ($this->daftarMataKuliah as $mk) {
            $result .= "<li>" . $mk->ringkas() . "</li>";
        }
        $result .= "</ul>";
        return $result;
    }
    public function jumlahMataKuliah() {
        return count($this->daftarMataKuliah);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem KRS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 30px;
            background: linear-gradient(to right, #dbeafe, #f0f9ff);
            color: #333;
        }
        h2 {
            text-align: center;
            color: #1e40af;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 10px;
        }
        h3 {
            margin-top: 30px;
            color: #1e3a8a;
        }
        .box {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        ul {
            padding-left: 20px;
        }
        li {
            margin: 6px 0;
        }
        .berhasil {
            color: green;
            font-weight: bold;
        }
        .gagal {
            color: red;
            font-weight: bold;
        }
        .summary {
            background: #e0f2fe;
            border-left: 6px solid #0284c7;
            padding: 12px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h2>Sistem KRS - Kartu Rencana Studi</h2>

<div class="box">
    <h3>Daftar Mata Kuliah yang Tersedia:</h3>
    <?php
    $mk1 = new MataKuliah("SI101", "Interaksi Manusia dan Komputer", 3);
    $mk2 = new MataKuliah("SI102", "Pemrograman Lanjut", 4);
    $mk3 = new MataKuliah("SI103", "Matematika Diskrit 2", 3);
    $mk4 = new MataKuliah("SI104", "Jaringan Komputer", 3);
    $mk5 = new MataKuliah("SI105", "Desain Manajemen Jaringan Komputer", 4);
    $mk6 = new MataKuliah("SI106", "Basis Data", 4);
    $mk7 = new MataKuliah("SI107", "Statistika Sistem Informasi", 3);
    $mk8 = new MataKuliah("MK101", "Kewarganegaraan", 2);

    $semuaMataKuliah = [$mk1, $mk2, $mk3, $mk4, $mk5, $mk6, $mk7, $mk8];

    echo "<ul>";
    foreach ($semuaMataKuliah as $mk) {
        echo "<li>" . $mk->ringkas() . "</li>";
    }
    echo "</ul>";
    ?>
</div>

<div class="box">
    <h3>Proses Pengisian KRS:</h3>
    <?php
    $krs = new KRS();
    echo $krs->tambah($mk1) . "<br>"; 
    echo $krs->tambah($mk2) . "<br>"; 
    echo $krs->tambah($mk3) . "<br>"; 
    echo $krs->tambah($mk4) . "<br>"; 
    echo $krs->tambah($mk5) . "<br>"; 
    echo $krs->tambah($mk6) . "<br>"; 
    echo $krs->tambah($mk7) . "<br>"; 
    echo $krs->tambah($mk8) . "<br>"; 
    ?>
</div>

<div class="box">
    <h3>Hasil KRS:</h3>
    <?php echo $krs->daftar(); ?>
</div>

<div class="summary">
    <h3>Ringkasan:</h3>
    Jumlah Mata Kuliah: <?php echo $krs->jumlahMataKuliah(); ?> <br>
    Total SKS: <?php echo $krs->totalSks(); ?> / 24 SKS
</div>

<div class="box">
    <h3>Test dengan Batas SKS Berbeda (18 SKS):</h3>
    <?php
    $krsKecil = new KRS(18);
    echo $krsKecil->tambah($mk1) . "<br>";
    echo $krsKecil->tambah($mk2) . "<br>";
    echo $krsKecil->tambah($mk3) . "<br>";
    echo $krsKecil->tambah($mk4) . "<br>";
    echo $krsKecil->tambah($mk5) . "<br>";
    ?>
    <div class="summary">
        <?php echo $krsKecil->daftar(); ?>
        Total SKS KRS Kecil: <?php echo $krsKecil->totalSks(); ?> / 18 SKS
    </div>
</div>

</body>
</html>
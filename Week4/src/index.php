<?php

require_once __DIR__ . '/Core/Autoloader.php';

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\AsistenDosen;
use App\Models\Person;

$m1 = new Mahasiswa("M1", "Chiko Dhiva Pramana", "10241017", "Sistem Informasi");
$m2 = new Mahasiswa("M2", "Catherine Gunawan", "16241014", "Statistika");
$ad1 = new AsistenDosen("M3", "Muhammad Athala Romero", "10231059", "Sistem Informasi");
$d1 = new Dosen("D1", "Aidil Saputra Kirsan, S.ST., M.Tr.Kom", "-", "Jaringan Komputer");

$persons = [$m1, $m2, $ad1, $d1];

$countMahasiswa = 0;
$countAsdos = 0;
$countDosen = 0;
foreach ($persons as $p) {
    if ($p instanceof Mahasiswa && !($p instanceof AsistenDosen)) {
        $countMahasiswa++;
    }
    if ($p instanceof AsistenDosen) {
        $countAsdos++;
    }
    if ($p instanceof Dosen) {
        $countDosen++;
    }
}
$total = $countMahasiswa + $countAsdos + $countDosen;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Demo Inheritance OOP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Demo OOP Lanjutan</h1>

<h2>Tabel Person</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM / NIDN</th>
            <th>Role</th>
            <th>Deskripsi</th>
            <th>Email</th>
            <th>Perkenalan</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($persons as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p->getId()); ?></td>
            <td><?= htmlspecialchars($p->getNama()); ?></td>
            <td>
                <?php 
                if ($p instanceof Mahasiswa || $p instanceof Dosen) {
                    echo htmlspecialchars($p->deskripsi() ? explode(' - ', $p->deskripsi())[0] : '-');
                } else {
                    echo '-';
                }
                ?>
            </td>
            <td><?= htmlspecialchars($p->getRole()); ?></td>
            <td><?= htmlspecialchars($p->deskripsi()); ?></td>
            <td><?= htmlspecialchars($p->getEmail()); ?></td>
            <td><?= htmlspecialchars($p->introduce()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Tabel Mata Kuliah</h2>
<table>
    <thead>
        <tr>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Asisten Dosen</th>
        </tr>
    </thead>
    <tbody>
    <tr>
        <td>Matematika Diskrit 1</td>
        <td>
            <?php foreach ($persons as $p) {
                if ($p instanceof Dosen) {
                    echo htmlspecialchars($p->getNama());
                }
            } ?>
        </td>
        <td>
            <?php foreach ($persons as $p) {
                if ($p instanceof AsistenDosen) {
                    echo htmlspecialchars($p->getNama());
                }
            } ?>
        </td>
    </tr>
    </tbody>
</table>

<h2>Demonstrasi Teach & Assist</h2>
<table>
    <tbody>
        <tr>
            <td>
                <ul>
                <?php foreach ($persons as $p) {
                    if ($p instanceof Dosen) {
                        echo "<li><strong>Dosen:</strong> " . htmlspecialchars($p->getNama()) . " – " . htmlspecialchars($p->teach('Matematika Diskrit 1')) . "</li>";
                    }
                } ?>
                <?php foreach ($persons as $p) {
                    if ($p instanceof AsistenDosen) {
                        echo "<li><strong>Asisten Dosen:</strong> " . htmlspecialchars($p->getNama()) . " – " . htmlspecialchars($p->assist('Matematika Diskrit 1', $d1)) . "</li>";
                    }
                } ?>
                </ul>
            </td>
        </tr>
    </tbody>
</table>

<h2>Total Instance Person</h2>
<table>
    <thead>
        <tr>
            <th>Role</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Mahasiswa</td>
            <td><?= $countMahasiswa; ?></td>
        </tr>
        <tr>
            <td>Asisten Dosen</td>
            <td><?= $countAsdos; ?></td>
        </tr>
        <tr>
            <td>Dosen</td>
            <td><?= $countDosen; ?></td>
        </tr>
        <tr>
            <th>Total Orang</th>
            <th><?= $total; ?></th>
        </tr>
    </tbody>
</table>

</body>
</html>

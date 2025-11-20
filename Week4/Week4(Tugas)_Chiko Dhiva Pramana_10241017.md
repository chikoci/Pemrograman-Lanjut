# Laporan Praktikum Pemrograman Lanjut
## Identitas Mahasiswa

- Nama: Chiko Dhiva Pramana
- NIM: 10241017
- Kelas: Pemrograman Lanjut A
- Program Studi: Sistem Informasi
- Minggu ke-: 4
- Tanggal Praktikum: 24/9/2025

---

<div style="text-align: justify;">

## Tujuan Praktikum

- Memahami inheritance (pewarisan) antar class.
- Menggunakan abstract class & abstract method.
- Mengimplementasikan interface.
- Memakai trait untuk reuse perilaku.
- Memahami properti & method `static`.
- Menggunakan autoload sederhana (`spl_autoload_register`).
- Menerapkan namespace untuk struktur rapi.

---

## Ringkasan Materi

Modul ini membahas konsep lanjutan dalam OOP seperti inheritance, abstract class, interface, trait, static, autoload, dan namespace. Inheritance memungkinkan pewarisan properti dan method antar class, sementara abstract class berfungsi sebagai cetakan dasar yang tidak bisa diinstansiasi langsung. Interface dipakai untuk mendeklarasikan kontrak method, sedangkan trait digunakan untuk berbagi kode agar tidak terjadi duplikasi. Static dimanfaatkan untuk properti dan method yang melekat pada class, bukan objek. Autoload memudahkan pemanggilan class tanpa banyak `require`, dan namespace menjaga struktur kode tetap rapi serta menghindari konflik nama.

---

## Soal/Tugas (Deskripsi)

Tugas praktikum ini meminta mahasiswa untuk menerapkan konsep OOP lanjutan yang sudah dipelajari, mulai dari inheritance, abstract class, interface, trait, hingga penggunaan static, autoload, dan namespace. Implementasi dilakukan dengan menambahkan class turunan, interface baru, serta trait sesuai kebutuhan, kemudian mendemonstrasikan hasilnya melalui file index.php.

---

## Struktur Folder

```
Week4/
├─ Week4.md
└─ src/
   ├─ Core/
   │  └─ Autoloader.php
   ├─ Models/
   │  ├─ Person.php
   │  └─ Mahasiswa.php
   │  └─ Dosen.php
   │  └─ AsistenDosen.php
   ├─ Traits/
   │  └─ CanIntroduce.php
   │  └─ CanTeach.php
   ├─ Interfaces/
   │  └─ HasIdentity.php
   │  └─ HasContact.php
   │  └─ CanAssist.php
   └─ index.php
```

### Soal 1 — Tambah Class

**Tambah class `Dosen` yang extends `Person` (punya properti `nidn` & `keahlian`).**  

---

### Soal 2 — Implementasikan

**Implementasikan method `deskripsi()` pada `Dosen` menampilkan: `NIDN - Nama (Keahlian)`.**

---

### Soal 3 — Buat Interface

**Buat interface baru `HasContact` dengan method `getEmail(): string` lalu implement di `Dosen` & `Mahasiswa` (email sederhana: lower(nama)@kampus.ac.id, spasi menjadi titik).**  

---

### Soal 4 — Buat Trait

**Buat trait `CanTeach` dengan method `teach($mataKuliah)` (return string). Gunakan di `Dosen` saja.**  

---

### Soal 5 — Tampilkan

**Tampilkan di index:**
   - Daftar semua Person (Mahasiswa & Dosen) dengan role & email.
   - Panggil `teach()` untuk objek `Dosen`.
   - Total instance Person.

---

### Soal 6 — Tambah Class (Bonus)

**(Bonus) Tambah class `AsistenDosen` extends `Mahasiswa` + implement interface tambahan buatan kamu sendiri.**

---

## Jawaban (Kode & Output)
### Jawaban Soal 1 - 6

**Lokasi File Utama**: `c:\xampp\htdocs\Week4\src\index.php`

**Source Code**

**Autoloader.php**
```php
<?php

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
```

**CanAssist.php**
```php
<?php

namespace App\Interfaces;

interface CanAssist {
    public function assist(string $mataKuliah): string;
}
```

**HasContact.php**
```php
<?php

namespace App\Interfaces;

interface HasContact {
    public function getEmail(): string;
}
```

**HasIdentity.php**
```php
<?php

namespace App\Interfaces;

interface HasIdentity {
    public function getId(): string;
    public function getNama(): string;
}
```

**AsistenDosen.php**
```php
<?php

namespace App\Models;

use App\Interfaces\CanAssist;

class AsistenDosen extends Mahasiswa implements CanAssist {
    public function assist(string $mataKuliah): string {
        return $this->getNama() . " membantu mengajar mata kuliah " . $mataKuliah;
    }
}
```

**Dosen.php**
```php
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
```

**Mahasiswa.php**
```php
<?php

namespace App\Models;

use App\Interfaces\HasContact;

class Mahasiswa extends Person implements HasContact {
    private string $nim;
    private string $jurusan;

    public function __construct(string $id, string $nama, string $nim, string $jurusan) {
        parent::__construct($id, $nama);
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function getRole(): string {
        return 'Mahasiswa';
    }

    public function deskripsi(): string {
        return $this->nim . ' - ' . $this->getNama() . ' (' . $this->jurusan . ')';
    }

    public function getEmail(): string {
        $emailNama = strtolower(str_replace(' ', '.', $this->getNama()));
        return $emailNama . '@kampus.ac.id';
    }
}
```

**person.php**
```php
<?php

namespace App\Models;

use App\Interfaces\HasIdentity;
use App\Traits\CanIntroduce;

class Person implements HasIdentity {
    use CanIntroduce;

    private string $id;
    private string $nama;

    private static int $counter = 0;

    public function __construct(string $id, string $nama) {
        $this->id = $id;
        $this->nama = $nama;
        self::$counter++;
    }

    public function getId(): string {
        return $this->id;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getRole(): string {
        return "Person";
    }

    public static function getJumlah(): int {
        return self::$counter;
    }
}
```

**CanIntroduce.php**
```php
<?php

namespace App\Traits;

trait CanIntroduce {
    public function introduce(): string {
        return "Halo, saya " . $this->getNama();
    }
}
```

**CanTeach.php**
```php
<?php

namespace App\Traits;

trait CanTeach {
    public function teach(string $mataKuliah): string {
        return $this->getNama() . " sedang mengajar mata kuliah " . $mataKuliah;
    }
}
```

**index.php**
```php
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
```

**Cara Menjalankan (opsional)**

1. Simpan Code di `c:\xampp\htdocs\Week4\src`
2. Buka XAMPP terlebih dahulu
3. Mengaktifkan Apache dan MySQL di XAMPP
4. lalu, Buka Web Browser lalu ketik `http://localhost/Week4/src/index.php` (Sesuai dengan nama file kita)

**SS Hasil Output**

![Output Soal 1-6 (Atas)](image.png)
![Output Soal 1-6 (Bawah)](image-1.png)

**Uji Coba Tambahan (opsional)**  
Tidak ada

**Catatan/Kendala**  
Tidak ada

---

## Pembahasan

Pada praktikum ini telah diterapkan konsep OOP lanjutan meliputi inheritance, abstract class, interface, trait, static, autoload, dan namespace. Inheritance digunakan untuk membentuk hierarki class seperti `Mahasiswa`, `Dosen`, dan `AsistenDosen` yang sama-sama diturunkan dari `Person`. Class `Dosen` dan `Mahasiswa` mengimplementasikan interface `HasContact` untuk menyediakan email sesuai format yang ditentukan, sedangkan `AsistenDosen` mengimplementasikan interface tambahan `CanAssist` untuk mendefinisikan perannya membantu dosen.

Selain itu, trait `CanTeach` digunakan untuk menambahkan perilaku mengajar pada class `Dosen`, sedangkan trait `CanIntroduce` dipakai pada `Person` agar semua turunannya dapat melakukan perkenalan. Properti dan method static pada Person berfungsi untuk menghitung total instance yang dibuat. Autoload (`spl_autoload_register`) serta penggunaan namespace membantu menjaga kerapian struktur folder dan mempermudah pemanggilan class tanpa `require` berulang.

Hasil implementasi ditampilkan melalui `index.php` dalam bentuk tabel, yang memuat identitas semua objek, deskripsi, role, email, serta demonstrasi aksi `teach()` dan `assist()`. Output menunjukkan bahwa semua konsep telah berjalan sesuai tujuan praktikum.

---

## Kesimpulan

Dari praktikum ini dapat disimpulkan bahwa penggunaan inheritance, interface, trait, dan static memungkinkan pengelolaan class yang lebih fleksibel serta mengurangi duplikasi kode. Autoload dan namespace juga sangat membantu dalam menjaga kerapian struktur program. Melalui implementasi `Dosen`, `Mahasiswa`, dan `AsistenDosen`, mahasiswa dapat memahami bagaimana konsep OOP lanjutan saling melengkapi dan dapat digunakan untuk membangun aplikasi yang lebih terorganisir dan mudah dikembangkan.

---

## Lampiran (Opsional)
Tidak ada

---

## Checklist Pengumpulan

- [ ] Biodata/Identitas lengkap dan benar
- [ ] Tujuan dan ringkasan materi diisi singkat-padat
- [ ] Setiap soal pada bagian Soal/Tugas memiliki deskripsi jelas
- [ ] Setiap jawaban memiliki kode, cara run (jika perlu), dan SS output yang valid
- [ ] Kode rapi, dapat dijalankan, dan diberi komentar seperlunya
- [ ] Gambar berada di folder yang benar (mis. `./images/…`) dan tampil di laporan
- [ ] Instruksi/placeholder dihapus sebelum submit

---

## Catatan Penilaian (Diisi Asisten)

- Kesesuaian solusi dengan soal: \_\_/40
- Kualitas kode (struktur, kerapian, komentar): \_\_/25
- Kelengkapan bukti (SS, uji coba): \_\_/20
- Pembahasan & kesimpulan: \_\_/15

Komentar: _…_

-- Active: 1761218254352@@127.0.0.1@3306@uts_jadwal
-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS uts_jadwal;
USE uts_jadwal;

-- 1. Tabel Program Studi
CREATE TABLE prodi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_prodi VARCHAR(100) NOT NULL
);

-- 2. Tabel Users (Mahasiswa)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    prodi_id INT,
    FOREIGN KEY (prodi_id) REFERENCES prodi(id)
);

-- 3. Tabel Dosen
CREATE TABLE dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(30) UNIQUE,
    nama_dosen VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    prodi_id INT,
    FOREIGN KEY (prodi_id) REFERENCES prodi(id)
);

-- 4. Tabel Mata Kuliah
CREATE TABLE mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(20) UNIQUE,
    nama_matakuliah VARCHAR(100) NOT NULL,
    semester INT NOT NULL,
    prodi_id INT,
    FOREIGN KEY (prodi_id) REFERENCES prodi(id)
);

-- 5. Tabel Hari
CREATE TABLE hari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_hari VARCHAR(20) NOT NULL
);

-- 6. Tabel Waktu (Sesi)
CREATE TABLE waktu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sesi VARCHAR(20) NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME NOT NULL
);

-- 7. Tabel Ruang (Tempat)
CREATE TABLE ruang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruang VARCHAR(20) NOT NULL UNIQUE
);

-- 8. Tabel Jadwal (Tabel Utama)
CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matakuliah_id INT NOT NULL,
    dosen_id INT NOT NULL,
    hari_id INT NOT NULL,
    waktu_id INT NOT NULL,
    ruang_id INT NOT NULL,
    prodi_id INT NOT NULL,
    semester INT NOT NULL,
    `deleted_at` DATETIME DEFAULT NULL, -- Untuk Soft Delete
    FOREIGN KEY (matakuliah_id) REFERENCES mata_kuliah(id),
    FOREIGN KEY (dosen_id) REFERENCES dosen(id),
    FOREIGN KEY (hari_id) REFERENCES hari(id),
    FOREIGN KEY (waktu_id) REFERENCES waktu(id),
    FOREIGN KEY (ruang_id) REFERENCES ruang(id),
    FOREIGN KEY (prodi_id) REFERENCES prodi(id)
);

-- Data Prodi
INSERT INTO prodi (id, nama_prodi) VALUES
(1, 'Sistem Informasi'),
(2, 'Statistika');

-- Data Users (Password di-hash)
-- 'ketrin' untuk Chiko
-- 'chiko' untuk Catherine
INSERT INTO users (id, nim, nama_lengkap, `password`, prodi_id) VALUES
(1, '10241017', 'Chiko Dhiva Pramana', '$2y$10$FMuhNWApwgIVyDx2AadtyO/Y.9odBKroRxRDaB4ePyD83Gwv9GNpe', 1),
(2, '16241014', 'Catherine Gunawan', '$2y$10$vMx4A9yTvuht1RlFfHwMQ.A0pOgILk4RVeZzsT46fdE4rtc/PqGli', 2);

-- Data Hari
INSERT INTO hari (id, nama_hari) VALUES
(1, 'Senin'), (2, 'Selasa'), (3, 'Rabu'), (4, 'Kamis'), (5, 'Jumat');

-- Data Waktu (Sesi)
INSERT INTO waktu (id, sesi, waktu_mulai, waktu_selesai) VALUES
(1, 'Sesi 1', '07:30:00', '10:00:00'),
(2, 'Sesi 2', '10:20:00', '12:00:00'),
(3, 'Sesi 3', '13:00:00', '15:30:00'),
(4, 'Sesi 4', '15:50:00', '17:30:00');

-- Data Ruang
INSERT INTO ruang (id, nama_ruang) VALUES
(1, 'E102'), (2, 'E307'), (3, 'E101'), (4, 'B106'), (5, 'E205'), (6, 'E105'),
(7, 'F101'), (8, 'F204'), (9, 'F104'), (10, 'E201'), (11, 'LabKom C'), (12, 'LabKom F'), (13, 'Dummy Room');

-- Data Dosen (Sistem Informasi - Prodi 1)
INSERT INTO dosen (nip, nama_dosen, email, prodi_id) VALUES
('199111032022012004', 'Nursanti Novi Arisa, M.Kom.', 'Nursanti.novi[at]lecturer.itk.ac.id', 1),
('199808102025062011', 'Rosa Eliviani, S.Kom., M.T.', 'rosa.eliviani[at]lecturer.itk.ac.id', 1),
('199001082022012003', 'Sri Rahayu Natasia, S.Komp, M.Si., M.Sc.', 'natasia.ayu[at]lecturer.itk.ac.id', 1),
('199107152022032016', 'Vika Fitratunnany Insanittaqwa, S.Kom., M.Kom.', 'vika.fitra[at]lecturer.itk.ac.id', 1),
(NULL, 'Wahyuni Lasniah, ST.', 'wahyuni.lasniah[at]staff.itk.ac.id', 1),
('199008092019032016', 'Yuyun Tri Wiranti, S.Kom., M.MT', 'yuyun[at]lecturer.itk.ac.id', 1),
('199403172025061004', 'Aidil Saputra Kirsan, S.ST., M.Tr.Kom', 'aidil[at]lecturer.itk.ac.id', 1),
('199209182022031009', 'Arif Wicaksono Septyanto, M.Kom', 'arif.wicaksono[at]lecturer.itk.ac.id', 1),
('199208012019031010', 'Dwi Arief Prambudi, M.Kom.', 'dwiariefp[at]lecturer.itk.ac.id', 1),
('199510172024062001', 'Dwi Nur Amalia, S.Kom., M.Kom', 'amalia[at]lecturer.itk.ac.id', 1),
('199203302024061002', 'Hendy Indrawan Sunardi, S.Kom., M.Eng.', 'hendyindrawan[at]lecturer.itk.ac.id', 1),
('199306202022041001', 'Henokh Lugo Hariyanto, M.Sc.', 'henokh.lugo[at]lecturer.itk.ac.id', 1),
('199010192019031008', 'Ir. I Putu Deny Arthawan Sugih Prabowo, M.Eng.', 'putudeny.asp[at]lecturer.itk.ac.id', 1),
('198904152018032001', 'Lovinta Happy Atrinawati, S.T., M.T., CISA', 'lovinta[at]lecturer.itk.ac.id', 1),
('199405112019031010', 'M. Gilvy Langgawan Putra, S.Kom., M.MT', 'gilvy.langgawan[at]lecturer.itk.ac.id', 1),
('199208302019031016', 'M. Ihsan Alfani Putera S. Tr. Kom, M. Kom', 'ihsanalfani[at]lecturer.itk.ac.id', 1);

-- Data Dosen (Statistika - Prodi 2)
INSERT INTO dosen (nip, nama_dosen, email, prodi_id) VALUES
('199306xxxxxxxxxxxx', 'Surya Puspita Sari, S.Si., M.Si', 'surya.puspita[at]lecturer.itk.ac.id', 2),
('198902xxxxxxxxxxxx', 'Syalam Ali Wira Dinata Simatupang, S.Si., M.Si.', 'syalam_ali_wira_dinata[at]lecturer.itk.ac.id', 2),
('199909xxxxxxxxxxxx', 'Yumna Aqila Kaltsum, S.Si., M.Stat.', 'yumna.kaltsum[at]lecturer.itk.ac.id', 2),
('100320229', 'Akbar Taufik Amrullah, S.H., M.Kn.', 'akbar.taufik[at]lecturer.itk.ac.id', 2),
('199312xxxxxxxxxxxx', 'Diana Nurlaily, S.Si., M.Stat.', 'diana.nurlaily[at]lecturer.itk.ac.id', 2),
('199310xxxxxxxxxxxx', 'Farida Nur Hayati, S.Si., M.Stat.', 'farida.nur[at]lecturer.itk.ac.id', 2),
('199208xxxxxxxxxxxx', 'Farida Nur Hidayah, S.H., M.H.', 'farida.hidayah[at]lecturer.itk.ac.id', 2),
('199303xxxxxxxxxxxx', 'Irma Fitria, S.Si., M.Si.', 'irma.fitria[at]lecturer.itk.ac.id', 2),
('200002xxxxxxxxxxxx', 'Kevin Agung Fernanada Rifki, S.Stat., M.Stat.', 'kevin.rifki[at]lecturer.itk.ac.id', 2),
('200004xxxxxxxxxxxx', 'Magdalena Effendi, S.Stat., M.Stat.', 'magdalena.effendi[at]lecturer.itk.ac.id', 2),
('199003xxxxxxxxxxxx', 'Mega Silfiani, S.Si., M.Si., M.Sc.', 'megasilfiani[at]lecturer.itk.ac.id', 2),
('199212xxxxxxxxxxxx', 'Riki Herliansyah, S.Si., M.Stats., Ph.D.', 'rherliansyah[at]lecturer.itk.ac.id', 2),
('198911xxxxxxxxxxxx', 'Sigit Pancahayani, S.Si., M.Si', 'spancahayani[at]lecturer.itk.ac.id', 2);

-- Data Mata Kuliah (Prodi 1 - SI)
INSERT INTO mata_kuliah (kode_mk, nama_matakuliah, semester, prodi_id) VALUES
('SI101', 'Pengantar SI', 1, 1), ('SI102', 'Algoritma', 1, 1),
('SI201', 'Struktur Data', 2, 1), ('SI202', 'Basis Data 1', 2, 1),
('SI301', 'DPB A', 3, 1), ('SI302', 'Prak SSI A', 3, 1), ('SI303', 'Prak DPB A', 3, 1),
('SI304', 'PL A', 3, 1), ('SI305', 'Prak PL A', 3, 1), ('SI306', 'Prak BD A', 3, 1),
('SI307', 'BD A', 3, 1), ('SI308', 'SSI A', 3, 1), ('SI309', 'DMJK A', 3, 1),
('SI310', 'Prak DMJK A', 3, 1), ('SI311', 'MD 2 A', 3, 1);

-- Data Mata Kuliah (Prodi 2 - Statistika)
INSERT INTO mata_kuliah (kode_mk, nama_matakuliah, semester, prodi_id) VALUES
('ST101', 'Kalkulus 1', 1, 2), ('ST102', 'Pengantar Probabilitas', 1, 2),
('ST201', 'Kalkulus 2', 2, 2), ('ST202', 'Metode Statistika', 2, 2),
('ST301', 'Official Statistics', 3, 2), ('ST302', 'Statistika Matematika 1', 3, 2),
('ST303', 'Analisis Regresi', 3, 2), ('ST304', 'Metode Numerik', 3, 2),
('ST305', 'Praktikum Komputasi Statistika Lanjut', 3, 2), ('ST306', 'Praktikum Metode Numerik', 3, 2),
('ST307', 'Desain Eksperimen A', 3, 2), ('ST308', 'Komputasi Statistika Lanjut', 3, 2),
('ST309', 'Riset Operasi', 3, 2);

-- Data Jadwal (Prodi 1 - SI - Semester 3)
INSERT INTO jadwal (matakuliah_id, dosen_id, hari_id, waktu_id, ruang_id, prodi_id, semester) VALUES
(5, 1, 1, 1, 1, 1, 3), (6, 2, 1, 3, 1, 1, 3), (7, 1, 1, 4, 1, 1, 3),
(8, 3, 2, 4, 2, 1, 3), (9, 3, 3, 2, 1, 1, 3), (10, 4, 3, 3, 1, 1, 3),
(11, 4, 4, 1, 3, 1, 3), (12, 2, 4, 2, 4, 1, 3), (13, 5, 4, 3, 2, 1, 3),
(14, 5, 5, 2, 5, 1, 3), (15, 6, 5, 3, 6, 1, 3);

-- Data Jadwal (Prodi 2 - Statistika - Semester 3)
INSERT INTO jadwal (matakuliah_id, dosen_id, hari_id, waktu_id, ruang_id, prodi_id, semester) VALUES
(18, 17, 1, 1, 7, 2, 3), (19, 18, 1, 3, 8, 2, 3), (20, 19, 2, 3, 9, 2, 3),
(21, 20, 3, 2, 10, 2, 3), (22, 21, 4, 1, 11, 2, 3), (23, 20, 4, 2, 12, 2, 3),
(24, 22, 4, 3, 8, 2, 3), (25, 21, 5, 2, 5, 2, 3), (26, 23, 5, 3, 10, 2, 3);

-- Data Dummy Semester 1 & 2
INSERT INTO jadwal (matakuliah_id, dosen_id, hari_id, waktu_id, ruang_id, prodi_id, semester) VALUES
(1, 10, 1, 1, 3, 1, 1), (2, 11, 2, 2, 4, 1, 1), (3, 12, 3, 3, 5, 1, 2), (4, 13, 4, 4, 6, 1, 2),
(16, 25, 1, 2, 7, 2, 1), (17, 26, 3, 1, 9, 2, 1), (18, 27, 2, 3, 8, 2, 2), (19, 28, 4, 1, 10, 2, 2);
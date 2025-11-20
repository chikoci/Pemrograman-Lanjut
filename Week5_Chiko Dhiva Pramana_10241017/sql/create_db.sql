-- ================================================
-- DATABASE: matakuliah5
-- ================================================
CREATE DATABASE IF NOT EXISTS matakuliah5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matakuliah5;

-- ================================================
-- 1️⃣ TABEL MAHASISWA
-- ================================================
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  nim VARCHAR(20) NOT NULL UNIQUE,
  major VARCHAR(100) DEFAULT 'Sistem Informasi'
);

INSERT INTO students (name, nim, major) VALUES
('Chiko Dhiva Pramana', '10241017', 'Sistem Informasi');

-- ================================================
-- 2️⃣ TABEL DOSEN
-- ================================================
CREATE TABLE lecturers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20)
);

INSERT INTO lecturers (name, email, phone) VALUES
('Dr. Budi Santoso', 'budi@itk.ac.id', '08123456789'),
('Ir. Siti Rahma, M.Kom', 'siti@itk.ac.id', '08129876543'),
('Agus Wijaya, S.Kom., M.T', 'agus@itk.ac.id', '082112345678');

-- ================================================
-- 3️⃣ TABEL RUANG
-- ================================================
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_name VARCHAR(20) NOT NULL,
  capacity INT DEFAULT 40
);

INSERT INTO rooms (room_name, capacity) VALUES
('E102', 40),
('E205', 35),
('B106', 30),
('E307', 45);

-- ================================================
-- 4️⃣ TABEL JADWAL
-- ================================================
CREATE TABLE schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  time_slot VARCHAR(50) NOT NULL
);

INSERT INTO schedules (day, time_slot) VALUES
('Senin', '07.30 - 10.00'),
('Senin', '10.20 - 12.00'),
('Rabu', '13.00 - 15.30'),
('Kamis', '10.20 - 12.00'),
('Jumat', '15.50 - 17.30');

-- ================================================
-- 5️⃣ TABEL MATA KULIAH (utama)
-- ================================================
CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject VARCHAR(100) NOT NULL,
  lecturer_id INT,
  schedule_id INT,
  room_id INT,
  student_id INT,
  FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE SET NULL,
  FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE SET NULL,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO courses (subject, lecturer_id, schedule_id, room_id, student_id) VALUES
('Pemrograman Lanjut', 1, 1, 1, 1),
('Sistem Basis Data', 2, 2, 2, 1),
('Statistika dan Probabilitas', 3, 3, 3, 1),
('Desain dan Manajemen Jaringan Komputer', 1, 4, 4, 1),
('Metodologi Penelitian', 2, 5, 1, 1);

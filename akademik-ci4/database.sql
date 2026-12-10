CREATE DATABASE IF NOT EXISTS akademik_ci4;
USE akademik_ci4;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL
);

INSERT INTO mahasiswa (nim, nama, prodi, ipk) VALUES
('2026001', 'Andi', 'Teknik Informatika', 3.75),
('4523210083', 'Naufal Maulana Saputra', 'Teknik Informatika', 3.50);

CREATE TABLE IF NOT EXISTS dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nidn VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL
);

INSERT INTO dosen (nidn, nama, prodi) VALUES
('0412018501', 'Dr. Budi Santoso, M.Kom.', 'Teknik Informatika'),
('0418058902', 'Siti Rahmawati, M.T.', 'Sistem Informasi'),
('0425099003', 'Hendra Wijaya, M.Cs.', 'Teknik Informatika');

CREATE TABLE IF NOT EXISTS mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    sks INT NOT NULL
);

INSERT INTO mata_kuliah (kode, nama, sks) VALUES
('IF301', 'Pemrograman Berbasis Web', 3),
('IF302', 'Basis Data Lanjut', 3),
('IF303', 'Rekayasa Perangkat Lunak', 3),
('IF304', 'Jaringan Komputer', 3);

CREATE TABLE IF NOT EXISTS krs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT NOT NULL,
    mata_kuliah_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL
);

INSERT INTO krs (mahasiswa_id, mata_kuliah_id, semester) VALUES
(1, 1, '2026/2027 Ganjil'),
(1, 2, '2026/2027 Ganjil'),
(1, 3, '2026/2027 Ganjil'),
(2, 1, '2026/2027 Ganjil'),
(2, 4, '2026/2027 Ganjil');

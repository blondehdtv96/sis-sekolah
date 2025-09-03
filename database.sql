-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS sis;
USE sis;

-- Tabel users untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    level ENUM('admin','guru','siswa') NOT NULL,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel guru
CREATE TABLE IF NOT EXISTS guru (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nip VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    gender ENUM('L','P') NOT NULL,
    alamat TEXT,
    telp VARCHAR(20),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nis VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    gender ENUM('L','P') NOT NULL,
    tanggal_lahir DATE,
    alamat TEXT,
    telp VARCHAR(20),
    kelas_id INT,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel kelas
CREATE TABLE IF NOT EXISTS kelas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    tingkat_id INT,
    jurusan_id INT
);

-- Tabel tingkatan
CREATE TABLE IF NOT EXISTS tingkatan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL
);

-- Tabel jurusan
CREATE TABLE IF NOT EXISTS jurusan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kode VARCHAR(20) NOT NULL
);

-- Tabel mata pelajaran
CREATE TABLE IF NOT EXISTS mapel (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

-- Tabel jadwal
CREATE TABLE IF NOT EXISTS jadwal (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    mapel_id INT,
    guru_id INT,
    kelas_id INT,
    tahun_akademik_id INT,
    FOREIGN KEY (mapel_id) REFERENCES mapel(id),
    FOREIGN KEY (guru_id) REFERENCES guru(id),
    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
);

-- Tabel nilai
CREATE TABLE IF NOT EXISTS nilai (
    id INT PRIMARY KEY AUTO_INCREMENT,
    siswa_id INT,
    mapel_id INT,
    semester ENUM('1','2') NOT NULL,
    nilai_tugas DECIMAL(5,2),
    nilai_uts DECIMAL(5,2),
    nilai_uas DECIMAL(5,2),
    tahun_akademik_id INT,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id),
    FOREIGN KEY (mapel_id) REFERENCES mapel(id)
);

-- Tabel tahun akademik
CREATE TABLE IF NOT EXISTS tahun_akademik (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tahun VARCHAR(9) NOT NULL,
    semester ENUM('1','2') NOT NULL,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif'
);

-- Tabel wali kelas
CREATE TABLE IF NOT EXISTS wali_kelas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guru_id INT,
    kelas_id INT,
    tahun_akademik_id INT,
    FOREIGN KEY (guru_id) REFERENCES guru(id),
    FOREIGN KEY (kelas_id) REFERENCES kelas(id)
);

-- Insert data default untuk user admin
INSERT INTO users (username, password, level, status) VALUES
('admin', MD5('admin123'), 'admin', 'aktif');

-- Insert data contoh untuk tingkatan
INSERT INTO tingkatan (nama) VALUES 
('X'), ('XI'), ('XII');

-- Insert data contoh untuk jurusan
INSERT INTO jurusan (nama, kode) VALUES
('Teknik Komputer dan Jaringan', 'TKJ'),
('Multimedia', 'MM'),
('Rekayasa Perangkat Lunak', 'RPL');

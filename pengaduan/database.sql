CREATE DATABASE IF NOT EXISTS pengaduan_sekolah CHARACTER SET utf8mb4;
USE pengaduan_sekolah;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,username VARCHAR(50) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','petugas','pelapor') NOT NULL,jenis_pelapor ENUM('Siswa','Wali Murid','Guru') NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,nama_kategori VARCHAR(100) NOT NULL);
CREATE TABLE complaints(id INT AUTO_INCREMENT PRIMARY KEY,nomor_pengaduan VARCHAR(30) NOT NULL UNIQUE,user_id INT NOT NULL,category_id INT NOT NULL,judul VARCHAR(150) NOT NULL,isi TEXT NOT NULL,lokasi VARCHAR(150) NOT NULL,foto VARCHAR(100) NULL,tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(category_id) REFERENCES categories(id));
CREATE TABLE responses(id INT AUTO_INCREMENT PRIMARY KEY,complaint_id INT NOT NULL,user_id INT NOT NULL,status ENUM('Baru','Diproses','Selesai') NOT NULL,tanggapan TEXT,created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE activity_logs(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,aktivitas VARCHAR(200) NOT NULL,created_at DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE settings(skey VARCHAR(50) PRIMARY KEY,sval TEXT);
INSERT INTO users(nama,username,password,role,jenis_pelapor) VALUES
('Administrator','admin','$2b$12$nO6incoXzl39WoOaeYRyleEpX8JbbxczxAUWBd6GpHQ8GuIOjTglS','admin',NULL),
('Petugas Sarpras','petugas','$2b$12$1U5Ik7yR1Um5wvaPr23yAu69USOZBKpjfbdG1nzx7TXmZeu9ajIti','petugas',NULL),
('Siswa Contoh','pelapor','$2b$12$y6LOmV/ev41JbUfx/9yRF.VOuJMReFsdHYg5p7t69D4xZMs8gDoC.','pelapor','Siswa');
INSERT INTO categories(nama_kategori) VALUES('Kerusakan Fasilitas'),('Kebersihan Lingkungan'),('Pelayanan Sekolah'),('Kritik dan Saran'),('Kegiatan Belajar Mengajar'),('Keamanan dan Ketertiban'),('Lainnya');
INSERT INTO settings VALUES('nama_sekolah','SMK PGRI 2 Ponorogo'),('tagline','Suarakan aspirasi, kami tindak lanjuti.'),('kontak','Ruang TU, SMK PGRI 2 Ponorogo');

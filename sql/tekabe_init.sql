-- sql/tekabe_init.sql
CREATE DATABASE IF NOT EXISTS tekabe_generation CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tekabe_generation;

-- tabel admin
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(150) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tabel mahasiswa
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  nim VARCHAR(50),
  angkatan YEAR NOT NULL,
  jurusan VARCHAR(150),
  email VARCHAR(150),
  telepon VARCHAR(50),
  foto VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);

-- tabel dokumentasi
CREATE TABLE IF NOT EXISTS dokumentasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  deskripsi TEXT,
  gambar VARCHAR(255) NOT NULL,
  tanggal DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- contoh admin (username: admin, password: admin123) -> ganti setelah import
-- Hash untuk 'admin123'
INSERT INTO admins (username, password_hash, name)
VALUES ('admin', '$2y$10$E8qRkqg8b2x7c0sR7v8wUu9K4w6TxzK1YQ2kz0Yh8nqvKp1o3aC9.', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;

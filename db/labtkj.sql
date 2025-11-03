CREATE DATABASE IF NOT EXISTS labtkj;
USE labtkj;

CREATE TABLE alat_lab (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kode VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    kondisi ENUM('Baik', 'Perlu Perbaikan', 'Rusak') DEFAULT 'Baik',
    icon VARCHAR(10)
);
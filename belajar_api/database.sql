CREATE DATABASE IF NOT EXISTS pos_barang; 
USE pos_barang; 
CREATE TABLE IF NOT EXISTS barang ( 
 id INT(11) AUTO_INCREMENT PRIMARY KEY, 
 kode_barang VARCHAR(50) NOT NULL UNIQUE, 
 nama_barang VARCHAR(255) NOT NULL, 
 jenis VARCHAR(100), 
 stok INT(11) NOT NULL DEFAULT 0, 
 tanggal_expired DATE 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 
-- Opsional: Masukkan data contoh 
INSERT INTO barang (kode_barang, nama_barang, jenis, stok, tanggal_expired) VALUES ('BRG001', 'Indomie Mie Goreng', 'Makanan', 100, '2024-12-31'), 
('BRG002', 'Aqua Mineral Botol 600ml', 'Minuman', 150, '2025-01-15'), 
('BRG003', 'Susu UHT Full Cream 1L', 'Minuman', 50, '2024-10-20');




CREATE DATABASE IF NOT EXISTS sistem_absensi_sekolah;
USE sistem_absensi_sekolah;

-- Table: ruangan
CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_ruangan` varchar(100) NOT NULL,
  `kode_ruangan` varchar(50) NOT NULL,
  PRIMARY KEY (`id_ruangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: pelajaran
CREATE TABLE `pelajaran` (
  `id_pelajaran` int(11) NOT NULL AUTO_INCREMENT,
  `mata_pelajaran` varchar(100) NOT NULL,
  PRIMARY KEY (`id_pelajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: guru
CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL AUTO_INCREMENT,
  `nip` varchar(50) NOT NULL,
  `nuptk` varchar(50) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `jenis_kelamin` varchar(1) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  PRIMARY KEY (`id_guru`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: kelas
CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: siswa
CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(50) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `jenis_kelamin` varchar(1) NOT NULL,
  `kelas` int(11) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_siswa`),
  KEY `fk_siswa_kelas` (`kelas`),
  CONSTRAINT `siswa_fk_kelas` FOREIGN KEY (`kelas`) REFERENCES `kelas` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: user
CREATE TABLE `user` (
    `id_user` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100),
    `akses` ENUM('admin','guru','siswa') NOT NULL DEFAULT 'siswa',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- untuk fitur lupa password
    `reset_token` VARCHAR(255) NULL,
    `reset_expires` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: profil
CREATE TABLE `profil` (
    `id_profil` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(100) NOT NULL,
    `nama_lengkap` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `nomor_telepon` VARCHAR(20) DEFAULT NULL,
    `jenis_kelamin` ENUM('L', 'P', '-') DEFAULT '-',
    `tanggal_lahir` DATE DEFAULT NULL,
    `alamat` TEXT DEFAULT NULL,
    `role` ENUM('Admin', 'Guru', 'Siswa') NOT NULL DEFAULT 'Siswa',
    `bergabung_sejak` DATE NOT NULL,
    PRIMARY KEY (`id_profil`),
    UNIQUE KEY (`username`),
    UNIQUE KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: akun_siswa
CREATE TABLE `akun_siswa` (
  `id_akun_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  PRIMARY KEY (`id_akun_siswa`),
  UNIQUE KEY `username_akun_siswa` (`username`),
  KEY `fk_akun_siswa_siswa` (`id_siswa`),
  CONSTRAINT `akun_siswa_fk_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: akun_guru
CREATE TABLE `akun_guru` (
  `id_akun_guru` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_guru` int(11) NOT NULL,
  PRIMARY KEY (`id_akun_guru`),
  UNIQUE KEY `username_akun_guru` (`username`),
  KEY `fk_akun_guru_guru` (`id_guru`),
  CONSTRAINT `akun_guru_fk_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: jadwal
CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelajaran` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `hari` varchar(20) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `fk_jadwal_pelajaran` (`id_pelajaran`),
  KEY `fk_jadwal_kelas` (`id_kelas`),
  KEY `fk_jadwal_guru` (`id_guru`),
  KEY `fk_jadwal_ruangan` (`id_ruangan`),
  CONSTRAINT `jadwal_fk_pelajaran` FOREIGN KEY (`id_pelajaran`) REFERENCES `pelajaran` (`id_pelajaran`),
  CONSTRAINT `jadwal_fk_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  CONSTRAINT `jadwal_fk_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  CONSTRAINT `jadwal_fk_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: jadwal_token
CREATE TABLE `jadwal_token` (
  `id_token` int(11) NOT NULL AUTO_INCREMENT,
  `id_jadwal` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `token` varchar(100) NOT NULL UNIQUE COMMENT 'Kode token unik (generated)',
  `status` enum('active', 'used', 'expired') DEFAULT 'active',
  `generated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expired_at` timestamp NULL COMMENT 'Waktu token kadaluarsa',
  `used_at` timestamp NULL COMMENT 'Waktu token digunakan',
  PRIMARY KEY (`id_token`),
  KEY `fk_token_jadwal` (`id_jadwal`),
  KEY `fk_token_ruangan` (`id_ruangan`),
  KEY `idx_token` (`token`),
  KEY `idx_tanggal_status` (`tanggal`, `status`),
  KEY `idx_active_token` (`status`, `expired_at`),
  CONSTRAINT `jadwal_token_fk_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_token_fk_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: data_absensi
CREATE TABLE `absensi` (
  `id_absen` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_absen` time NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`id_absen`),
  KEY `fk_absensi_siswa` (`id_siswa`),
  KEY `fk_absensi_jadwal` (`id_jadwal`),
  KEY `fk_absensi_ruangan` (`id_ruangan`),
  CONSTRAINT `absensi_fk_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`),
  CONSTRAINT `absensi_fk_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`),
  CONSTRAINT `absensi_fk_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: absensi_guru
CREATE TABLE IF NOT EXISTS `absensi_guru` (
  `id_absen_guru` int(11) NOT NULL AUTO_INCREMENT,
  `id_guru` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_absen` time NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'hadir' COMMENT 'hadir, alpha, sakit, ijin',
  `token_used` varchar(100) NULL COMMENT 'Token yang digunakan untuk absensi',
  `keterangan` text NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_absen_guru`),
  KEY `fk_absensi_guru_guru` (`id_guru`),
  KEY `fk_absensi_guru_jadwal` (`id_jadwal`),
  KEY `fk_absensi_guru_ruangan` (`id_ruangan`),
  KEY `idx_tanggal_guru` (`tanggal`, `id_guru`),
  KEY `idx_jadwal_tanggal_guru` (`id_jadwal`, `tanggal`),
  UNIQUE KEY `uk_absensi_guru_unique` (`id_guru`, `id_jadwal`, `tanggal`),
  CONSTRAINT `absensi_guru_fk_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  CONSTRAINT `absensi_guru_fk_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE,
  CONSTRAINT `absensi_guru_fk_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: absensi_siswa
CREATE TABLE IF NOT EXISTS `absensi_siswa` (
  `id_absen` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,  
  `id_jadwal` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_absen` time NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'hadir' COMMENT 'hadir, alpha, sakit, ijin',
  `token_used` varchar(100) NULL COMMENT 'Token yang digunakan untuk absensi',
  `keterangan` text NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_absen`),
  KEY `fk_absensi_siswa` (`id_siswa`),
  KEY `fk_absensi_jadwal` (`id_jadwal`),
  KEY `fk_absensi_ruangan` (`id_ruangan`),
  KEY `idx_tanggal_siswa` (`tanggal`, `id_siswa`),
  KEY `idx_jadwal_tanggal` (`id_jadwal`, `tanggal`),
  UNIQUE KEY `uk_absensi_unique` (`id_siswa`, `id_jadwal`, `tanggal`),
  CONSTRAINT `absensi_siswa_fk_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE,
  CONSTRAINT `absensi_siswa_fk_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE,
  CONSTRAINT `absensi_siswa_fk_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: laporan
CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL AUTO_INCREMENT,
  `id_kelas` int(11) NOT NULL,
  `id_absensi` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  PRIMARY KEY (`id_laporan`),
  KEY `fk_laporan_kelas` (`id_kelas`),
  CONSTRAINT `laporan_fk_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: wali_kelas
CREATE TABLE `wali_kelas` (
  `id_wali` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  PRIMARY KEY (`id_wali`),
  KEY `fk_wali_guru` (`id_guru`),
  KEY `fk_wali_kelas` (`id_kelas`),
  CONSTRAINT `wali_fk_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  CONSTRAINT `wali_fk_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




INSERT INTO `ruangan` (`nama_ruangan`, `kode_ruangan`) VALUES 
('Ruang 101','R101'),
('Ruang 102','R102'),
('Ruang 103','R103'),
('Ruang 104','R104'),
('Lab Komputer','LABKOM');

INSERT INTO `kelas` (`nama_kelas`) VALUES 
('X IPA 1'),
('XI IPA 2'),
('XII IPA 3'),
('X IPS 1'),
('XI IPS 2'),
('XII IPS 3');

INSERT INTO `pelajaran` (`mata_pelajaran`) VALUES 
('Matematika'),
('Bahasa Indonesia'),
('Algoritma'),
('Kalkulus'),
('Jaringan Komputer');

INSERT INTO `guru` (`nip`,`nuptk`,`nama`,`jenis_kelamin`,`tgl_lahir`, `telepon`, `alamat`) VALUES
('1987654321','1234567890','Budi Santoso','L', '1975-05-20', '081234567890', 'Jl. Merdeka No.1'),
('1987654322','1234567891','Siti Aminah','P', '1980-08-15', '081234567891', 'Jl. Merdeka No.2'),
('1987654323','1234567892','Muhammad','L', '1998-08-15', '081234567892', 'Jl. Merdeka No.3');

INSERT INTO `wali_kelas` (`username`,`password`,`id_guru`,`id_kelas`) VALUES
('wali1', 'password1', 1, 1),
('wali2', 'password2', 2, 2),
('wali3', 'password3', 1, 3);

INSERT INTO `siswa` (`nis`,`nama`,`jenis_kelamin`,`kelas`, `tgl_lahir`, `telepon`, `alamat` ) VALUES
('123456','Andi Wijaya','L',1, '2005-01-15', '081234567890','Jl. Merdeka No.1'),
('123457','Rina Sari','P',1, '2005-02-20', '081234567891','Jl. Merdeka No.2'),
('123458','Dewi Lestari','P',2, '2004-03-25', '081234567892','Jl. Merdeka No.3'),
('123459','Joko Susilo','L',3, '2003-04-30', '081234567893','Jl. Merdeka No.4'),
('123460','Sandy','L',3, '1997-04-30', '081234567894','Jl. Merdeka No.5');


INSERT INTO `user` (`username`,`password`,`nama_lengkap`,`email`,`akses`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@example.com', 'admin'),
('siswa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Andi Wijaya', 'andi@example.com', 'siswa'),
('guru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'budi@example.com', 'guru');




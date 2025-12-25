-- Database Structure untuk Tabel Akademik
-- SIAKAD SMP Negeri 1 Wangi-Wangi Selatan
-- 
-- PERHATIAN: Pastikan tabel users dan roles sudah ada sebelum menjalankan script ini
-- Jika belum, jalankan database_structure.sql terlebih dahulu

-- ============================================
-- TABEL AKADEMIK
-- ============================================

-- Tabel Kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat` enum('7','8','9') NOT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `wali_kelas_id` int(11) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT 40,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kelas_unique` (`nama_kelas`, `tahun_ajaran`),
  KEY `wali_kelas_id` (`wali_kelas_id`),
  KEY `idx_tingkat` (`tingkat`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`wali_kelas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS `siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) NOT NULL UNIQUE,
  `nisn` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `nomor_hp_ortu` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Budha','Konghucu') DEFAULT 'Islam',
  `kelas_id` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','lulus','pindah','keluar','nonaktif') DEFAULT 'aktif',
  `tahun_masuk` year(4) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis_unique` (`nis`),
  KEY `nisn` (`nisn`),
  KEY `kelas_id` (`kelas_id`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Mata Pelajaran
CREATE TABLE IF NOT EXISTS `mata_pelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(20) NOT NULL UNIQUE,
  `nama_mapel` varchar(100) NOT NULL,
  `kelompok` enum('A','B','C') DEFAULT 'A',
  `keterangan` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_mapel_unique` (`kode_mapel`),
  KEY `idx_kelompok` (`kelompok`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Guru Mata Pelajaran (Many to Many)
CREATE TABLE IF NOT EXISTS `guru_mata_pelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_id` int(11) NOT NULL,
  `mata_pelajaran_id` int(11) NOT NULL,
  `kelas_id` int(11) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_id` (`guru_id`),
  KEY `mata_pelajaran_id` (`mata_pelajaran_id`),
  KEY `kelas_id` (`kelas_id`),
  UNIQUE KEY `guru_mapel_kelas_unique` (`guru_id`, `mata_pelajaran_id`, `kelas_id`, `tahun_ajaran`),
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Absensi
CREATE TABLE IF NOT EXISTS `absensi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','sakit','izin','alpa') NOT NULL DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswa_tanggal_unique` (`siswa_id`, `tanggal`),
  KEY `siswa_id` (`siswa_id`),
  KEY `kelas_id` (`kelas_id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_tanggal` (`tanggal`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Nilai
CREATE TABLE IF NOT EXISTS `nilai` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `mata_pelajaran_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `semester` enum('1','2') NOT NULL,
  `tahun_ajaran` varchar(20) NOT NULL,
  `nilai_tugas` decimal(5,2) DEFAULT NULL,
  `nilai_uts` decimal(5,2) DEFAULT NULL,
  `nilai_uas` decimal(5,2) DEFAULT NULL,
  `nilai_akhir` decimal(5,2) DEFAULT NULL,
  `grade` varchar(5) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswa_mapel_semester_unique` (`siswa_id`, `mata_pelajaran_id`, `semester`, `tahun_ajaran`),
  KEY `siswa_id` (`siswa_id`),
  KEY `mata_pelajaran_id` (`mata_pelajaran_id`),
  KEY `kelas_id` (`kelas_id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_semester` (`semester`),
  KEY `idx_tahun_ajaran` (`tahun_ajaran`),
  FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Jadwal Pelajaran (Optional - untuk fitur jadwal)
CREATE TABLE IF NOT EXISTS `jadwal_pelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kelas_id` int(11) NOT NULL,
  `mata_pelajaran_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `semester` enum('1','2') DEFAULT '1',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `kelas_id` (`kelas_id`),
  KEY `mata_pelajaran_id` (`mata_pelajaran_id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_hari` (`hari`),
  KEY `idx_tahun_ajaran` (`tahun_ajaran`),
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Notifikasi WhatsApp (untuk tracking notifikasi absensi)
CREATE TABLE IF NOT EXISTS `notifikasi_whatsapp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `absensi_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `nomor_tujuan` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('pending','sent','failed') DEFAULT 'pending',
  `provider` varchar(50) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `absensi_id` (`absensi_id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INSERT DATA CONTOH
-- ============================================

-- Insert Mata Pelajaran
INSERT INTO `mata_pelajaran` (`kode_mapel`, `nama_mapel`, `kelompok`, `keterangan`) VALUES
('PAI', 'Pendidikan Agama Islam', 'A', 'Pendidikan Agama Islam'),
('PPKN', 'Pendidikan Pancasila dan Kewarganegaraan', 'A', 'PPKN'),
('BIND', 'Bahasa Indonesia', 'A', 'Bahasa Indonesia'),
('MAT', 'Matematika', 'A', 'Matematika'),
('IPA', 'Ilmu Pengetahuan Alam', 'A', 'IPA'),
('IPS', 'Ilmu Pengetahuan Sosial', 'A', 'IPS'),
('BING', 'Bahasa Inggris', 'A', 'Bahasa Inggris'),
('SENI', 'Seni Budaya', 'B', 'Seni Budaya'),
('PJOK', 'Pendidikan Jasmani, Olahraga dan Kesehatan', 'B', 'PJOK'),
('PRAK', 'Prakarya', 'B', 'Prakarya'),
('BK', 'Bimbingan Konseling', 'C', 'BK');

-- Insert Kelas (contoh - uncomment jika ingin insert data contoh)
-- INSERT INTO `kelas` (`nama_kelas`, `tingkat`, `kapasitas`, `tahun_ajaran`, `status`) VALUES
-- ('7A', '7', 40, '2024/2025', 'aktif'),
-- ('7B', '7', 40, '2024/2025', 'aktif'),
-- ('8A', '8', 40, '2024/2025', 'aktif'),
-- ('8B', '8', 40, '2024/2025', 'aktif'),
-- ('9A', '9', 40, '2024/2025', 'aktif'),
-- ('9B', '9', 40, '2024/2025', 'aktif');

-- Insert Siswa (contoh - uncomment jika ingin insert data contoh)
-- INSERT INTO `siswa` (`nis`, `nisn`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `nomor_hp_ortu`, `kelas_id`, `status`, `tahun_masuk`) VALUES
-- ('2024001', '0012345678', 'Ahmad Fauzi', 'L', 'Wangi-Wangi', '2010-01-15', 'Jl. Pendidikan No. 1', '081234567890', 1, 'aktif', 2024),
-- ('2024002', '0012345679', 'Siti Aisyah', 'P', 'Wangi-Wangi', '2010-03-20', 'Jl. Pendidikan No. 2', '081234567891', 1, 'aktif', 2024);


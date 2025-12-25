-- Tabel Jadwal Piket Guru
-- Untuk mengelola jadwal piket guru berdasarkan hari dalam seminggu

CREATE TABLE IF NOT EXISTS `jadwal_piket_guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `semester` enum('1','2') DEFAULT '1',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_hari` (`hari`),
  KEY `idx_tahun_ajaran` (`tahun_ajaran`),
  KEY `idx_status` (`status`),
  UNIQUE KEY `guru_hari_tahun_semester_unique` (`guru_id`, `hari`, `tahun_ajaran`, `semester`),
  FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


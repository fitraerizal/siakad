-- Tabel Presensi Guru/Staf
CREATE TABLE IF NOT EXISTS `presensi_guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_masuk` time DEFAULT NULL,
  `waktu_pulang` time DEFAULT NULL,
  `status_masuk` enum('hadir','terlambat','tidak_hadir') DEFAULT NULL,
  `status_pulang` enum('hadir','tidak_hadir') DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `latitude_masuk` varchar(50) DEFAULT NULL,
  `longitude_masuk` varchar(50) DEFAULT NULL,
  `latitude_pulang` varchar(50) DEFAULT NULL,
  `longitude_pulang` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_tanggal_unique` (`user_id`, `tanggal`),
  KEY `user_id` (`user_id`),
  KEY `idx_tanggal` (`tanggal`),
  KEY `idx_status_masuk` (`status_masuk`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


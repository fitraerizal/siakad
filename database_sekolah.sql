-- Tabel Sekolah
-- Untuk menyimpan data profil sekolah dan konfigurasi lokasi presensi
CREATE TABLE IF NOT EXISTS `sekolah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(255) NOT NULL,
  `logo_sekolah` varchar(255) DEFAULT NULL,
  `nama_kepala_sekolah` varchar(100) DEFAULT NULL,
  `nip_kepala_sekolah` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `latitude` decimal(10, 8) DEFAULT NULL COMMENT 'Koordinat latitude untuk lokasi sekolah',
  `longitude` decimal(11, 8) DEFAULT NULL COMMENT 'Koordinat longitude untuk lokasi sekolah',
  `radius_presensi` int(11) DEFAULT 200 COMMENT 'Radius presensi dalam meter (default: 200 meter)',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data default (hanya jika tabel kosong)
INSERT INTO `sekolah` (`id`, `nama_sekolah`, `latitude`, `longitude`, `radius_presensi`) 
SELECT 1, 'SMP Negeri 1 Wangi-Wangi Selatan', NULL, NULL, 200
WHERE NOT EXISTS (SELECT 1 FROM `sekolah` WHERE `id` = 1);


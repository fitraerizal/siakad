-- Tabel untuk menyimpan detail pembelajaran guru mata pelajaran
-- Elemen, CP (Capaian Pembelajaran), TP (Tujuan Pembelajaran), ATP (Alur Tujuan Pembelajaran)

CREATE TABLE IF NOT EXISTS `guru_mata_pelajaran_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_mata_pelajaran_id` int(11) NOT NULL,
  `elemen` text DEFAULT NULL COMMENT 'Elemen capaian pembelajaran',
  `capaian_pembelajaran` text DEFAULT NULL COMMENT 'CP - Capaian Pembelajaran',
  `tujuan_pembelajaran` text DEFAULT NULL COMMENT 'TP - Tujuan Pembelajaran',
  `alur_tujuan_pembelajaran` text DEFAULT NULL COMMENT 'ATP - Alur Tujuan Pembelajaran',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_mata_pelajaran_id` (`guru_mata_pelajaran_id`),
  FOREIGN KEY (`guru_mata_pelajaran_id`) REFERENCES `guru_mata_pelajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


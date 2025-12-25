-- Struktur Database untuk Kurikulum Merdeka
-- Elemen, CP, TP, ATP, dan Modul Ajar

-- Tabel Elemen (komponen utama dalam mata pelajaran)
CREATE TABLE IF NOT EXISTS `elemen` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_mata_pelajaran_id` int(11) NOT NULL,
  `nama_elemen` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_mata_pelajaran_id` (`guru_mata_pelajaran_id`),
  FOREIGN KEY (`guru_mata_pelajaran_id`) REFERENCES `guru_mata_pelajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Capaian Pembelajaran (CP) - per fase (A-F)
CREATE TABLE IF NOT EXISTS `capaian_pembelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_mata_pelajaran_id` int(11) NOT NULL,
  `elemen_id` int(11) DEFAULT NULL COMMENT 'Elemen yang terkait (optional)',
  `fase` enum('A','B','C','D','E','F') NOT NULL,
  `deskripsi_cp` text NOT NULL COMMENT 'Deskripsi Capaian Pembelajaran',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_mata_pelajaran_id` (`guru_mata_pelajaran_id`),
  KEY `elemen_id` (`elemen_id`),
  FOREIGN KEY (`guru_mata_pelajaran_id`) REFERENCES `guru_mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`elemen_id`) REFERENCES `elemen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Tujuan Pembelajaran (TP) - kompetensi spesifik per pertemuan
CREATE TABLE IF NOT EXISTS `tujuan_pembelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `capaian_pembelajaran_id` int(11) NOT NULL,
  `deskripsi_tp` text NOT NULL COMMENT 'Deskripsi Tujuan Pembelajaran',
  `urutan` int(11) DEFAULT 1 COMMENT 'Urutan dalam ATP',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `capaian_pembelajaran_id` (`capaian_pembelajaran_id`),
  FOREIGN KEY (`capaian_pembelajaran_id`) REFERENCES `capaian_pembelajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Alur Tujuan Pembelajaran (ATP) - urutan logis TP untuk mencapai CP
CREATE TABLE IF NOT EXISTS `alur_tujuan_pembelajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_mata_pelajaran_id` int(11) NOT NULL,
  `capaian_pembelajaran_id` int(11) NOT NULL,
  `nama_atp` varchar(255) DEFAULT NULL COMMENT 'Nama/deskripsi ATP',
  `urutan_tp` text DEFAULT NULL COMMENT 'JSON array of TP IDs dalam urutan',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_mata_pelajaran_id` (`guru_mata_pelajaran_id`),
  KEY `capaian_pembelajaran_id` (`capaian_pembelajaran_id`),
  FOREIGN KEY (`guru_mata_pelajaran_id`) REFERENCES `guru_mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`capaian_pembelajaran_id`) REFERENCES `capaian_pembelajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Modul Ajar - rencana pembelajaran lengkap
CREATE TABLE IF NOT EXISTS `modul_ajar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guru_mata_pelajaran_id` int(11) NOT NULL,
  `atp_id` int(11) DEFAULT NULL COMMENT 'ATP yang digunakan',
  `judul_modul` varchar(255) NOT NULL,
  `identitas_modul` text DEFAULT NULL COMMENT 'Informasi identitas modul',
  `elemen_dan_cp` text DEFAULT NULL COMMENT 'Elemen dan CP yang digunakan',
  `tujuan_pembelajaran` text DEFAULT NULL COMMENT 'TP yang akan dicapai',
  `langkah_pembelajaran` text DEFAULT NULL COMMENT 'Langkah-langkah pembelajaran',
  `asesmen_diagnostik` text DEFAULT NULL,
  `asesmen_formatif` text DEFAULT NULL,
  `asesmen_sumatif` text DEFAULT NULL,
  `media_dan_sumber_belajar` text DEFAULT NULL,
  `diferensiasi` text DEFAULT NULL COMMENT 'Strategi diferensiasi',
  `refleksi` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `guru_mata_pelajaran_id` (`guru_mata_pelajaran_id`),
  KEY `atp_id` (`atp_id`),
  FOREIGN KEY (`guru_mata_pelajaran_id`) REFERENCES `guru_mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`atp_id`) REFERENCES `alur_tujuan_pembelajaran` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


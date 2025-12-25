-- Struktur Database Kurikulum Merdeka - Final Design
-- Sesuai dengan rancangan final: Elemen → CP → TP → ATP (dengan kelas/semester/pertemuan) → Modul Ajar

-- ========== MASTER TABLES ==========

-- Tabel Fase (Phase)
CREATE TABLE IF NOT EXISTS `phases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL COMMENT 'Fase A, B, C, D, E, F',
  `grade_range` varchar(20) DEFAULT NULL COMMENT 'Contoh: 7-9 untuk Fase D',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  FOREIGN KEY (`subject_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Tahun Ajaran & Semester (School Terms)
CREATE TABLE IF NOT EXISTS `school_terms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_year` varchar(20) NOT NULL COMMENT 'Contoh: 2025/2026',
  `semester` tinyint(1) NOT NULL COMMENT '1 atau 2',
  `is_active` tinyint(1) DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `school_year_semester_unique` (`school_year`, `semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========== PENUGASAN GURU (WAJIB) ==========

-- Tabel Penugasan Guru (Teaching Assignments)
CREATE TABLE IF NOT EXISTS `teaching_assignments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `teacher_id` int(11) NOT NULL COMMENT 'user_id dengan jenis_user = guru',
  `subject_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL COMMENT 'kelas/rombel',
  `term_id` int(11) NOT NULL COMMENT 'school_terms.id',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `subject_id` (`subject_id`),
  KEY `class_id` (`class_id`),
  KEY `term_id` (`term_id`),
  FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`subject_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`term_id`) REFERENCES `school_terms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========== PERANGKAT PEMBELAJARAN ==========

-- Tabel Elemen
CREATE TABLE IF NOT EXISTS `elements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `phase_id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  KEY `phase_id` (`phase_id`),
  FOREIGN KEY (`subject_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`phase_id`) REFERENCES `phases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Capaian Pembelajaran (CP)
CREATE TABLE IF NOT EXISTS `cps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `element_id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `element_id` (`element_id`),
  FOREIGN KEY (`element_id`) REFERENCES `elements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Tujuan Pembelajaran (TP)
CREATE TABLE IF NOT EXISTS `tps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cp_id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `description` text NOT NULL,
  `success_criteria` text DEFAULT NULL,
  `jp_estimate_default` int(11) DEFAULT NULL COMMENT 'Estimasi JP default',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cp_id` (`cp_id`),
  FOREIGN KEY (`cp_id`) REFERENCES `cps` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========== ATP (Alur Tujuan Pembelajaran) ==========

-- Header ATP
CREATE TABLE IF NOT EXISTS `atps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `phase_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL COMMENT 'teacher_id',
  `name` varchar(255) NOT NULL COMMENT 'Contoh: ATP Informatika Fase D Semester 1',
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  KEY `phase_id` (`phase_id`),
  KEY `term_id` (`term_id`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`subject_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`phase_id`) REFERENCES `phases` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`term_id`) REFERENCES `school_terms` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Item ATP (Implementasi per TP dengan kelas/semester/pertemuan)
CREATE TABLE IF NOT EXISTS `atp_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `atp_id` int(11) NOT NULL,
  `tp_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL COMMENT 'kelas/rombel',
  `order_no` int(11) NOT NULL COMMENT 'Urutan dalam ATP',
  `meeting_count` int(11) NOT NULL DEFAULT 1 COMMENT 'Jumlah pertemuan',
  `jp_total` int(11) DEFAULT NULL COMMENT 'Total JP',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `atp_tp_class_unique` (`atp_id`, `tp_id`, `class_id`),
  KEY `atp_id` (`atp_id`),
  KEY `tp_id` (`tp_id`),
  KEY `class_id` (`class_id`),
  FOREIGN KEY (`atp_id`) REFERENCES `atps` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tp_id`) REFERENCES `tps` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========== MODUL AJAR ==========

-- Header Modul Ajar
CREATE TABLE IF NOT EXISTS `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `atp_item_id` int(11) NOT NULL COMMENT 'Wajib terkait ATP Item',
  `title` varchar(255) NOT NULL,
  `jp_total` int(11) DEFAULT NULL COMMENT 'Default dari atp_items.jp_total',
  `meeting_count` int(11) NOT NULL DEFAULT 1 COMMENT 'Default dari atp_items.meeting_count',
  `status` enum('draft','published') DEFAULT 'draft',
  `created_by` int(11) NOT NULL COMMENT 'teacher_id',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `atp_item_id` (`atp_item_id`),
  KEY `created_by` (`created_by`),
  FOREIGN KEY (`atp_item_id`) REFERENCES `atp_items` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Detail Modul per Pertemuan
CREATE TABLE IF NOT EXISTS `module_meetings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module_id` int(11) NOT NULL,
  `meeting_no` int(11) NOT NULL COMMENT '1, 2, 3, ...',
  `topic_focus` varchar(255) DEFAULT NULL,
  `activities` text DEFAULT NULL COMMENT 'Pendahuluan/Inti/Penutup',
  `assessment_plan` text DEFAULT NULL,
  `resources_media` text DEFAULT NULL,
  `differentiation` text DEFAULT NULL,
  `reflection` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `module_meeting_unique` (`module_id`, `meeting_no`),
  KEY `module_id` (`module_id`),
  FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


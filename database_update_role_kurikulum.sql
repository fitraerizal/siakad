-- Update role name untuk konsistensi
-- Ubah dari wakil_kepala_sekolah_kurikulum ke wakil_kepala_sekolah_bidang_kurikulum

UPDATE `roles` 
SET `nama_role` = 'wakil_kepala_sekolah_bidang_kurikulum',
    `deskripsi` = 'Wakil Kepala Sekolah Bidang Kurikulum'
WHERE `nama_role` = 'wakil_kepala_sekolah_kurikulum';

-- Jika role belum ada, insert
INSERT INTO `roles` (`nama_role`, `deskripsi`) 
SELECT 'wakil_kepala_sekolah_bidang_kurikulum', 'Wakil Kepala Sekolah Bidang Kurikulum'
WHERE NOT EXISTS (
    SELECT 1 FROM `roles` WHERE `nama_role` = 'wakil_kepala_sekolah_bidang_kurikulum'
);


-- Add id_tahun_akademik column to tbl_kurikulum
ALTER TABLE `tbl_kurikulum` ADD `id_tahun_akademik` INT(11) NOT NULL AFTER `nama_kurikulum`;

-- Update existing records to use the active academic year (assuming id_tahun_akademik = 6 as per the error)
UPDATE `tbl_kurikulum` SET `id_tahun_akademik` = 6 WHERE `id_tahun_akademik` = 0 OR `id_tahun_akademik` IS NULL;

-- Add foreign key constraint if needed (optional)
-- ALTER TABLE `tbl_kurikulum` ADD CONSTRAINT `fk_kurikulum_tahun_akademik` FOREIGN KEY (`id_tahun_akademik`) REFERENCES `tbl_tahun_akademik`(`id_tahun_akademik`) ON DELETE CASCADE;
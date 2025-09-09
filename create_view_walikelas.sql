-- Create view_walikelas to handle complex JOINs for walikelas data
CREATE OR REPLACE VIEW view_walikelas AS
SELECT
    tw.id_walikelas,
    tw.id_guru,
    tw.id_tahun_akademik,
    tw.kd_kelas,
    tg.nama_guru,
    tk.nama_kelas,
    tj.nama_jurusan,
    ttk.nama_tingkatan,
    tta.tahun_akademik,
    tta.semester
FROM tbl_walikelas AS tw
LEFT JOIN tbl_guru AS tg ON tw.id_guru = tg.id_guru
INNER JOIN tbl_kelas AS tk ON tw.kd_kelas = tk.kd_kelas
INNER JOIN tbl_jurusan AS tj ON tk.kd_jurusan = tj.kd_jurusan
INNER JOIN tbl_tingkatan_kelas AS ttk ON tk.kd_tingkatan = ttk.kd_tingkatan
INNER JOIN tbl_tahun_akademik AS tta ON tw.id_tahun_akademik = tta.id_tahun_akademik;

-- Add indexes for better performance
CREATE INDEX idx_walikelas_guru ON tbl_walikelas(id_guru);
CREATE INDEX idx_walikelas_kelas ON tbl_walikelas(kd_kelas);
CREATE INDEX idx_walikelas_tahun ON tbl_walikelas(id_tahun_akademik);

-- Add indexes for related tables
CREATE INDEX idx_jadwal_guru ON tbl_jadwal(id_guru);
CREATE INDEX idx_jadwal_mapel ON tbl_jadwal(kd_mapel);
CREATE INDEX idx_jadwal_kelas ON tbl_jadwal(kd_kelas);

-- Add foreign key constraints if they don't exist
-- Note: Uncomment and modify these if the foreign keys don't exist

-- ALTER TABLE tbl_jadwal ADD CONSTRAINT fk_jadwal_guru FOREIGN KEY (id_guru) REFERENCES tbl_guru(id_guru) ON DELETE SET NULL;
-- ALTER TABLE tbl_jadwal ADD CONSTRAINT fk_jadwal_mapel FOREIGN KEY (kd_mapel) REFERENCES tbl_mapel(kd_mapel) ON DELETE CASCADE;
-- ALTER TABLE tbl_jadwal ADD CONSTRAINT fk_jadwal_kelas FOREIGN KEY (kd_kelas) REFERENCES tbl_kelas(kd_kelas) ON DELETE CASCADE;
-- ALTER TABLE tbl_jadwal ADD CONSTRAINT fk_jadwal_tahun FOREIGN KEY (id_tahun_akademik) REFERENCES tbl_tahun_akademik(id_tahun_akademik) ON DELETE CASCADE;

-- ALTER TABLE tbl_walikelas ADD CONSTRAINT fk_walikelas_guru FOREIGN KEY (id_guru) REFERENCES tbl_guru(id_guru) ON DELETE SET NULL;
-- ALTER TABLE tbl_walikelas ADD CONSTRAINT fk_walikelas_kelas FOREIGN KEY (kd_kelas) REFERENCES tbl_kelas(kd_kelas) ON DELETE CASCADE;
-- ALTER TABLE tbl_walikelas ADD CONSTRAINT fk_walikelas_tahun FOREIGN KEY (id_tahun_akademik) REFERENCES tbl_tahun_akademik(id_tahun_akademik) ON DELETE CASCADE;
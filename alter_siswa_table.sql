-- Add username and password columns to tbl_siswa
ALTER TABLE tbl_siswa
ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER nisn,
ADD COLUMN password VARCHAR(255) NOT NULL AFTER username;

-- Update existing records with default values (nisn as username, hashed default password)
UPDATE tbl_siswa SET username = nisn, password = MD5('password123') WHERE username IS NULL;
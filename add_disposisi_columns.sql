-- ============================================
-- ADD DISPOSISI COLUMN TO TABLES
-- Menambahkan kolom disposisi ke tabel ijazah, soal, nilai
-- ============================================

USE sipas;

-- 1. Tambah kolom disposisi ke tabel IJAZAH
ALTER TABLE ijazah 
ADD COLUMN disposisi VARCHAR(100) DEFAULT NULL AFTER skhun;

-- 2. Tambah kolom disposisi ke tabel SOAL
ALTER TABLE soal 
ADD COLUMN disposisi VARCHAR(100) DEFAULT NULL AFTER berkas;

-- 3. Tambah kolom disposisi ke tabel NILAI
ALTER TABLE nilai 
ADD COLUMN disposisi VARCHAR(100) DEFAULT NULL AFTER berkas;

-- Verifikasi perubahan
SELECT 'STRUKTUR TABEL IJAZAH:' as info;
DESCRIBE ijazah;

SELECT 'STRUKTUR TABEL SOAL:' as info;
DESCRIBE soal;

SELECT 'STRUKTUR TABEL NILAI:' as info;
DESCRIBE nilai;

-- ============================================
-- SELESAI! Kolom disposisi berhasil ditambahkan
-- ============================================

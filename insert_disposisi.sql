-- ============================================
-- INSERT MASTER DISPOSISI KE DATABASE SIPAS
-- Total: 20 Disposisi Berdasarkan Kategori
-- ============================================

USE sipas;

-- Hapus data lama (jika ada)
DELETE FROM tb_disposisi;

-- KATEGORI: TINDAK LANJUT
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Ditindaklanjuti'),
('Untuk Dilaksanakan'),
('Segera Ditindaklanjuti');

-- KATEGORI: KOORDINASI
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Dikoordinasikan'),
('Untuk Diedarkan');

-- KATEGORI: INFORMASI
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Diketahui'),
('Untuk Diperhatikan');

-- KATEGORI: RAPAT & KEHADIRAN
INSERT INTO tb_disposisi (disposisi) VALUES 
('Harap Hadir'),
('Konfirmasi Kehadiran');

-- KATEGORI: EVALUASI
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Dibahas'),
('Untuk Dievaluasi');

-- KATEGORI: PELAPORAN
INSERT INTO tb_disposisi (disposisi) VALUES 
('Buat Laporan'),
('Berikan Tanggapan');

-- KATEGORI: PERSETUJUAN
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Disetujui'),
('Untuk Ditinjau');

-- KATEGORI: ARSIP
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Arsip');

-- KATEGORI: KHUSUS SEKOLAH
INSERT INTO tb_disposisi (disposisi) VALUES 
('Untuk Guru'),
('Untuk Wali Murid'),
('Untuk Komite Sekolah');

-- KATEGORI: URGENT
INSERT INTO tb_disposisi (disposisi) VALUES 
('SEGERA');

-- Lihat hasil
SELECT 'TOTAL DISPOSISI:' as info, COUNT(*) as total FROM tb_disposisi;
SELECT 'SEMUA DISPOSISI:' as info;
SELECT id, disposisi FROM tb_disposisi ORDER BY id;

-- ============================================
-- SELESAI! 20 Disposisi berhasil diinsert.
-- ============================================

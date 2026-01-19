-- ============================================
-- CLEANUP USERS SCRIPT
-- Menghapus semua users kecuali Admin "Bagoes"
-- ============================================

USE sipas;

-- 1. BACKUP DATA (opsional, uncomment jika ingin backup)
-- CREATE TABLE users_backup AS SELECT * FROM users;
-- CREATE TABLE pengguna_backup AS SELECT * FROM pengguna;

-- 2. LIHAT DATA SEBELUM DIHAPUS (untuk konfirmasi)
SELECT 'USERS YANG AKAN DIHAPUS:' as info;
SELECT id, username, full_name, level FROM users 
WHERE username != 'bagoes' 
  AND username != 'Bagoes' 
  AND full_name NOT LIKE '%Bagoes%';

SELECT 'PENGGUNA LUAR YANG AKAN DIHAPUS:' as info;
SELECT id, username, full_name, level FROM pengguna;

-- 3. HAPUS SEMUA PENGGUNA LUAR (Alumni, Wali Murid, Komite, dll)
DELETE FROM pengguna;

-- 4. HAPUS SEMUA USERS KECUALI ADMIN "BAGOES"
DELETE FROM users 
WHERE username != 'bagoes' 
  AND username != 'Bagoes' 
  AND full_name NOT LIKE '%Bagoes%';

-- 5. PASTIKAN ADMIN BAGOES ADA DAN LEVEL-NYA "ADMIN"
-- Jika belum ada, buat user baru
INSERT INTO users (username, password, full_name, level)
SELECT 'bagoes', MD5('admin123'), 'Bagoes Raharjo', 'Admin'
WHERE NOT EXISTS (
    SELECT 1 FROM users 
    WHERE username = 'bagoes' OR username = 'Bagoes'
);

-- 6. UPDATE DATA ADMIN BAGOES (pastikan level = Admin)
UPDATE users 
SET level = 'Admin',
    full_name = 'Bagoes Raharjo'
WHERE username IN ('bagoes', 'Bagoes');

-- 7. LIHAT HASIL AKHIR
SELECT 'HASIL AKHIR - USERS TERSISA:' as info;
SELECT id, username, full_name, level FROM users;

SELECT 'HASIL AKHIR - PENGGUNA LUAR:' as info;
SELECT COUNT(*) as total_pengguna_luar FROM pengguna;

-- ============================================
-- SELESAI!
-- Yang tersisa hanya: Admin Bagoes
-- ============================================

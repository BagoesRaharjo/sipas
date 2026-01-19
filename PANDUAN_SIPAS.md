# 📚 Panduan Memahami Project SIPAS

## Apa itu SIPAS?
**SIPAS = Sistem Informasi Pengarsipan Surat**

Aplikasi untuk menyimpan dan mengelola surat-surat di sekolah secara digital.

---

## 🏠 Fitur-Fitur Utama

### 1. Login (Masuk ke Sistem)
- User memasukkan username dan password
- Sistem mengecek apakah cocok dengan database
- Jika cocok, masuk ke halaman Dashboard

### 2. Dashboard (Halaman Utama)
- Menampilkan ringkasan data:
  - Jumlah surat masuk
  - Jumlah surat keluar
  - Jumlah ijazah (jika ada)

### 3. Surat Masuk
- **Tambah** surat masuk baru
- **Lihat** daftar surat masuk
- **Edit** surat yang sudah ada
- **Hapus** surat yang tidak diperlukan

### 4. Surat Keluar
- **Tulis** surat baru dan kirim ke tujuan
- **Lihat** daftar surat yang sudah dikirim
- **Edit** dan **Hapus** surat

### 5. Arsip Ijazah (Fitur Tambahan)
- Menyimpan data ijazah dan SKHUN siswa

### 6. Master Data
- Data pengguna (Admin, Guru, dll)
- Profil sekolah

---

## 👥 Jenis Pengguna (Role)

| Role | Bisa Apa? |
|------|-----------|
| **Admin** | Semua fitur, kelola user, kelola master data |
| **Guru** | Kirim surat, lihat surat, arsip |
| **Murid** | Lihat surat yang ditujukan ke mereka |
| **Wali Murid** | Lihat surat, kirim surat ke guru |
| **Alumni** | Lihat surat, kirim surat |
| **Komite** | Lihat surat, kirim surat |

---

## 🗄️ Database (Tabel-Tabel)

| Nama Tabel | Isinya |
|------------|--------|
| `users` | Data pengguna dalam (Admin, Guru, Komite) |
| `pengguna` | Data pengguna luar (Murid, Alumni, Wali Murid) |
| `surat_masuk` | Semua surat yang masuk |
| `surat_keluar` | Semua surat yang keluar/dikirim |
| `ijazah` | Data arsip ijazah |
| `nilai` | Data arsip nilai siswa |
| `soal` | Data bank soal |
| `tb_sekolah` | Profil sekolah |
| `tb_pelajaran` | Daftar mata pelajaran |
| `tb_disposisi` | Jenis-jenis disposisi surat |

---

## 🔄 Alur Kerja Sistem

```
[User buka website]
        ↓
[Halaman Login]
        ↓
[Masukkan Username + Password]
        ↓
[Sistem cek di database]
        ↓
   Cocok? ──→ Tidak ──→ [Tampilkan pesan error]
     ↓
    Ya
     ↓
[Masuk Dashboard sesuai role]
        ↓
[Pilih menu: Surat Masuk / Surat Keluar / dll]
        ↓
[Lakukan aksi: Tambah / Edit / Hapus / Lihat]
        ↓
[Data disimpan/diambil dari database]
```

---

## 📁 Struktur Folder Penting

```
sipas/
├── application/
│   ├── controllers/     ← Logika program
│   │   ├── Login.php    (proses login)
│   │   ├── Inbox.php    (surat masuk)
│   │   ├── Send.php     (surat keluar)
│   │   └── admin/       (khusus admin)
│   │
│   ├── models/          ← Ambil data dari database
│   │   ├── Mod_login.php
│   │   ├── Mod_surat.php
│   │   └── ...
│   │
│   └── views/           ← Tampilan halaman
│       ├── inbox/       (halaman surat masuk)
│       ├── send/        (halaman surat keluar)
│       └── tmp_site/    (template: header, sidebar, footer)
│
├── assets/              ← File CSS, JS, gambar
└── media/               ← File yang diupload (scan surat)
```

---

## 💡 Tips Presentasi

### Yang Harus Dijelaskan:
1. **Tujuan aplikasi** - "Untuk mengelola arsip surat sekolah"
2. **Fitur utama** - Login, CRUD Surat Masuk/Keluar
3. **Teknologi** - PHP, CodeIgniter, MySQL, Bootstrap
4. **Demo** - Tunjukkan: Login → Tulis Surat → Lihat Surat

### Pertanyaan yang Mungkin Ditanya:
| Pertanyaan | Jawaban |
|------------|---------|
| Pakai framework apa? | CodeIgniter 3 |
| Pakai database apa? | MySQL |
| Ada berapa tabel? | 10 tabel |
| MVC itu apa? | Model (data), View (tampilan), Controller (logika) |

---

## ✅ Checklist Sebelum Presentasi

- [ ] Pastikan XAMPP menyala (Apache + MySQL)
- [ ] Pastikan database sudah di-import
- [ ] Siapkan akun demo (username: admin, password: admin)
- [ ] Test semua fitur berjalan normal
- [ ] Siapkan penjelasan singkat (2-3 menit)

# SIPADU — Sistem Tracking & Manajemen Pengaduan Pelayanan DISDUKCAPIL Kota Semarang

Aplikasi berbasis **Laravel 12** untuk menampung, men-*tracking*, dan mengelola
pengaduan pelayanan administrasi kependudukan di DISDUKCAPIL Kota Semarang.

> Catatan: folder ini berisi **kode domain (scaffolding)**. Tempelkan ke atas
> project Laravel 12 yang baru dibuat (lihat langkah instalasi di bawah).

---

## ✨ Fitur Utama

**Masyarakat (Pelapor)** — tanpa wajib login
- Membuat pengaduan + upload lampiran (foto/PDF)
- Mendapatkan **kode tiket unik** (format `PGD-YYYYMMDD-0001`)
- **Melacak status** pengaduan via kode tiket (timeline riwayat)
- Memberi rating & feedback setelah pengaduan selesai

**Petugas**
- Verifikasi pengaduan (terima / tolak)
- Memproses & memperbarui status pengaduan
- Memberi tanggapan (publik / catatan internal)
- Menyelesaikan pengaduan

**Admin**
- Kelola data user (CRUD) & kategori layanan (CRUD)
- Disposisi pengaduan ke petugas

**Kepala Dinas**
- Dashboard statistik
- Laporan per kategori & per status + export CSV

---

## 🧰 Teknologi
- PHP 8.2+
- Laravel 12
- MySQL / MariaDB
- Blade + Tailwind CSS (CDN, untuk demo)
- (Opsional) Laravel Breeze untuk autentikasi

---

## 🚀 Cara Instalasi

```bash
# 1. Buat project Laravel 12 baru
composer create-project laravel/laravel:^12.0 sistem-pengaduan
cd sistem-pengaduan

# 2. Salin SELURUH isi folder scaffolding ini ke dalam project,
#    menimpa file yang sama (app/, database/, routes/web.php,
#    bootstrap/app.php, resources/views/, composer.json, .env.example)

# 3. Konfigurasi database di file .env
#    DB_DATABASE=sistem_pengaduan, DB_USERNAME, DB_PASSWORD

# 4. Generate key & migrasi + seeder
php artisan key:generate
php artisan migrate --seed

# 5. Symlink storage (agar lampiran bisa diakses publik)
php artisan storage:link

# 6. Jalankan
php artisan serve

# Login petugas/admin sudah tersedia bawaan di /login (tanpa perlu Breeze).
# Gunakan akun seeder di tabel bawah.
```

Buka http://localhost:8000

---

## 👤 Akun Default (setelah `migrate --seed`)
Password semua akun: **`password`**

| Role         | Email                       |
|--------------|-----------------------------|
| Admin        | admin@disdukcapil.test      |
| Kepala Dinas | kadis@disdukcapil.test      |
| Petugas      | petugas1@disdukcapil.test   |
| Petugas      | petugas2@disdukcapil.test   |
| Masyarakat   | warga@example.com           |

---

## 📁 Struktur Kode Utama

```
app/
├── Enums/                 UserRole, StatusPengaduan, Prioritas
├── Http/
│   ├── Controllers/       PengaduanController, TrackingController, DashboardController,
│   │   ├── Petugas/       PenangananController
│   │   └── Admin/         UserController, KategoriController, DisposisiController
│   ├── Middleware/        CheckRole (RBAC)
│   └── Requests/          StorePengaduanRequest
└── Models/                User, KategoriPengaduan, Pengaduan, RiwayatStatus,
                           Disposisi, Tanggapan, Lampiran, Feedback, Notifikasi
database/
├── migrations/            9 tabel domain (+ users override)
└── seeders/               UserSeeder, KategoriSeeder, PengaduanSeeder
routes/web.php             rute publik + grup terproteksi (role-based)
resources/views/           welcome, pengaduan, tracking (timeline), dashboard
```

---

## 🔄 Alur Status Pengaduan
```
Menunggu → Diverifikasi → Diproses → Selesai
                 │
                 └────────→ Ditolak
```
Setiap perubahan status otomatis dicatat ke tabel `riwayat_status`
(mekanisme tracking) melalui method `Pengaduan::ubahStatus()`.

---

## 🔐 Role-Based Access Control
Middleware alias `role` didaftarkan di `bootstrap/app.php`.
Contoh penggunaan pada rute:
```php
Route::middleware('role:petugas,admin')-> ...
Route::middleware('role:admin')-> ...
Route::middleware('role:kepala_dinas,admin')-> ...
```

---

## 📝 Lisensi
MIT — untuk keperluan Tugas Akhir.

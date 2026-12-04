# Sistem Monitoring CCTV PT Bukit Asam Tbk (Laravel Version)

Aplikasi Monitoring & Inventaris CCTV berbasis **Laravel (PHP)** sesuai dengan standar kebutuhan PT Bukit Asam Tbk.

---

## 🌟 Fitur Utama

1. **Dashboard Monitoring Realtime**
   - Indikator total kamera (150 Unit), kamera Online, dan kamera Offline.
   - Panel peringatan dini untuk kamera offline.
   - Chart kesehatan jaringan (Online Rate & Donut Chart).
   - Indikator performa per wilayah.

2. **Inventaris CCTV dengan 2 Kategori Tab (Rapi di Sebelah Kiri)**
   - **Semua Kamera**: 150 Unit
   - **Kamera Biasa**: 126 Unit
   - **Kamera Thermal & PTZ**: 24 Unit (Spesifik area pit tambang & pengawasan suhu)

3. **Status Operasional**
   - Strictly `Online` dan `Offline` (Tanpa status Maintenance).

4. **Pencarian, Filtering & Pagination**
   - Fitur pencarian case-insensitive berdasarkan nama kamera, IP address, atau lokasi.
   - Filter berdasarkan status operasional (Online / Offline).
   - Penomoran berurutan (1–150) yang konsisten antar halaman pagination.

5. **Penyortiran Lokasi Berurutan (Case-Insensitive)**
   - Menggunakan query ordering `LOWER(area_zone)` & `LOWER(camera_name)` agar lokasi tersusun rapi dari A-Z.

6. **Manajemen Data & Ekspor**
   - Form modal pop-up interaktif untuk Tambah/Edit Kamera.
   - Fitur Hapus data kamera.
   - Ekspor data lengkap ke format CSV (`.csv`).

7. **Modul Laporan Preventive Maintenance (PM)**
   - **5.1 Laporan Monitoring CCTV Kamera Thermal & PTZ** (24 Unit).
   - **5.2 Laporan Monitoring Kamera CCTV PTBA** (126 Unit).

---

## 🚀 Cara Menjalankan Project (Laravel)

### 1. Prasyarat
- PHP >= 8.1 / 8.2 (Laragon / XAMPP / PHP CLI)
- Composer

### 2. Langkah Jalankan Database & Seeder
Buka terminal pada direktori `cctv-ticketing-laravel`:

```bash
# 1. Jalankan Migrasi Database & Seeder (Data 150 Kamera Real PTBA)
php artisan migrate:fresh --seed

# 2. Jalankan Local Development Server
php artisan serve
```

Aplikasi dapat diakses melalui browser di: `http://localhost:8000`

---

## 📁 Struktur Direktori Penting

```
cctv-ticketing-laravel/
├── app/
│   ├── Http/Controllers/CctvController.php   # Logic Dashboard, Inventaris, CSV Export & Report
│   └── Models/CctvDevice.php                  # Model CctvDevice with scopeOrdered()
├── database/
│   ├── migrations/                            # Tabel cctv_devices (Biasa vs Thermal, Online vs Offline)
│   └── seeders/CctvDeviceSeeder.php           # Data Seeder 150 Kamera Real PTBA (24 Thermal, 126 Biasa)
├── public/
│   └── css/style.css                          # Modern Clean Styling & Left-aligned Tab Pills
├── resources/views/
│   ├── layouts/app.blade.php                  # Modern Layout Shell (Sidebar + Topbar)
│   ├── dashboard.blade.php                    # Dashboard Summary Page
│   ├── cctv/index.blade.php                   # Inventaris CCTV Page with Tab Pills & Modal
│   └── reports/index.blade.php                # Laporan PM (5.1 vs 5.2 Workspace)
└── routes/web.php                             # Web Routes
```

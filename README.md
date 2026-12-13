# 🏥 Klinik Sehat — Sistem Informasi Klinik Terintegrasi

Sistem Informasi Klinik berbasis web yang dirancang untuk mendigitalkan operasional klinik dari hulu ke hilir. Dibangun dengan **Laravel 11** dan **Tailwind CSS**, sistem ini mengusung alur kerja *End-to-End*: mulai dari pendaftaran pasien, antrian real-time, pemeriksaan dokter, manajemen farmasi, hingga kasir dan pencetakan invoice.

## ✨ Fitur Unggulan

*   **Multi-Role Authentication (RBAC):** Pembatasan akses yang ketat menggunakan *Spatie Laravel Permission*.
*   **Alur Bisnis Terintegrasi:** Satu kunjungan pasien terhubung otomatis dari pendaftaran, rekam medis, resep, hingga tagihan.
*   **Auto-Generate Invoice:** Tagihan pasien dibuat secara otomatis di latar belakang ketika dokter menyelesaikan pemeriksaan.
*   **Manajemen Stok Farmasi:** Stok obat berkurang secara otomatis dan tercatat dalam *Stock Movement* ketika apoteker memproses resep.
*   **Rekam Medis Elektronik:** Pencatatan S-O-A-P (Subjective, Objective, Assessment, Plan) yang terstruktur.
*   **Cetak Dokumen Medis:** Ekspor Rekam Medis, Surat Sakit, dan Invoice ke dalam format PDF (DomPDF).

## 🛠️ Teknologi yang Digunakan

*   **Backend:** Laravel 11 (PHP 8.2)
*   **Frontend:** Blade Templating, Tailwind CSS, Bootstrap 5 (untuk halaman publik), AOS (Animate On Scroll)
*   **Database:** MySQL
*   **Library Pendukung:** 
    *   `spatie/laravel-permission` (Role & Permission)
    *   `barryvdh/laravel-dompdf` (Generate PDF)
    *   `spatie/laravel-activitylog` (Audit Trail)

## 🚀 Modul yang Telah Selesai

*(Catatan: Modul dikembangkan secara bertahap dengan pendekatan Agile)*

### 1. Modul Publik (Landing Page)
*   Halaman informasi klinik, daftar dokter, dan artikel kesehatan.
*   Animasi UI/UX modern menggunakan AOS (Animate On Scroll).
*   **Pendaftaran Online:** Pasien dapat mendaftar dan langsung mendapatkan nomor antrian tanpa perlu login.

### 2. Modul Dokter (Core Medical)
*   **Manajemen Antrian:** Dokter melihat daftar pasien yang siap diperiksa.
*   **Rekam Medis (S-O-A-P):** Input diagnosa, kode ICD-10, tindakan, dan tanda vital.
*   **E-Prescription:** Membuat resep obat digital yang langsung terhubung ke apoteker.
*   **Selesaikan Pemeriksaan:** Memicu status pasien menjadi `selesai` dan *memicu pembuatan tagihan otomatis* untuk kasir.

### 3. Modul Apoteker (Farmasi)
*   **Daftar Resep Masuk:** Melihat antrian resep dari dokter.
*   **Proses Resep:** Validasi dan serahkan obat ke pasien.
*   **Manajemen Stok:** Pemotongan stok obat secara otomatis & pencatatan riwayat stok (*Stock Movement*).

### 4. Modul Kasir (Billing)
*   **Daftar Tagihan:** Melihat invoice otomatis dari pemeriksaan dokter.
*   **Proses Pembayaran:** Mendukung metode Tunai, Debit, QRIS, dan Transfer.
*   **Kalkulasi Otomatis:** Menghitung subtotal, pajak, dan kembalian uang.
*   **Cetak Invoice & Struk:** Unduh tagihan dalam format PDF.

### 5. Modul Admin (Master Data)
*   CRUD Pasien, Dokter, Jadwal Praktik, Poliklinik, dan Obat.
*   Manajemen Pengguna & Hak Akses (Role).
*   Laporan Kunjungan & Pendapatan.
*   Activity Log (Audit Trail).

## 🔄 Alur Logika Bisnis (Business Flow)

1.  **Pendaftaran:** Pasien mendaftar via web. Sistem membuat `no_registrasi` dan nomor antrian.
2.  **Pemeriksaan:** Dokter memanggil pasien, mengisi rekam medis, dan membuat resep.
3.  **Selesai Diperiksa:** Saat dokter klik "Tandai Selesai", sistem secara otomatis membuat *record* pembayaran berstatus `pending`.
4.  **Farmasi:** Apoteker memproses resep. Stok obat otomatis berkurang.
5.  **Pembayaran:** Kasir membuka menu pembayaran, memproses invoice `pending`, dan mengubah statusnya menjadi `paid` (Lunas).

## 💻 Cara Instalasi (Local Development)

1.  Clone repository ini.
2.  Jalankan `composer install` dan `npm install`.
3.  Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda.
4.  Jalankan `php artisan key:generate`.
5.  Jalankan migrasi dan seeder: `php artisan migrate:fresh --seed`.
6.  Compile asset: `npm run dev` (atau `npm run build`).
7.  Jalankan server: `php artisan serve`.

## 🔑 Akun Demo (Seeder)
| Role | Email | Password |
|------|-------|----------|
| Admin | Superadmin@klinik.com | password |
| Dokter | dokter2@klinik.com | password |
| Apoteker | apoteker2@klinik.com | password |
| Kasir | kasir2@klinik.com | password |

---
## 📸 Tampilan Aplikasi
(clinic/public/screenshots/home.PNG)
<center>
  <img src="screenshots/home.PNG" width="600" alt="Landing Page Klinik Sehat">
</center>

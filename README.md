# NiagaShop — Aplikasi E-Commerce & Manajemen Toko Berbasis Keamanan

NiagaShop adalah project UAS **Applied Application Security** yang dirancang dan dikembangkan dengan menerapkan standar keamanan aplikasi web modern serta pengujian terhadap **OWASP Top 10:2025**.

## 🎯 Tujuan Project UAS
Mengimplementasikan pengamanan aplikasi web secara komprehensif pada framework Laravel 12, mencakup kontrol otorisasi berbasis peran (Role-Based Access Control), perlindungan terhadap kerentanan OWASP Top 10, validasi input yang ketat, header keamanan HTTP, serta pencatatan audit log untuk aktivitas penting.

## 🛠️ Technology Stack
- **Framework:** Laravel 12 (PHP 8.3+)
- **Database:** MySQL (`db_niagashop`)
- **Frontend:** Laravel Breeze, Blade Templating, Alpine.js, Tailwind CSS
- **Asset Bundler:** Vite
- **Authorization & Permissions:** Spatie Laravel Permission (`^8.5`)
- **PDF Generation:** Barryvdh Laravel Dompdf (`^3.1`)

## ✨ Fitur Utama
1. **Katalog Produk & Belanja Publik:** Pencarian, filter kategori, keranjang belanja, dan pemesanan online.
2. **Manajemen Pengguna & Otorisasi:** Pengelolaan hak akses berbasis peran (Administrator, Pegawai, Customer) menggunakan Spatie Permission.
3. **Manajemen Inventaris & Penjualan (POS/Kasir):** Pencatatan transaksi pembelian, penjualan, pembayaran, dan laporan penjualan.
4. **Keamanan & Audit:** Implementasi header keamanan HTTP, proteksi CSRF, XSS, SQL Injection, serta pencatatan log autentikasi.

## 👥 Peran Pengguna (Roles)
- **Administrator:** Memiliki akses penuh terhadap manajemen pengguna, konfigurasi sistem, laporan lengkap, dan seluruh data master.
- **Pegawai (Staff):** Mengelola transaksi penjualan, pembelian, inventaris produk, dan operasional kasir.
- **Customer:** Melakukan registrasi, login, browsing katalog, checkout pesanan, dan melihat riwayat transaksi pribadi.

## ⚙️ Prasyarat Instalasi
Pastikan komputer Anda telah menginstal perangkat lunak berikut:
- PHP >= 8.3 (dengan ekstensi `fileinfo`, `pdo_mysql`, `openssl`, `mbstring`)
- Composer >= 2.5
- Node.js >= 20.x & NPM >= 10.x
- MySQL Server (XAMPP / Laragon / Native MySQL)
- Git

## 📥 Panduan Instalasi & Menjalankan Project

1. **Clone Repository**
   ```bash
   git clone https://github.com/projectringga-create/niagashop.git niagashop
   cd niagashop
   ```

2. **Instalasi Dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Instalasi Dependensi Frontend (NPM)**
   ```bash
   npm ci
   ```

4. **Konfigurasi Environment (.env)**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
   Sesuaikan konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_niagashop
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate Kunci Aplikasi (APP_KEY)**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi Database MySQL**
   Buat database baru secara manual di MySQL dengan nama `db_niagashop`:
   ```sql
   CREATE DATABASE db_niagashop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

7. **Impor Database Demo / Menjalankan Seeder**
   * *Catatan:* Database demo SQL dan kredensial uji didistribusikan secara terpisah demi keamanan.
   * Alternatifnya (jika migrasi dan seeder bawaan tersedia):
     ```bash
     php artisan migrate --seed
     ```

8. **Link Storage Publik**
   ```bash
   php artisan storage:link
   ```

9. **Build Aset Frontend**
   ```bash
   npm run build
   ```

10. **Jalankan Server Lokal**
    ```bash
    php artisan serve
    ```
    Akses aplikasi melalui browser: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## 🔒 Ringkasan Implementasi Keamanan (OWASP Top 10:2025)
- **Broken Access Control:** Dicegah menggunakan Spatie Laravel Permission dan middleware otorisasi yang ketat pada setiap rute sensitif.
- **Cryptographic Failures:** Password di-hash menggunakan bcrypt dengan cost factor yang disesuaikan.
- **Injection:** Penggunaan Eloquent ORM / Query Builder dengan parameterized queries untuk mencegah SQL Injection.
- **Insecure Design & Validation:** Validasi input yang ketat pada Form Request untuk mencegah mass assignment dan malicious payloads.
- **Security Headers:** Penambahan header keamanan HTTP (CSP, X-Frame-Options, X-Content-Type-Options, HSTS) melalui middleware kustom.

## 🔍 Ruang Lingkup & Keterbatasan Pengujian Keamanan
Penetration testing dan asesmen kerentanan dilakukan terbatas pada lingkungan pengembangan lokal (*local testing environment*). Hasil pengujian, log eksploitasi, serta file bukti penetasan (*penetration testing evidence*) bersifat rahasia dan tidak disertakan di dalam repository publik ini.

## 🛠️ Troubleshooting Singkat
- **Error 500 / TokenMismatchException:** Pastikan `APP_KEY` sudah digenerate dan folder `storage/` serta `bootstrap/cache/` memiliki izin tulis (*writable*).
- **Asset Vite Tidak Muncul:** Pastikan telah menjalankan `npm run build` atau `npm run dev` secara bersamaan.

---
*Catatan: Database demo dan kredensial akun uji didistribusikan secara terpisah kepada dosen pengampu dan anggota kelompok.*
# Sistem Informasi Portal Akademik & Inventaris Laboratorium (`web-sederhana`)

Aplikasi web berbasis framework Laravel yang dikembangkan sebagai rangkaian proyek praktikum Pemrograman Web 2, mencakup arsitektur MVC, Autentikasi Multi-Role, RESTful API, Error Handling & Automated Testing, serta Fitur Pelaporan PDF/Excel.

## Identitas Pengembang
- **Nama:** Gebrian Andiansyah
- **NIM:** 231011402056
- **Program Studi:** S1 Teknik Informatika - Universitas Pamulang

## Fitur Utama
1. Katalog Mata Kuliah & Direktori Inventaris Laboratorium Komputer (MVC)
2. Autentikasi Login, Registrasi, dan Otorisasi Multi-Role (Middleware `CekRole`)
3. Layanan RESTful API CRUD Mahasiswa & Katalog Buku beserta Web Client Fetch API
4. Error Handling (`try-catch`, `Log::error`, halaman 404 kustom) & Automated Testing (`php artisan test`)
5. Laporan Keuangan & Inventaris Lab (Filter, Export PDF DomPDF, Export Excel/CSV, Print)

## Cara Menjalankan Proyek
1. Clone repositori: `git clone <url-repositori-github>`
2. Masuk ke direktori proyek dan instal dependensi: `composer install`
3. Salin konfigurasi lingkungan: `cp .env.example .env` lalu jalankan `php artisan key:generate`
4. Atur koneksi database pada `.env`, kemudian jalankan `php artisan migrate`
5. Jalankan server lokal: `php artisan serve`
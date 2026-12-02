# PetCare

Aplikasi web manajemen layanan hewan peliharaan berbasis Laravel.

## Deskripsi Aplikasi

PetCare membantu petugas klinik atau tempat perawatan hewan mengelola data pemilik, hewan peliharaan, layanan, dan jadwal pertemuan (reservasi) dalam satu sistem. Pencatatan manual (buku atau chat) mudah hilang, sulit dicari, dan membuat jadwal bertabrakan. PetCare menyimpan semuanya dalam database yang saling terhubung sehingga data lebih rapi dan mudah dicari.

Aplikasi ini dibuat sebagai Tugas Pengganti UTS: Pembuatan Aplikasi Web Menggunakan Laravel.

## Fitur Utama

- **Login dan Register**: halaman data hanya dapat diakses setelah login (middleware `auth`).
- **CRUD Pemilik (owners)**: tambah, lihat, ubah, dan hapus data pemilik hewan.
- **CRUD Hewan (pets)**: kelola data hewan dan pilih pemiliknya dari dropdown.
- **CRUD Layanan (services)**: kelola daftar layanan beserta harga dan durasi.
- **CRUD Jadwal Pertemuan (appointments)**: buat jadwal dengan memilih hewan, layanan, tanggal, dan status.
- **Dashboard**: ringkasan jumlah data, hewan terbaru, dan jadwal yang masih pending.
- **Validasi input** pada semua form, proteksi **CSRF**, dan pagination.

## Database

Tabel utama aplikasi: `users`, `owners`, `pets`, `services`, `appointments`.

Relasi:

- Satu `owner` memiliki banyak `pet` (one to many).
- Satu `pet` dapat memiliki banyak `appointment`.
- Satu `service` dapat dipakai pada banyak `appointment`.

Tabel lain di database (`migrations`, `sessions`, `cache`, `jobs`, dan sebagainya) adalah tabel sistem bawaan Laravel.

## Teknologi yang Digunakan

- Laravel 13
- PHP 8.3
- MySQL
- Blade (template engine)
- Bootstrap 5 (melalui `laravel/ui`)
- Vite dan npm
- Composer
- Git dan GitHub

## Cara Menjalankan Aplikasi

### Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (contoh: Laragon)

### Langkah-langkah

1. Clone repository:

   ```bash
   git clone https://github.com/OpaaL1/petcare.git
   cd petcare
   ```

2. Pasang dependensi:

   ```bash
   composer install
   npm install
   npm run build
   ```

3. Salin file konfigurasi dan buat kunci aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   (Di Windows CMD gunakan `copy .env.example .env`.)

4. Buat database kosong bernama `petcare` di MySQL, lalu pastikan pengaturan di file `.env` sesuai:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=petcare
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migration untuk membuat tabel:

   ```bash
   php artisan migrate
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Lalu buka `http://127.0.0.1:8000`. Jika memakai Laragon, aplikasi juga dapat dibuka melalui `http://petcare.test`.

7. Belum ada akun bawaan. Buat akun melalui halaman **Register**, lalu login. Data layanan, pemilik, hewan, dan jadwal diisi melalui menu masing-masing.

## Anggota Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| M Arvian Nazmy | 10124054 | IF2 |
| Muhamad Naufal Ikbar | 10124062 | IF2 |

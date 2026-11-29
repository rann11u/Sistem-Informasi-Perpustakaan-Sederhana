# LITERA — Sistem Informasi Perpustakaan Sederhana

**LITERA** adalah aplikasi web Sistem Informasi Perpustakaan berbasis **Laravel** yang dirancang untuk mengelola sirkulasi buku, data koleksi, kategori, keanggotaan, serta transaksi peminjaman dan pengembalian buku secara terstruktur dengan pembagian hak akses (Role-Based Access Control).

Proyek ini dibangun untuk memenuhi tugas mata kuliah **Pemrograman Web Framework** — Fakultas Ilmu Komputer, **Universitas Singaperbangsa Karawang**.

---

## Fitur Utama

### 1. Autentikasi & Otorisasi (Dual Guard)
- **Dual Guard Authentication:**
  - Guard `web` (tabel `users`) untuk **Admin** dan **Petugas**.
  - Guard `member` (tabel `members`) untuk **Anggota / Member**.
- **Registrasi Anggota Mandiri:** Pendaftaran akun baru langsung tersimpan ke tabel `members` dengan pembuatan Kode Anggota otomatis.
- **Protected Routes & Role Middleware:** Pembatasan akses menggunakan middleware `auth:member,web` dan `role:admin` / `role:admin,petugas`.

### 2. Hak Akses Aktor
| Aktor | Hak Akses |
|---|---|
| **Admin** | Login/Logout, Dashboard statistik, Kelola User & Role (`admin`/`petugas`), Kelola Kategori (CRUD), Kelola Buku (CRUD), Kelola Anggota (CRUD), Kelola Transaksi Peminjaman & Pengembalian. |
| **Petugas** | Login/Logout, Dashboard statistik, Melihat Daftar Kategori, Kelola Buku (CRUD), Kelola Anggota (CRUD), Kelola Transaksi Peminjaman & Pengembalian. |
| **Member** | Login/Logout, Register, Katalog & Pencarian Buku, Booking Online, Riwayat Peminjaman, Perpanjangan Masa Pinjam, Cetak/Unduh Invoice PDF, Kelola Profil. |

### 3. Modul & Fungsionalitas
- **Dashboard Statistik:** Menampilkan Jumlah Judul Buku, Total Stok Fisik Buku, Jumlah Anggota Aktif, Jumlah Buku Sedang Dipinjam, Buku Terlambat, Antrean Booking Online, Buku Populer, Buku Terbaru, dan Stok Kritis.
- **Manajemen User (Khusus Admin):** CRUD akun pengelola dan penentuan role (`admin` atau `petugas`).
- **Manajemen Kategori:** List kategori (Admin & Petugas), Tambah, Edit, dan Hapus kategori (khusus Admin).
- **Manajemen Buku:** CRUD buku, penentuan kategori, ISBN, upload cover buku, sinopsis, dan manajemen stok.
- **Manajemen Anggota:** CRUD anggota, kode anggota otomatis, upload foto profil, dan pengecekan duplikasi data.
- **Manajemen Peminjaman & Pengembalian:**
  - **Peminjaman Offline:** Pencarian anggota (Nama/Kode Anggota/Email) & pencarian buku (Judul/ISBN/ID) secara interaktif, validasi kuota maksimal 5 buku per anggota, pengurangan stok otomatis, dan penentuan jatuh tempo otomatis **7 hari (1 minggu)** dari tanggal pinjam.
  - **Booking Online:** Member dapat melakukan booking buku dari katalog dengan batas pengambilan 1×24 jam.
  - **Pengembalian:** Mencatat tanggal pengembalian riil, mengubah status menjadi `returned`, dan mengembalikan stok buku secara atomik (`DB::transaction`).
  - **Invoice / Tanda Terima:** Halaman bukti peminjaman siap cetak/PDF yang menampilkan status, tanggal jatuh tempo, dan penandaan warna merah jika terlambat.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** MySQL / MariaDB (Eloquent ORM & Migrations)
- **Frontend:** Blade Templating, Vanilla CSS (Dusk Theme — Light & Dark Mode), Vanilla JavaScript
- **Environment:** XAMPP / Composer / Artisan

---

## Struktur Database Utama

- `users`: Data akun pengelola (`id`, `name`, `email`, `password`, `role` [`admin`, `petugas`]).
- `members`: Data anggota perpustakaan (`id`, `user_id`, `member_code`, `name`, `email`, `password`, `phone`, `address`, `photo`, `joined_at`).
- `categories`: Data kategori buku (`id`, `name`, `description`).
- `books`: Data koleksi buku (`id`, `category_id`, `title`, `author`, `publisher`, `publication_year`, `isbn`, `cover_image`, `synopsis`, `stock`).
- `borrowings`: Header transaksi peminjaman (`id`, `user_id`, `member_id`, `borrow_date`, `due_date`, `pickup_deadline`, `return_date`, `status` [`booked`, `borrowed`, `returned`, `cancelled`], `is_extended`, `extension_requested`).
- `borrowing_details`: Detail buku pada setiap transaksi (`id`, `borrowing_id`, `book_id`, `quantity`).

---

## Cara Instalasi & Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone https://github.com/rann11u/Sistem-Informasi-Perpustakaan-Sederhana.git
   cd Sistem-Informasi-Perpustakaan-Sederhana
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL Anda:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan nama database di `.env` sudah dibuat di MySQL/phpMyAdmin:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=perpustakaan_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Migrasi Database**
   ```bash
   php artisan migrate
   ```
   *(Opsional)* Jika tersedia seeder:
   ```bash
   php artisan db:seed
   ```

5. **Buat Storage Link** (untuk cover buku & foto profil member)
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

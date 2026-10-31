# Laravel CRUD Admin Dashboard

Aplikasi web CRUD modern berbasis **Laravel 12/13**, **Tailwind CSS**, dan **MySQL** yang dirancang sesuai panduan spesifikasi `Rancangan_CRUD_Laravel_Admin.md`. Aplikasi dilengkapi dengan sistem autentikasi, proteksi hak akses berbasis role `admin`, dashboard analitik, dan manajemen CRUD Item yang bersih, aman, dan responsif.

---

## 🚀 Fitur Utama

- **Autentikasi & Otorisasi Aman**:
  - Halaman login khusus admin dengan rate limiting (throttle 5 percobaan) dan proteksi regenerasi sesi & token CSRF.
  - Middleware `EnsureUserIsAdmin` untuk membatasi seluruh rute `/admin/*` hanya untuk pengguna role `admin`.
- **Admin Dashboard**:
  - Ringkasan metrik: Total items, Item aktif, Item non-aktif.
  - Tabel 5 aktivitas / item terbaru dan tombol akses cepat.
- **Manajemen CRUD Data Items**:
  - **Create**: Tambah item baru dengan slug auto-generate dan validasi unik.
  - **Read**: Daftar data dengan pencarian (`search`), filter status, sorting kolom, dan pagination bawaan (`withQueryString`).
  - **Update**: Form edit dengan pengisian data lama dan validasi slug unik aman (*ignore current id*).
  - **Delete**: Hapus item dengan konfirmasi dialog modal interaktif dan form `DELETE` aman.
  - **Detail**: Halaman detail item lengkap beserta relasi pembuat (creator).
- **Desain UI Minimalis & Modern**:
  - Dibangun dengan Tailwind CSS (sidebar desktop, mobile drawer responsif, status badge, dan flash message).
- **Automated Feature Testing**:
  - Pengujian lengkap untuk alur autentikasi, pembatasan akses admin, dan seluruh aksi CRUD item.

---

## 📋 Persyaratan Sistem

- **PHP**: >= 8.2 (Teruji pada PHP 8.5)
- **Composer**: >= 2.x
- **Node.js & NPM**: >= 18.x
- **Database**: MySQL / MariaDB (atau SQLite untuk testing)

---

## 🛠️ Langkah Instalasi & Menjalankan Aplikasi

### 1. Clone atau Buka Direktori Proyek
```bash
cd "D:\Vscode\Crud Baru"
```

### 2. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env` (jika belum ada) dan sesuaikan konfigurasi database MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_laravel
DB_USERNAME=root
DB_PASSWORD=
```
*Pastikan database `crud_laravel` sudah dibuat di MySQL Anda (misal via XAMPP, Laragon, dsb).*

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Jalankan Migrasi & Seeder Akun Default
Jalankan migrasi tabel beserta seeder akun default:
```bash
php artisan migrate --seed
```

#### 🔑 Akun Default Admin:
- **Email**: `admin@admin.com`
- **Password**: `password123`
- **Role**: `admin`

*(Tersedia juga user biasa untuk uji hak akses: `user@example.com` / `password123`)*

### 5. Kompilasi Aset Frontend (Tailwind CSS)
```bash
npm install
npm run build
```
Untuk mode pengembangan aktif:
```bash
npm run dev
```

### 6. Jalankan Development Server
```bash
php artisan serve
```
Buka browser di: [http://localhost:8000](http://localhost:8000) (otomatis mengarahkan ke halaman login / admin dashboard).

---

## 🧪 Menjalankan Pengujian (Automated Testing)

Semua pengujian berjalan menggunakan PHPUnit pada database in-memory:
```bash
php artisan test
```

Daftar suite pengujian yang tersedia:
- `tests/Feature/AuthenticationTest.php`: Menguji login admin, rate limiting, penolakan user non-admin, dan logout.
- `tests/Feature/AdminAccessTest.php`: Menguji pencegahan akses rute admin bagi guest dan non-admin (403).
- `tests/Feature/ItemCrudTest.php`: Menguji operasi Create, Read, Update, Delete, dan validasi slug unik.

---

## 📁 Struktur Rute & Modul Utama

| Method | URI | Nama Route | Middleware | Deskripsi |
|---|---|---|---|---|
| `GET` | `/login` | `login` | `guest` | Form login admin |
| `POST` | `/login` | `login.attempt` | `guest` | Proses login & throttle |
| `POST` | `/logout` | `logout` | `auth` | Keluar dari sistem |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `auth, admin` | Dashboard ringkasan |
| `GET` | `/admin/items` | `admin.items.index` | `auth, admin` | Daftar item & filter |
| `GET` | `/admin/items/create`| `admin.items.create` | `auth, admin` | Form tambah item |
| `POST`| `/admin/items` | `admin.items.store` | `auth, admin` | Simpan item baru |
| `GET` | `/admin/items/{item}`| `admin.items.show` | `auth, admin` | Detail item |
| `GET` | `/admin/items/{item}/edit`| `admin.items.edit` | `auth, admin` | Form edit item |
| `PUT` | `/admin/items/{item}`| `admin.items.update` | `auth, admin` | Perbarui item |
| `DELETE`| `/admin/items/{item}`| `admin.items.destroy`| `auth, admin` | Hapus item |

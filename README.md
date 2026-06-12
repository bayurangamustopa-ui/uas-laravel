# Aplikasi Perpustakaan Laravel Breeze - UAS Web Programming

Project ini dibuat sesuai instruksi soal UAS: aplikasi Perpustakaan berbasis Laravel Breeze dengan fitur Login/Register, database perpustakaan sesuai ERD, dan menu Master yang terdiri dari Kategori dan Buku.

## Fitur

- Login dan Register menggunakan Laravel Breeze
- Dashboard setelah login
- Master Kategori Buku
- Master Buku
- Relasi Kategori ke Buku
- Migration tabel tambahan sesuai kebutuhan ERD:
  - categories
  - books
  - detail_users
  - kebijakans
  - transaksis
  - detail_transaksis

## Cara Menjalankan Project dari Nol

### 1. Install Laravel Baru

```bash
composer create-project laravel/laravel perpustakaan
cd perpustakaan
```

### 2. Install Laravel Breeze

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

### 3. Copy File Solusi

Copy semua folder dari file ZIP ini ke dalam project Laravel yang baru dibuat:

```text
app/
database/
resources/
routes/
```

Jika muncul pilihan replace, pilih replace/overwrite.

### 4. Buat Database

Buka phpMyAdmin atau MySQL, lalu buat database:

```sql
CREATE DATABASE perpustakaan;
```

### 5. Atur File `.env`

Sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL menggunakan password, isi `DB_PASSWORD` sesuai password MySQL.

### 6. Generate Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

### 8. Jalankan Aplikasi

Terminal 1:

```bash
npm run dev
```

Terminal 2:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

### 9. Login / Register

Daftar akun baru melalui menu Register, lalu login. Setelah login, menu Master Kategori dan Buku dapat diakses.

## Route Utama

```text
/register
/login
/dashboard
/kategori
/buku
```

## Cara Upload ke GitHub

```bash
git init
git add .
git commit -m "Aplikasi Perpustakaan Laravel Breeze UAS"
git branch -M main
git remote add origin https://github.com/username/nama-repository.git
git push -u origin main
```

Setelah berhasil upload, salin link repository GitHub, masukkan ke file PDF, lalu upload ke SIAKAD sesuai instruksi soal.

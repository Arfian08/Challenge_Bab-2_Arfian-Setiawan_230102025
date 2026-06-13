# Laporan Praktikum Challenge Bab 1: Instalasi dan Konfigurasi Laravel
**Nama Mahasiswa:** Arfian Setiawan  
**NIM:** 230102025  
**Proyek Workspace:** belajar-laravel (Arfian08/230102025_Arfian_Setiawan_Belajar_Laravel)  

---

## 💡 Challenge 1: Instalasi Multi-Proyek

Tantangan ini bertujuan untuk menginstal dua proyek Laravel baru secara bersamaan menggunakan dua metode berbeda:
1. **Proyek Pertama:** `laravel-blog` menggunakan perintah `laravel new`
2. **Proyek Kedua:** `laravel-api` menggunakan perintah `composer create-project`

### 1. Langkah-Langkah Instalasi
Kedua proyek diinstal di direktori root server lokal Laragon (`C:\laragon\www\`):

*   **Instalasi `laravel-blog` (Laravel Installer):**
    ```bash
    cd C:\laragon\www
    laravel new laravel-blog --no-interaction
    ```
*   **Instalasi `laravel-api` (Composer):**
    ```bash
    cd C:\laragon\www
    composer create-project laravel/laravel laravel-api --no-interaction
    ```

### 2. Menjalankan Server Secara Bersamaan
Untuk menjalankan kedua aplikasi pada port yang berbeda secara bersamaan:
*   Aplikasi `laravel-blog` dijalankan pada **port 8000**:
    ```bash
    cd C:\laragon\www\laravel-blog
    php artisan serve --port=8000
    ```
*   Aplikasi `laravel-api` dijalankan pada **port 8001**:
    ```bash
    cd C:\laragon\www\laravel-api
    php artisan serve --port=8001
    ```

#### Hasil Verifikasi Koneksi:
Pengujian koneksi HTTP menggunakan `curl.exe -I` menunjukkan kedua server berhasil berjalan aktif secara paralel:
```http
# Verifikasi laravel-blog (Port 8000)
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.14
Content-Type: text/html; charset=utf-8

# Verifikasi laravel-api (Port 8001)
HTTP/1.1 200 OK
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.14
Content-Type: text/html; charset=utf-8
```

---

### 3. Perbedaan Metode Instalasi: `laravel new` vs `composer create-project`

| Aspek Perbandingan | `laravel new` (Laravel Installer) | `composer create-project` (Composer) |
| :--- | :--- | :--- |
| **Kecepatan Unduh** | Sangat cepat karena mengunduh arsip zip template aplikasi yang sudah dioptimasi. | Sedikit lebih lambat karena mengunduh dan menganalisis setiap dependency satu per satu dari Packagist. |
| **Kemudahan Interaksi** | Menyediakan wizard menu interaktif yang interaktif (pilihan starter kit seperti Breeze/Jetstream, pilihan database, framework testing). | Secara default menginstal struktur standar Laravel polos tanpa wizard pemilihan starter kit tambahan di awal. |
| **Dependensi System** | Membutuhkan global installer Laravel terinstal terlebih dahulu (`composer global require laravel/installer`). | Hanya membutuhkan Composer terpasang di sistem tanpa instalasi package pembantu lainnya. |
| **Inisialisasi Git** | Secara otomatis dapat menginisialisasi repositori Git lokal (`git init`). | Hanya menyalin file tanpa menginisialisasi repositori Git lokal secara otomatis secara default. |

---

## 💡 Challenge 2: Kustomisasi Environment

Tantangan ini bertujuan untuk mengkonfigurasi berkas `.env` untuk mengatur identitas aplikasi, koneksi database MySQL, dan menjalankan migrasi database.

### 1. Modifikasi Berkas `.env`
Berikut adalah perubahan yang dilakukan pada berkas `.env` di proyek `belajar-laravel` dan `laravel-blog`:

*   **Mengubah `APP_NAME`:**
    ```ini
    APP_NAME="Belajar Laravel Arfian"
    ```
*   **Mengonfigurasi Koneksi MySQL:**
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_laravel_blog
    DB_USERNAME=root
    DB_PASSWORD=
    ```

### 2. Pembuatan Database Baru
Database baru dibuat dengan nama `db_laravel_blog` melalui MySQL CLI (merepresentasikan operasi pembuatan melalui phpMyAdmin):
```sql
CREATE DATABASE IF NOT EXISTS db_laravel_blog;
```

### 3. Menjalankan Migrasi (`php artisan migrate`)
Proses migrasi dilakukan pada proyek `laravel-blog` untuk membuat struktur tabel bawaan Laravel ke MySQL:
```bash
php artisan migrate
```
**Output Log Keberhasilan:**
```text
 INFO  Preparing database.  

 Creating migration table .. 80.91ms DONE

 INFO  Running migrations.  

 0001_01_01_000000_create_users_table .. 104.39ms DONE
 0001_01_01_000001_create_cache_table .. 38.54ms DONE
 0001_01_01_000002_create_jobs_table .. 56.10ms DONE
```

---

### 4. Analisis Error Migrasi & Solusinya

Berikut adalah daftar error yang sering ditemui saat menjalankan `php artisan migrate` beserta penanganannya:

#### A. Error: `Unknown database 'nama_database'` (SQLSTATE[HY000] [1049])
*   **Sebab:** Skema database yang ditentukan pada `DB_DATABASE` belum dibuat di server MySQL.
*   **Solusi:** Buat database terlebih dahulu melalui phpMyAdmin, command line (`CREATE DATABASE nama_db;`), atau ketik `yes` saat Laravel 11+ menawarkan pembuatan database otomatis secara interaktif di terminal.

#### B. Error: `Access denied for user 'root'@'localhost'` (SQLSTATE[HY000] [1045])
*   **Sebab:** Kredensial username (`DB_USERNAME`) atau password (`DB_PASSWORD`) pada berkas `.env` tidak sesuai dengan server MySQL.
*   **Solusi:** Periksa kembali konfigurasi database server Anda. Pada Laragon default, username adalah `root` dengan password kosong (dibiarkan kosong).

#### C. Error: `Connection refused` atau `Cannot connect to MySQL server` (SQLSTATE[HY000] [2002])
*   **Sebab:** Layanan MySQL server (Laragon/XAMPP) belum dinyalakan, atau port database (`DB_PORT`) salah.
*   **Solusi:** Pastikan tombol "Start All" pada Laragon sudah ditekan dan MySQL berjalan pada port `3306`.

---

## 💡 Challenge 3: Eksplorasi Artisan CLI

Artisan adalah antarmuka baris perintah (CLI) bawaan Laravel yang sangat membantu produktivitas pengembang.

### 1. Kategori Perintah pada `php artisan list`
Berdasarkan eksekusi perintah `php artisan list`, berikut adalah kategori utama Artisan beserta penjelasannya:

*   **`make`**: Kategori paling populer untuk membuat file template boilerplate kelas baru seperti Controller, Model, Migration, Seeder, dan Middleware.
*   **`migrate`**: Kategori untuk mengelola migrasi skema basis data seperti rollback, fresh restart, dan status migrasi.
*   **`route`**: Kategori untuk melihat daftar rute URL yang aktif serta melakukan caching rute.
*   **`config`**: Kategori untuk mengelola caching file konfigurasi sistem.
*   **`cache`**: Kategori untuk membersihkan data cache runtime aplikasi.
*   **`db`**: Kategori untuk interaksi database langsung (seperti seeding atau monitoring table).
*   **`queue`**: Kategori untuk mengelola antrian tugas latar belakang (background jobs).
*   **`schedule`**: Kategori untuk mengatur jadwal eksekusi perintah otomatis (cron jobs).
*   **`view`**: Kategori untuk membersihkan dan mengoptimalkan kompilasi view blade.

---

### 2. Informasi Aplikasi pada `php artisan about`
Eksekusi perintah `php artisan about` pada proyek `belajar-laravel` menampilkan rangkuman status sistem sebagai berikut:

*   **Application Name:** Belajar Laravel Arfian
*   **Laravel Version:** 13.15.0
*   **PHP Version:** 8.4.14
*   **Composer Version:** 2.9.5
*   **Environment:** local
*   **Debug Mode:** ENABLED
*   **Database Driver:** mysql
*   **Session Driver:** database
*   **Queue Driver:** database
*   **Cache Driver:** database

---

### 3. Fungsi Perintah Spesifik

#### A. `php artisan route:list`
*   **Fungsi:** Menampilkan tabel lengkap seluruh rute URL yang terdaftar di aplikasi, lengkap dengan method HTTP (GET, POST, dll.), URI rute, nama rute, action (Controller & method), serta middleware yang terpasang. Perintah ini sangat berguna untuk memetakan alur URL aplikasi saat debugging.

#### B. `php artisan config:clear`
*   **Fungsi:** Menghapus file cache konfigurasi (`bootstrap/cache/config.php`). Di lingkungan lokal (development), cache konfigurasi sering menyebabkan perubahan pada file `.env` tidak terdeteksi oleh Laravel. Menjalankan perintah ini memastikan aplikasi membaca ulang berkas `.env` secara real-time.

#### C. `php artisan cache:clear`
*   **Fungsi:** Menghapus semua data cache aplikasi yang disimpan melalui Facade `Cache`. Ini digunakan jika ada data temporary yang perlu disegarkan secara paksa agar data baru dari database bisa dimuat.

---

### 4. Perintah Artisan Paling Sering Digunakan (Top 7)

1.  **`php artisan serve`** - Menjalankan PHP Development Server lokal agar web bisa diakses via browser.
2.  **`php artisan make:model -m`** - Membuat model Eloquent sekaligus membuat berkas migrasi database secara bersamaan.
3.  **`php artisan make:controller NamaController`** - Membuat file Controller baru untuk mengatur logika aplikasi.
4.  **`php artisan migrate`** - Menjalankan berkas migrasi database yang belum dieksekusi.
5.  **`php artisan migrate:fresh --seed`** - Menghapus seluruh tabel database, mengulangi migrasi dari awal, dan mengisi database dengan dummy data (seeding).
6.  **`php artisan route:list`** - Memeriksa semua daftar endpoint URL yang terdaftar di aplikasi.
7.  **`php artisan tinker`** - Masuk ke dalam REPL (Read-Eval-Print Loop) interaktif untuk mengeksekusi kode PHP langsung di dalam ekosistem aplikasi Laravel (sangat berguna untuk uji coba Query database).

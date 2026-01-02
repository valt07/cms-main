# Tutorial 1: Pengenalan & Persiapan Lingkungan

Selamat datang di seri tutorial pembuatan **HeadlineCore CMS**! Dalam seri ini, kita akan membangun sistem manajemen konten berita lengkap menggunakan **Laravel** dan **React**.

## Apa yang Akan Kita Buat?
Kita akan membuat aplikasi web dengan fitur:
- **Multi-role**: Admin, Editor, Author.
- **Workflow Artikel**: Draft -> Submitted -> Review -> Publish.
- **Frontend Modern**: Menggunakan React & Inertia.js.

## Prasyarat
Pastikan komputer Anda sudah terinstall:
- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (MySQL/MariaDB)

## Langkah 1: Instalasi Laravel
Buka terminal dan jalankan perintah berikut untuk membuat proyek baru:

```bash
composer create-project laravel/laravel headline-cms
cd headline-cms
```

## Langkah 2: Struktur Folder
Mari pahami struktur folder penting yang akan sering kita gunakan:
- `app/Models/`: Tempat definisi data (User, Article, dll).
- `app/Http/Controllers/`: Logika aplikasi.
- `routes/web.php`: Definisi URL/Route aplikasi.
- `resources/js/Pages/`: Halaman Frontend (React).

## Langkah 3: Konfigurasi Database
Buka file `.env` dan sesuaikan dengan database lokal Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=headline_cms
DB_USERNAME=root
DB_PASSWORD=
```

Jangan lupa buat database kosong bernama `headline_cms` di PHPMyAdmin atau SQL client Anda.

## Langkah 4: Menjalankan Server
Coba jalankan aplikasi untuk memastikan instalasi berhasil:

```bash
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser. Jika muncul halaman selamat datang Laravel, Anda siap lanjut ke tahap berikutnya!

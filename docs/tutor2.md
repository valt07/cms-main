# Tutorial 2: Autentikasi & Instalasi Paket

Pada tahap ini, kita akan memasang sistem login/register dan manajemen hak akses (role).

## Teori Singkat
- **Laravel Breeze**: Paket starter kit resmi Laravel untuk autentikasi. Kita pilih stack **React** dengan **Inertia**.
- **Spatie Permission**: Paket populer untuk mengelola Role (Peran) dan Permission (Izin).
- **Inertia.js**: Jembatan antara Laravel (Backend) dan React (Frontend) agar terasa seperti SPA (Single Page Application) tanpa ribet bikin API terpisah.

## Langkah 1: Install Laravel Breeze
Jalankan perintah ini di terminal:

```bash
composer require laravel/breeze --dev
php artisan breeze:install react --dark --ssr
```
*Pilih "No" jika ditanya soal testing framework agar lebih simpel dulu.*

## Langkah 2: Install Spatie Permission
Untuk membedakan Author, Editor, dan Admin, kita butuh paket ini:

```bash
composer require spatie/laravel-permission
```

Publikasikan file konfigurasi dan migration-nya:

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

## Langkah 3: Setup Middleware
Agar aplikasi mengenal Role, daftarkan middleware di `bootstrap/app.php`. Tambahkan kode berikut:

```php
// bootstrap/app.php
    ->withMiddleware(function (Middleware $middleware) {
        // ... middleware lain
        
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
```

## Langkah 4: Migrasi Database
Sekarang jalankan migrasi untuk membuat tabel user dan permission:

```bash
php artisan migrate
```

Selesai! Sekarang aplikasi kita sudah punya sistem login dan struktur database untuk role. Di tutorial berikutnya kita akan mendesain database untuk konten berita.

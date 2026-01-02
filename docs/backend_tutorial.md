# Panduan Khusus Backend (Pemula) 🛠️

Halo tim Backend! Tugas kalian adalah membangun "mesin" dan "gudang data" aplikasi. Jangan pusing dengan tampilan (itu urusan Frontend). Fokus kalian ada di **Database**, **Logika**, dan **URL**.

---

## 🏗️ Bagian 1: Persiapan Gudang (Database)

Kita pakai **Migration** (seperti denah bangunan) untuk membuat tabel database otomatis. File ada di `database/migrations/`.

### 1. Tabel Artikel (`create_articles_table`)
Bayangkan tabel ini adalah lemari arsip artikel. Kita butuh laci untuk:
*   `title`: Judul (tulisan pendek)
*   `content`: Isi berita (tulisan panjang)
*   `status`: Stempel status (apakah ini 'draft', 'submitted', atau 'published'?)
*   `user_id`: Siapa penulisnya? (Kunci ke lemari User)

**Kode Simpel:**
```php
$table->string('title');
$table->longText('content');
$table->enum('status', ['draft', 'submitted', 'published']);
$table->foreignId('user_id')->constrained(); // Relasi ke tabel users
```

### 2. Jalankan Perintah Tukang
Setelah denah (file migration) siap, suruh "tukang" bangun tabelnya:
```bash
php artisan migrate
```

---

## 🧠 Bagian 2: Otak Aplikasi (Controller)

Controller adalah **Koki**. Dia yang terima pesanan dan menyajikan data. Kita punya 3 Koki utama.

### 1. Koki Artikel (`ArticleController.php`)
Khusus melayani **Penulis**.
*   **Tugas `store` (Simpan Masakan)**:
    1.  Cek bahan (Validasi): "Judul ada? Gambar aman?"
    2.  Simpan gambar ke kulkas (`storage/app/public`).
    3.  Catat di buku menu (Database) dengan status `draft` atau `submitted`.
    
### 2. Koki Editor (`EditorialController.php`)
Khusus melayani **Editor**.
*   **Tugas `index` (Lihat Orderan Masuk)**:
    Hanya ambil artikel yang statusnya `submitted`. Artikel `draft` jangan dikasih lihat.
    ```php
    Article::where('status', 'submitted')->get();
    ```
*   **Tugas `updateStatus` (Stempel ACC)**:
    Ubah status dari `submitted` jadi `published` (tayang) atau `rejected` (tolak).

### 3. Koki Publik (`PublicController.php`)
Khusus melayani **Pembaca Umum**.
*   **Tugas `index` (Etalase)**:
    Hanya ambil artikel yang statusnya `published`.

---

## 🚪 Bagian 3: Pintu Masuk (Routes)

File: `routes/web.php`

Ini adalah **Resepsionis**. Dia yang arahkan tamu ke Koki yang benar.

1.  **Tamu Biasa** -> Arahkan ke `PublicController`.
    ```php
    Route::get('/', [PublicController::class, 'index']);
    ```

2.  **Penulis (Login)** -> Arahkan ke `ArticleController`.
    ```php
    Route::resource('articles', ArticleController::class)->middleware('auth');
    ```

3.  **Editor (Spesial)** -> Arahkan ke `EditorialController`.
    *   Ada satpam tambahan (`role:editor`) biar penulis biasa gak bisa masuk ruang editor.
    ```php
    Route::middleware(['role:editor'])->group(function() { ... });
    ```

---

## 🚀 Tips untuk Tim Backend

1.  **Jangan Pikirin Warna Tombol**: Itu urusan Frontend. Kalian cukup pastikan kalau tombol diklik, datanya tersimpan benar di database.
2.  **Cek Hasil Kerja**: Gunakan aplikasi **Postman** (kalau mau tes API murni) atau lihat langsung data di **PHPMyAdmin** untuk memastikan data masuk.
3.  **Debugging**: Kalau error, baca pesan merahnya. Biasanya Laravel kasih tahu: *"Hey, kolom 'title' tidak ditemukan di database"* (artinya salah ketik nama kolom).

Selamat bekerja! Kalian adalah tulang punggung aplikasi ini! 💪

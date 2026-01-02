# Penjelasan Kode: Edisi Pemula (Analogi Restoran) 🍔

Bayangkan aplikasi **HeadlineCore** ini seperti sebuah **Restoran Berita**. Berikut adalah cara kerja kode di balik layar menggunakan bahasa manusia.

---

## 1. Konsep Dasar: MVC (Pola Masak)

Aplikasi ini dibangun dengan gaya **MVC** (Model-View-Controller). Bayangkan ini pembagian tugas di restoran:

1.  **Model (Gudang Bahan Makanan)** 🥩
    *   Tugasnya mengurus data. Dia yang tahu ada stok apa saja di kulkas (Database).
    *   *Contoh di kode:* `app/Models/Article.php` adalah catatan stok "Artikel".

2.  **View (Piring & Tampilan)** 🍛
    *   Apa yang dilihat pelanggan di meja makan. Di sini kita menggunakan **React** (seperti piring keramik modern yang cantik).
    *   *Contoh di kode:* Folder `resources/js/Pages/` berisi desain halaman.

3.  **Controller (Koki / Chef)** 👨‍🍳
    *   Otaknya restoran. Dia menerima pesanan pelayan, minta bahan ke Gudang (Model), masak, lalu taruh di Piring (View).
    *   *Contoh di kode:* `app/Http/Controllers/ArticleController.php` adalah Koki khusus masakan Artikel.

---

## 2. Alur Pesanan (Routing) 📋

Saat Anda ketik alamat web (misal: `headlinecore.test/articles`), ini yang terjadi:

1.  **Pelanggan Datang (Browser)**: "Mas, saya mau lihat daftar artikel dong."
2.  **Buku Menu (Routes)**: Pelayan cek `routes/web.php`.
    *   Di situ tertulis: *"Kalau ada yang minta `/articles`, panggil Chef `ArticleController`, suruh kerjakan tugas `index`."*
3.  **Satpam (Middleware)**: Sebelum masuk dapur, dicek dulu. "Mas sudah login belum? Punya kartu akses nulis gak?". Ini diurus oleh **Middleware**.

---

## 3. Bedah "Dapur" (Penjelasan Koding Simpel)

### A. Si Koki Artikel (`ArticleController.php`)
Ini tugas si Koki saat Anda minta "Simpan Artikel Baru":

```php
public function store(Request $request) {
    // 1. Cek Pesanan (Validasi)
    // "Judulnya ada gak? Gambarnya kebesaran gak?"
    
    // 2. Simpan Gambar
    // "Simpan foto ini di lemari (storage folder)."
    
    // 3. Catat di Gudang (Database)
    // "Tolong catat artikel baru ini di buku catatan database."
    auth()->user()->articles()->create([...]);
    
    // 4. Lapor Selesai
    // "Beres bos, kembali ke halaman menu utama ya."
}
```

### B. Si Gudang (`Article.php`)
Di file ini, kita cuma kasih aturan dasar gudang.

```php
// "Kolom ini boleh diisi manual oleh user"
protected $fillable = ['title', 'content', 'status', ...];

// "Setiap Artikel pasti punya satu Penulis (User)"
public function user() {
    return $this->belongsTo(User::class);
}
```

---

## 4. Jembatan Ajaib (Inertia.js) 🌉

Biasanya, Koki (Laravel) dan Piring (React) itu beda dunia. Susah nyambunginnya.

Nah, **Inertia.js** itu seperti pelayan super cepat.
*   Dia ambil data mentah dari Koki Laravel.
*   Dia kirim langsung ke Piring React tanpa harus reload (refresh) halaman.
*   Makanya aplikasi terasa cepat seperti aplikasi HP, padahal web biasa.

---

## 5. Ringkasan Tugas Tim

*   **Backend Developer**: Tugasnya jadi **Koki** dan ngurus **Gudang**. Pastikan rasa masakan enak (logika benar) dan bahan baku aman (database rapi).
*   **Frontend Developer**: Tugasnya menata **Piring (Tampilan)**. Pastikan makanannya terlihat menggugah selera (desain cantik) dan piringnya bersih (tidak error di browser).

Semoga lebih mudah dipahami! Tidak perlu pusing istilah teknis dulu, pahami alurnya saja.

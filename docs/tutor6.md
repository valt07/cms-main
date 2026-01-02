# Tutorial 6: Backend Artikel (ArticleController)

Ini adalah jantung aplikasi kita. Kita akan membuat Controller yang menangani CRUD (Create, Read, Update, Delete) artikel.

## Teori Singkat
- **Resource Controller**: Controller Laravel yang sudah mencakup standar operasi CRUD (index, create, store, edit, update, destroy).
- **Form Request Validation**: Memisahkan logika validasi input dari controller agar kode lebih bersih.
- **File Storage**: Menangani upload gambar ke folder `storage/app/public`.

## Langkah 1: Buat Controller
```bash
php artisan make:controller ArticleController --resource
php artisan make:request StoreArticleRequest
```

## Langkah 2: Logika `index` (Menampilkan Daftar)
Buka `app/Http/Controllers/ArticleController.php`.

```php
public function index()
{
    // Ambil artikel user yang sedang login
    $articles = auth()->user()->articles()
        ->with('category') // Eager load kategori biar cepat
        ->latest()
        ->paginate(10);

    return Inertia::render('Articles/Index', [
        'articles' => $articles
    ]);
}
```

## Langkah 3: Logika `create` (Form Pembuatan)
```php
public function create()
{
    return Inertia::render('Articles/Create', [
        'categories' => Category::all(), // Kirim data kategori ke frontend
        'tags' => Tag::all()
    ]);
}
```

## Langkah 4: Logika `store` (Menyimpan Data)
Di sinilah logika upload gambar dan tagging terjadi.

```php
public function store(StoreArticleRequest $request)
{
    // Generate Slug dari Judul
    $slug = Str::slug($request->title) . '-' . time();

    // Upload Gambar (Jika ada)
    $imagePath = null;
    if ($request->hasFile('featured_image')) {
        $imagePath = $request->file('featured_image')->store('articles', 'public');
    }

    // Simpan Artikel
    $article = auth()->user()->articles()->create([
        'title' => $request->title,
        'slug' => $slug,
        'category_id' => $request->category_id,
        'content' => $request->content,
        'excerpt' => $request->excerpt,
        'status' => $request->status, // 'draft' atau 'submitted'
        'featured_image' => $imagePath,
    ]);

    // Simpan Relasi Tags
    if ($request->has('tags')) {
        $article->tags()->sync($request->tags);
    }

    return redirect()->route('articles.index');
}
```

## Langkah 5: Register Route
Buka `routes/web.php` dan daftarkan route ini, pastikan terbungkus middleware `auth` dan `verified`:

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('articles', ArticleController::class);
});
```

Backend untuk artikel penulis sudah siap! Selanjutnya kita akan buat Frontend-nya.

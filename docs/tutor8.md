# Tutorial 8: Backend Editor (Editorial Workflow)

Fitur ini hanya boleh diakses oleh user dengan role `editor` atau `admin`.

## Teori Singkat
- **Middleware `role`**: Spatie permission menyediakan middleware untuk memblokir akses unauthorized.
- **Workflow State**: Mengubah status artikel dari 'submitted' menjadi 'approved', 'rejected', atau 'published'.

## Langkah 1: Editorial Controller
Buat controller baru: `php artisan make:controller EditorialController`

Isi logika untuk melihat daftar artikel yang masuk (submitted):

```php
public function index()
{
    // Hanya ambil yang statusnya 'submitted'
    $articles = Article::where('status', 'submitted')
        ->with(['user', 'category']) // Load relasi penulis
        ->latest()
        ->paginate(10);
        
    return Inertia::render('Editorial/Index', [
        'articles' => $articles
    ]);
}
```

## Langkah 2: Logika Review & Update Status
```php
public function updateStatus(Request $request, Article $article)
{
    // Validasi status yang dikirim
    $request->validate([
        'status' => 'required|in:approved,rejected,published',
    ]);

    $article->update(['status' => $request->status]);

    // Jika dipublish, set tanggal publish
    if ($request->status === 'published') {
        $article->update(['published_at' => now()]);
    }

    return redirect()->route('editorial.index');
}
```

## Langkah 3: Route dengan Proteksi Role
Di `routes/web.php`, bungkus route editorial dengan middleware role.

```php
Route::middleware(['auth', 'role:editor|admin'])->prefix('editorial')->group(function () {
    Route::get('/', [EditorialController::class, 'index'])->name('editorial.index');
    Route::get('/{article}', [EditorialController::class, 'show'])->name('editorial.show');
    Route::patch('/{article}/status', [EditorialController::class, 'updateStatus'])->name('editorial.status');
});
```
Dengan middleware `role:editor|admin`, author biasa tidak akan bisa mengakses URL ini (akan error 403 Forbidden).

## Langkah 4: Logika Komentar
Tambahkan juga method `storeComment` di controller untuk menyimpan feedback editor ke tabel `editorial_comments`.

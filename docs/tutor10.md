# Tutorial 10: Public View & Finishing

Selamat! Jika Anda mengikuti sampai sini, Anda sudah punya aplikasi backend yang kuat. Langkah terakhir adalah membuat halaman publik agar dunia bisa membaca berita Anda.

## Langkah 1: Public Controller
Buat controller: `php artisan make:controller PublicController`.

Controller ini sederhana, cuma menampilkan data artikel yang sudah `published`.

```php
public function index()
{
    // Ambil artikel public, urutkan terbaru
    $articles = Article::where('status', 'published')
        ->with(['user', 'category'])
        ->latest()
        ->get();
        
    // Return ke view 'Welcome' (Homepage)
    return Inertia::render('Welcome', [
        'articles' => $articles,
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
}

public function show($slug)
{
    // Cari artikel by slug
    $article = Article::where('slug', $slug)
        ->where('status', 'published') // Penting! Jangan tampilkan draft
        ->firstOrFail(); // 404 jika tidak ketemu
        
    return Inertia::render('Article/Show', [
        'article' => $article
    ]);
}
```

## Langkah 2: Homepage (`Welcome.jsx`)
Edit file `resources/js/Pages/Welcome.jsx`. Ini halaman depan default Laravel, kita ubah jadi portal berita.

Tampilkan grid artikel:
```jsx
export default function Welcome({ articles }) {
    return (
        <div className="container">
            <h1>HeadlineCore News</h1>
            
            <div className="grid">
                {articles.map(article => (
                    <Link href={route('public.show', article.slug)} key={article.id} className="card">
                        <img src={`/storage/${article.featured_image}`} />
                        <h2>{article.title}</h2>
                        <p>{article.excerpt}</p>
                    </Link>
                ))}
            </div>
        </div>
    );
}
```

## Langkah 3: Halaman Detail (`Article/Show.jsx`)
Buat file baru untuk baca artikel lengkap. `resources/js/Pages/Article/Show.jsx`.

```jsx
export default function Show({ article }) {
    return (
        <article className="max-w-3xl mx-auto">
            <img src={`/storage/${article.featured_image}`} className="w-full" />
            <h1 className="text-4xl font-bold">{article.title}</h1>
            <div className="meta">
                <span>By {article.user.name}</span> | <span>{article.category.name}</span>
            </div>
            
            <div className="content" dangerouslySetInnerHTML={{ __html: article.content }} />
        </article>
    );
}
```

## Langkah 4: Route Publik
Di `routes/web.php`, ganti route home default:

```php
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/read/{slug}', [PublicController::class, 'show'])->name('public.show');
```

## Selesai! 🎉
Anda telah berhasil membangun **HeadlineCore CMS** dari nol.

**Ceklist Akhir:**
- [x] Login sebagai Author -> Tulis Artikel -> Submit.
- [x] Login sebagai Editor -> Review Artikel -> Publish.
- [x] Logout -> Buka Homepage -> Artikel muncul.

Selamat mengembangkan lebih lanjut!

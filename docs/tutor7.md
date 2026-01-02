# Tutorial 7: Frontend Penulis (React & Inertia)

Kita akan membuat halaman Dashboard Penulis menggunakan React. Ini adalah View yang menerima data dari Controller tadi.

## Teori Singkat
- **Inertia Link**: Pengganti anchor tag `<a>` agar navigasi terasa instan tanpa reload browser.
- **useForm**: Hook Inertia untuk menangani form submission, error handling, dan progress upload secara otomatis.

## Langkah 1: Halaman Index (`Articles/Index.jsx`)
Buat file `resources/js/Pages/Articles/Index.jsx`. Halaman ini menampilkan tabel artikel.

Poin penting:
- Gunakan `AuthenticatedLayout` agar ada navbar dan user context.
- Terima props `articles` dari controller.
- Gunakan `.map()` untuk loop data artikel.

```jsx
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Link } from '@inertiajs/react';

export default function Index({ auth, articles }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            {/* ... Header & Layout HTML ... */}
            
            <Link href={route('articles.create')} className="btn-primary">
                Write New Article
            </Link>

            {/* Tabel List Artikel */}
            {articles.data.map((article) => (
                <div key={article.id}>
                    <h3>{article.title}</h3>
                    <span>Status: {article.status}</span>
                </div>
            ))}
        </AuthenticatedLayout>
    );
}
```

## Langkah 2: Form Buat Artikel (`Articles/Create.jsx`)
Buat file `resources/js/Pages/Articles/Create.jsx`.

Poin penting:
- Gunakan `useForm` untuk state: `title`, `category_id`, `content`, `image`, dll.
- Tombol "Save Draft" set status = `draft`.
- Tombol "Submit" set status = `submitted`.

```jsx
import { useForm } from '@inertiajs/react';

export default function Create({ auth, categories }) {
    const { data, setData, post, processing, errors } = useForm({
        title: '',
        category_id: '',
        content: '',
        status: 'draft',
        featured_image: null,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('articles.store'));
    };

    return (
        <form onSubmit={submit}>
            {/* Input Judul */}
            <input 
                value={data.title} 
                onChange={e => setData('title', e.target.value)} 
            />
            
            {/* Input File */}
            <input 
                type="file" 
                onChange={e => setData('featured_image', e.target.files[0])} 
            />

            {/* Tombol Aksi */}
            <button onClick={() => setData('status', 'draft')}>Save Draft</button>
            <button onClick={() => setData('status', 'submitted')}>Submit for Review</button>
        </form>
    );
}
```

Jangan lupa styling dengan Tailwind CSS agar cantik!

# Tutorial 9: Frontend Editor (Review Interface)

Halaman ini spesial untuk editor melakukan review, approve, atau reject artikel.

## Langkah 1: Dashboard Editor (`Editorial/Index.jsx`)
Mirip dengan dashboard penulis, tapi hanya menampilkan artikel orang lain yang butuh review.

Tombol aksi 'Review' akan mengarah ke detail artikel.

## Langkah 2: Halaman Review (`Editorial/Review.jsx`)
Halaman ini cukup kompleks karena menampilkan:
1. **Konten Artikel** (Title, Image, Body).
2. **Tombol Aksi** (Publish, Approve, Reject).
3. **Kolom Komentar**.

```jsx
export default function Review({ article, comments }) {
    // Fungsi update status
    const updateStatus = (status) => {
        if (confirm(`Set status to ${status}?`)) {
            router.patch(route('editorial.status', article.id), { status });
        }
    };

    return (
        <div>
            {/* Header Artikel */}
            <h1>{article.title}</h1>
            <img src={`/storage/${article.featured_image}`} />
            
            {/* Tombol Kontrol */}
            <div className="buttons">
                <button onClick={() => updateStatus('published')} className="bg-green-500">Publish</button>
                <button onClick={() => updateStatus('rejected')} className="bg-red-500">Reject</button>
            </div>

            {/* Isi Artikel */}
            <div dangerouslySetInnerHTML={{ __html: article.content }} />

            {/* Komentar Editor */}
            <div className="comments-section">
                {comments.map(c => (
                    <div key={c.id}>
                        <b>{c.user.name}</b>: {c.comment}
                    </div>
                ))}
            </div>
        </div>
    );
}
```

## Langkah 3: Modifikasi Navigasi (`AuthenticatedLayout.jsx`)
Agar menu "Editorial" hanya muncul untuk editor, kita perlu cek role user di navbar.

```jsx
// Di dalam layout
const user = usePage().props.auth.user;
const isEditor = user.roles.some(role => role.name === 'editor' || role.name === 'admin');

return (
    <nav>
        <Link href="/dashboard">Dashboard</Link>
        <Link href="/articles">My Articles</Link>
        
        {/* Render kondisional */}
        {isEditor && (
            <Link href="/editorial">Editorial Dashboard</Link>
        )}
    </nav>
)
```
Tips: Pastikan pass data `roles` user lewat `HandleInertiaRequests` middleware agar tersedia di `usePage().props`.

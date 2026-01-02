# Tutorial 4: Model & Relationship

Setelah database siap, kita perlu memberitahu Laravel bagaimana cara memanipulasi data tersebut lewat **Eloquent Model**.

## Teori Singkat
- **Eloquent**: ORM (Object-Relational Mapper) Laravel. Kita memanipulasi data database seperti objek PHP biasa.
- **Mass Assignment**: Kita perlu mendefinisikan `fillable` agar kolom aman untuk diisi secara massal.

## Langkah 1: Model User
Tambahkan trait `HasRoles` agar User bisa punya Role, dan relasi ke Articles.

Buka `app/Models/User.php`:
```php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // Tambahkan HasRoles

    // ...

    // Relasi: User punya banyak Artikel
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
```

## Langkah 2: Model Article
Buka `app/Models/Article.php`. Ini model paling kompleks.

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'content', 
        'excerpt', 'featured_image', 'status', 'published_at'
    ];

    // Artikel milik 1 User (Penulis)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Artikel masuk 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Artikel punya banyak Tag
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // Artikel punya banyak Komentar Editor
    public function comments()
    {
        return $this->hasMany(EditorialComment::class);
    }
}
```

## Langkah 3: Model Category, Tag, EditorialComment
Sisanya lebih sederhana.

`app/Models/Category.php`:
```php
class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];
}
```

`app/Models/Tag.php`:
```php
class Tag extends Model
{
    protected $fillable = ['name', 'slug'];
}
```

`app/Models/EditorialComment.php`:
```php
class EditorialComment extends Model
{
    protected $fillable = ['article_id', 'user_id', 'comment'];

    public function user() 
    {
        return $this->belongsTo(User::class);
    }
}
```

Sekarang aplikasi "mengerti" hubungan antar data kita. User bisa mengambil artikelnya dengan `$user->articles`, dan artikel tahu siapa penulisnya dengan `$article->user`.

# Tutorial 3: Perancangan Database

Aplikasi berita butuh tempat menyimpan artikel, kategori, dan komentar. Di Laravel, kita mendefinisikan struktur database menggunakan **Migration**.

## Teori Singkat
- **Migration**: Version control untuk database. Kita menulis kode PHP untuk membuat tabel, bukan SQL manual.
- **Relasi**:
  - `User` -> `Article` (One to Many): Satu user bisa nulis banyak artikel.
  - `Category` -> `Article` (One to Many): Satu kategori punya banyak artikel.
  - `Article` <-> `Tag` (Many to Many): Artikel bisa punya banyak tag, tag bisa nempel di banyak artikel.

## Langkah 1: Membuat Model & Migration
Jalankan perintah ini sekaligus untuk membuat Model dan file Migration-nya:

```bash
php artisan make:model Category -m
php artisan make:model Tag -m
php artisan make:model Article -m
php artisan make:model EditorialComment -m
php artisan make:migration create_article_tag_table
```

## Langkah 2: Edit File Migration
Buka file-file di folder `database/migrations/` dan sesuaikan isinya.

### Tabel Categories
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique(); // URL friendly name
    $table->text('description')->nullable();
    $table->timestamps();
});
```

### Tabel Tags
```php
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->timestamps();
});
```

### Tabel Articles
Perhatikan kolom `status` untuk workflow kita.
```php
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->string('slug')->unique();
    $table->longText('content');
    $table->text('excerpt')->nullable(); // Ringkasan
    $table->string('featured_image')->nullable();
    // Workflow status
    $table->enum('status', ['draft', 'submitted', 'in_review', 'approved', 'published', 'archived', 'rejected'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
});
```

### Tabel Editorial Comments (Feedback Editor)
```php
Schema::create('editorial_comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->text('comment');
    $table->timestamps();
});
```

### Tabel Pivot (Article + Tag)
```php
Schema::create('article_tag', function (Blueprint $table) {
    $table->id();
    $table->foreignId('article_id')->constrained()->onDelete('cascade');
    $table->foreignId('tag_id')->constrained()->onDelete('cascade');
    $table->unique(['article_id', 'tag_id']); // Mencegah duplikasi tag di 1 artikel
});
```

## Langkah 3: Jalankan Migrasi
Simpan perubahan ke database:
```bash
php artisan migrate
```
Sekarang database kita sudah siap menampung data CMS!

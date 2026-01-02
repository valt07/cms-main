# Tutorial 5: Seeding & Fake Data

Agar aplikasi mudah diuji, kita tidak perlu input data manual satu per satu. Kita akan menggunakan **Seeder** untuk membuat Role, User Default, dan Kategori awal.

## Teori Singkat
- **Seeder**: Kelas PHP untuk mengisi database dengan data awal.
- **Factory**: Generator data palsu (dummy data) untuk testing.

## Langkah 1: Role Seeder
Buat seeder untuk role: `php artisan make:seeder RoleSeeder`

Isi file `database/seeders/RoleSeeder.php`:

```php
use Spatie\Permission\Models\Role;
use App\Models\User;

public function run(): void
{
    // Reset cache permission
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    // Buat Role
    $roleAdmin = Role::create(['name' => 'admin']);
    $roleEditor = Role::create(['name' => 'editor']);
    $roleAuthor = Role::create(['name' => 'author']);

    // Buat User Admin
    $admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@headlinecore.test',
        'password' => Hash::make('password'),
    ]);
    $admin->assignRole($roleAdmin);

    // ... Buat juga untuk Editor dan Author dengan cara sama
}
```

## Langkah 2: Content Seeder
Buat seeder untuk konten: `php artisan make:seeder ContentSeeder`.

Isi file `database/seeders/ContentSeeder.php` untuk membuat kategori default:

```php
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

public function run(): void
{
    $categories = ['Technology', 'Business', 'Lifestyle'];
    foreach ($categories as $cat) {
        Category::firstOrCreate(
            ['slug' => Str::slug($cat)],
            ['name' => $cat, 'description' => "Articles about $cat"]
        );
    }
    
    // Lakukan hal sama untuk Tag
}
```

## Langkah 3: Database Seeder Utama
Panggil seeder-seeder tadi di `database/seeders/DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([
        RoleSeeder::class,
        ContentSeeder::class,
    ]);
}
```

## Langkah 4: Eksekusi
Jalankan perintah sakti ini untuk mereset DB dan mengisi data baru:

```bash
php artisan migrate:fresh --seed
```

Sekarang kita punya user Author (`author@headlinecore.test`) yang siap login!

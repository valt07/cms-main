<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Technology', 'Business', 'Lifestyle', 'Health', 'Science'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat, 'description' => "Articles about $cat"]
            );
        }

        $tags = ['Breaking News', 'Featured', 'Tutorial', 'Opinion', 'Report'];
        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['slug' => Str::slug($tag)],
                ['name' => $tag]
            );
        }

        // Create some articles
        Article::factory(10)->create()->each(function ($article) {
            $article->tags()->attach(\App\Models\Tag::inRandomOrder()->take(rand(1, 3))->pluck('id'));
        });
    }
}

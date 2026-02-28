<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(50)->create();
        Category::factory(10)->create();
        Post::factory(100)->create();
        Comment::factory(100)->create();
        Tag::factory(20)->create();
        $tags = Tag::all();
        Post::all()->each(function ($post) use ($tags) {
            $post->tags()->attach($tags->random(rand(1, 5))->pluck('id')->toArray());
        });
    }
}

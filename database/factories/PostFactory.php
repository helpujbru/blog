<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'title' => fake()->word(),
            'slug' => fake()->unique()->slug(),
            'extract' => fake()->sentence(),
            'body' => fake()->text(),
            'image_path' => fake()->imageUrl(),
            'is_published' => fake()->numberBetween(0, 1),
            'published_at' => fake()->date()
        ];
    }
}

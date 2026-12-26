<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => fake()->unique()->slug(4),
            'type' => fake()->randomElement([Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN]),
            'excerpt' => fake()->sentence(14),
            'body' => fake()->paragraphs(4, true),
            'image' => null,
            'is_published' => true,
            'published_at' => now()->subDays(random_int(0, 30)),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}

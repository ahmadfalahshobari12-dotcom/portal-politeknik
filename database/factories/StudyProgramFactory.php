<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $degree = fake()->randomElement(['D3', 'D4']);
        $name = $degree.' '.rtrim(fake()->unique()->sentence(3), '.');

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(3),
            'degree' => $degree,
            'description' => fake()->paragraph(),
            'duration' => fake()->randomElement(['6 Semester', '8 Semester']),
            'accreditation' => fake()->randomElement(['A', 'B', 'Baik Sekali']),
            'image' => null,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

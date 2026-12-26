<?php

namespace Database\Factories;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Internship>
 */
class InternshipFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(3), '.').' Intern';

        return [
            'partner_id' => Partner::factory()->active(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraphs(2, true),
            'requirements' => implode("\n", fake()->sentences(3)),
            'location' => fake()->city().', Indonesia',
            'work_mode' => fake()->randomElement([
                Internship::WORK_MODE_ONSITE,
                Internship::WORK_MODE_HYBRID,
                Internship::WORK_MODE_REMOTE,
            ]),
            'duration' => fake()->randomElement(['3 Bulan', '6 Bulan']),
            'deadline' => now()->addDays(random_int(14, 60))->toDateString(),
            'apply_url' => fake()->url(),
            'apply_email' => fake()->companyEmail(),
            'status' => Internship::STATUS_OPEN,
            'is_published' => true,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Internship::STATUS_OPEN,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Internship::STATUS_CLOSED,
        ]);
    }

    public function onsite(): static
    {
        return $this->state(fn (array $attributes) => [
            'work_mode' => Internship::WORK_MODE_ONSITE,
        ]);
    }

    public function hybrid(): static
    {
        return $this->state(fn (array $attributes) => [
            'work_mode' => Internship::WORK_MODE_HYBRID,
        ]);
    }

    public function remote(): static
    {
        return $this->state(fn (array $attributes) => [
            'work_mode' => Internship::WORK_MODE_REMOTE,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}

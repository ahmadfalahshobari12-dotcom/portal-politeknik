<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'sector' => fake()->randomElement([
                'Teknologi Informasi',
                'Perbankan',
                'Logistik',
                'Manufaktur',
                'Ekonomi Kreatif',
            ]),
            'cooperation_type' => fake()->randomElement([
                'MoU',
                'MoA',
                'Kerja Sama Magang',
            ]),
            'description' => fake()->paragraph(),
            'logo' => null,
            'website' => fake()->url(),
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

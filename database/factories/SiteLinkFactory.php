<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => rtrim(fake()->unique()->sentence(2), '.'),
            'url' => fake()->url(),
            'category' => fake()->randomElement([
                SiteLink::CATEGORY_SISTEM_INFORMASI,
                SiteLink::CATEGORY_KONTAK,
                SiteLink::CATEGORY_SOSIAL,
            ]),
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

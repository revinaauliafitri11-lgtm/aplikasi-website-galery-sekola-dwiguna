<?php

namespace Database\Factories;

use App\Enums\AlbumCategory;
use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'category' => fake()->randomElement(AlbumCategory::cases()),
            'description' => fake()->sentence(),
            'cover_path' => 'images/samples/school-'.fake()->numberBetween(1, 20).'.jpg',
            'event_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }
}

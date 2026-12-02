<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'title' => fake()->sentence(3),
            'caption' => fake()->optional()->sentence(),
            'path' => 'images/samples/school-'.fake()->numberBetween(1, 20).'.jpg',
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}

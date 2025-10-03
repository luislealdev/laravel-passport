<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genres = ['Action', 'Comedy', 'Drama', 'Horror', 'Romance', 'Sci-Fi', 'Thriller', 'Animation', 'Documentary'];
        
        return [
            'title' => $this->faker->sentence(3, false),
            'description' => $this->faker->paragraph(3),
            'director' => $this->faker->name(),
            'year' => $this->faker->numberBetween(1980, 2024),
            'genre' => $this->faker->randomElement($genres),
            'rating' => $this->faker->randomFloat(1, 1.0, 10.0),
            'duration' => $this->faker->numberBetween(80, 180),
            'poster_url' => $this->faker->imageUrl(300, 450, 'movies'),
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample movies
        Movie::create([
            'title' => 'The Shawshank Redemption',
            'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
            'director' => 'Frank Darabont',
            'year' => 1994,
            'genre' => 'Drama',
            'rating' => 9.3,
            'duration' => 142,
            'poster_url' => 'https://via.placeholder.com/300x450/000000/FFFFFF?text=Shawshank'
        ]);

        Movie::create([
            'title' => 'The Godfather',
            'description' => 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.',
            'director' => 'Francis Ford Coppola',
            'year' => 1972,
            'genre' => 'Drama',
            'rating' => 9.2,
            'duration' => 175,
            'poster_url' => 'https://via.placeholder.com/300x450/000000/FFFFFF?text=Godfather'
        ]);

        Movie::create([
            'title' => 'Pulp Fiction',
            'description' => 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.',
            'director' => 'Quentin Tarantino',
            'year' => 1994,
            'genre' => 'Crime',
            'rating' => 8.9,
            'duration' => 154,
            'poster_url' => 'https://via.placeholder.com/300x450/000000/FFFFFF?text=Pulp+Fiction'
        ]);

        // Create additional random movies
        Movie::factory(20)->create();
    }
}

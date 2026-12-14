<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    /**
     * Mendefinisikan state default untuk data Film.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = array_keys(Film::STATUS_OPTIONS);

        return [
            'id_film' => 'FLM-'.str_pad((string) fake()->unique()->numberBetween(100, 999), 3, '0', STR_PAD_LEFT),
            'gambar' => 'films/sample-poster.png',
            'judul' => fake()->sentence(3),
            'genre' => fake()->randomElement(Film::GENRE_OPTIONS),
            'sutradara' => fake()->name(),
            'tahun_rilis' => fake()->numberBetween(2020, 2026),
            'status_tayang' => fake()->randomElement($statuses),
            'deskripsi' => fake()->paragraph(3),
        ];
    }
}

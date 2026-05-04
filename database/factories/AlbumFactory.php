<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    protected $model = Album::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->words(2, true));

        return [
            'user_id' => User::factory(),
            'nama_album' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(4),
            'deskripsi' => fake()->sentence(10),
        ];
    }
}

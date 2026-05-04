<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    protected $model = Photo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'album_id' => null,
            'judul_foto' => fake()->words(3, true),
            'deskripsi_foto' => fake()->sentence(12),
            'nama_file' => fake()->uuid().'.jpg',
            'tanggal_upload' => now(),
        ];
    }
}

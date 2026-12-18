<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    /**
    * "Cetakan" satu data game palsu.
    */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),

            'nama_game' => fake()->randomElement([
                'Grand Theft Auto VI',
                'Minecraft',
                'Pragmata',
                'Red Dead Redemption 2',
                'Stardew Valley'
            ]),

            'developer' => fake()->company(),

            'publisher' => fake()->company(),

            'tahun_rilis' => fake()->numberBetween(2000, 2025),

            'platform' => fake()->randomElement([
                'PC',
                'Mobile',
                'Console'
            ]),

            'deskripsi' => fake()->sentence(),

            'harga' => fake()->numberBetween(50000, 1000000),

            'cover' => null,
        ];
    }
}

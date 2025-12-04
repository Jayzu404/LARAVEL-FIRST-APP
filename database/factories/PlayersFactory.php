<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Dojo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Players>
 */
class PlayersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'player_id' => fake()->numberBetween(100000000, 999999999),
            'ign' => fake()->userName(),
            'level' => fake()->numberBetween(20, 130),
            'current_rank' => 'Mythical Honor',
            'highest_rank' => 'Mythical Immortal',
            'dojo_id' => Dojo::inRandomOrder()->first()->id,
        ];
    }
}

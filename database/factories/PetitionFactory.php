<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Petition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Petition>
 */
class PetitionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->word,
            'category' => $this->faker->text(50),
            'description' => $this->faker->text(200),
            'author_id' => Author::factory(),
            'signees' => $this->faker->numberBetween(0, 1000000),
        ];
    }
}

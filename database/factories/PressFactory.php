<?php

namespace Database\Factories;

use App\Models\Press;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Press>
 */
class PressFactory extends Factory
{
    protected $model = Press::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'is_active' => true,
            'notes' => null,
        ];
    }
}

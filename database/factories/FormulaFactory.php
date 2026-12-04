<?php

namespace Database\Factories;

use App\Models\Formula;
use App\Models\FormulaItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formula>
 */
class FormulaFactory extends Factory
{
    protected $model = Formula::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => null,
            'is_active' => true,
        ];
    }

    public function withItems(int $count = 3): static
    {
        return $this->has(
            FormulaItem::factory()->count($count),
            'items',
        );
    }
}

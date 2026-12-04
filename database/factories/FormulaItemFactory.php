<?php

namespace Database\Factories;

use App\Models\Formula;
use App\Models\FormulaItem;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FormulaItem>
 */
class FormulaItemFactory extends Factory
{
    protected $model = FormulaItem::class;

    public function definition(): array
    {
        return [
            'formula_id' => Formula::factory(),
            'material_id' => Material::factory(),
            'quantity' => fake()->randomFloat(3, 1, 100),
        ];
    }
}

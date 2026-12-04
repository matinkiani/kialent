<?php

namespace Database\Factories;

use App\Enums\MaterialUnit;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'unit' => MaterialUnit::Kilogram,
            'is_active' => true,
            'notes' => null,
        ];
    }
}

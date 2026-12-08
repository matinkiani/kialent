<?php

namespace Database\Factories;

use App\Enums\BackPlatePadType;
use App\Enums\BackPlateProductionMethod;
use App\Enums\BackPlateThickness;
use App\Models\BackPlate;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BackPlate>
 */
class BackPlateFactory extends Factory
{
    protected $model = BackPlate::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'pad_type' => BackPlatePadType::Simple,
            'has_special_shim_notch' => false,
            'thickness' => BackPlateThickness::Four,
            'production_method' => BackPlateProductionMethod::Press,
            'is_active' => true,
            'low_stock_threshold' => 0,
            'unit_weight_grams' => fake()->randomFloat(2, 100, 500),
            'notes' => null,
        ];
    }
}

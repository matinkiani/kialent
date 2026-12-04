<?php

namespace Database\Factories;

use App\Enums\MaterialTransactionType;
use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaterialTransaction>
 */
class MaterialTransactionFactory extends Factory
{
    protected $model = MaterialTransaction::class;

    public function definition(): array
    {
        return [
            'material_id' => Material::factory(),
            'type' => MaterialTransactionType::In,
            'quantity' => fake()->randomFloat(3, 1, 100),
            'occurred_at' => now()->toDateString(),
            'mix_id' => null,
            'reason' => null,
            'notes' => null,
        ];
    }

    public function incoming(): static
    {
        return $this->state(fn (): array => ['type' => MaterialTransactionType::In]);
    }

    public function outgoing(): static
    {
        return $this->state(fn (): array => ['type' => MaterialTransactionType::Out]);
    }
}

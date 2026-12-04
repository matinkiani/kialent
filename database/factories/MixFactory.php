<?php

namespace Database\Factories;

use App\Models\MaterialTransaction;
use App\Models\Mix;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mix>
 */
class MixFactory extends Factory
{
    protected $model = Mix::class;

    public function definition(): array
    {
        return [
            'mixed_at' => now()->toDateString(),
            'operator_name' => fake()->name(),
            'notes' => null,
        ];
    }

    public function withItems(int $count = 3): static
    {
        return $this->has(
            MaterialTransaction::factory()->count($count)->outgoing(),
            'transactions',
        );
    }
}

<?php

namespace Database\Factories;

use App\Enums\BackPlateMovementType;
use App\Enums\BackPlateTransactionType;
use App\Models\BackPlate;
use App\Models\BackPlateTransaction;
use App\Models\Order;
use App\Models\Press;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BackPlateTransaction>
 */
class BackPlateTransactionFactory extends Factory
{
    protected $model = BackPlateTransaction::class;

    public function definition(): array
    {
        return [
            'back_plate_id' => BackPlate::factory(),
            'type' => BackPlateTransactionType::In,
            'quantity' => fake()->numberBetween(1, 100),
            'total_weight_kg' => null,
            'occurred_at' => now()->toDateString(),
            'reason' => BackPlateMovementType::Purchase,
            'order_id' => null,
            'press_id' => null,
            'operator_id' => null,
            'notes' => null,
        ];
    }

    public function incoming(): static
    {
        return $this->state(fn (): array => [
            'type' => BackPlateTransactionType::In,
            'reason' => BackPlateMovementType::Purchase,
            'order_id' => null,
            'press_id' => null,
            'operator_id' => null,
        ]);
    }

    public function outgoing(): static
    {
        return $this->state(fn (): array => [
            'type' => BackPlateTransactionType::Out,
            'reason' => BackPlateMovementType::OrderOut,
            'order_id' => Order::factory(),
            'press_id' => Press::factory(),
            'operator_id' => User::factory()->afterCreating(
                fn (User $user) => $user->assignRole(User::PRESS_OPERATOR_ROLE),
            ),
        ]);
    }
}

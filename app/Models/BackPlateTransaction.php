<?php

namespace App\Models;

use App\Enums\BackPlateMovementType;
use App\Enums\BackPlateTransactionType;
use Database\Factories\BackPlateTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property int $back_plate_id
 * @property BackPlateTransactionType|null $type
 * @property int $quantity
 * @property string|null $total_weight_kg
 * @property Carbon $occurred_at
 * @property BackPlateMovementType|null $reason
 * @property int|null $order_id
 * @property int|null $press_id
 * @property int|null $operator_id
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read BackPlate $backPlate
 * @property-read Order|null $order
 * @property-read Press|null $press
 * @property-read User|null $operator
 */
#[Fillable(['back_plate_id', 'type', 'quantity', 'total_weight_kg', 'occurred_at', 'reason', 'order_id', 'press_id', 'operator_id', 'notes'])]
class BackPlateTransaction extends Model
{
    /** @use HasFactory<BackPlateTransactionFactory> */
    use HasFactory, LogsActivity;

    protected function casts(): array
    {
        return [
            'back_plate_id' => 'integer',
            'type' => BackPlateTransactionType::class,
            'quantity' => 'integer',
            'total_weight_kg' => 'decimal:3',
            'occurred_at' => 'date',
            'reason' => BackPlateMovementType::class,
            'order_id' => 'integer',
            'press_id' => 'integer',
            'operator_id' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<BackPlate, $this>
     */
    public function backPlate(): BelongsTo
    {
        return $this->belongsTo(BackPlate::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Press, $this>
     */
    public function press(): BelongsTo
    {
        return $this->belongsTo(Press::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    protected static function booted(): void
    {
        static::saving(function (BackPlateTransaction $transaction): void {
            if ($transaction->type === null) {
                $transaction->type = BackPlateTransactionType::In;
            }

            $reason = $transaction->reason;

            if (! $reason instanceof BackPlateMovementType) {
                return;
            }

            $direction = $reason->direction();

            if ($direction !== null) {
                $transaction->type = $direction;
            }

            if (
                $direction === BackPlateTransactionType::In
                || $reason === BackPlateMovementType::SmallOut
                || $reason === BackPlateMovementType::Adjustment
            ) {
                $transaction->order_id = null;
                $transaction->press_id = null;
                $transaction->operator_id = null;
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
}

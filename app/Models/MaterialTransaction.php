<?php

namespace App\Models;

use App\Enums\MaterialTransactionType;
use Database\Factories\MaterialTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property int $material_id
 * @property MaterialTransactionType $type
 * @property string $quantity
 * @property Carbon $occurred_at
 * @property int|null $mix_id
 * @property string|null $reason
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Material $material
 * @property-read Mix|null $mix
 */
#[Fillable(['material_id', 'type', 'quantity', 'occurred_at', 'mix_id', 'reason', 'notes'])]
class MaterialTransaction extends Model
{
    /** @use HasFactory<MaterialTransactionFactory> */
    use HasFactory, LogsActivity;

    protected function casts(): array
    {
        return [
            'material_id' => 'integer',
            'type' => MaterialTransactionType::class,
            'quantity' => 'decimal:3',
            'occurred_at' => 'date',
            'mix_id' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Material, $this>
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * @return BelongsTo<Mix, $this>
     */
    public function mix(): BelongsTo
    {
        return $this->belongsTo(Mix::class);
    }

    public function isManual(): bool
    {
        return $this->mix_id === null;
    }

    protected static function booted(): void
    {
        static::creating(function (MaterialTransaction $transaction): void {
            if ($transaction->mix_id === null) {
                return;
            }

            $transaction->type = MaterialTransactionType::Out;

            if (blank($transaction->occurred_at)) {
                $transaction->occurred_at = Mix::query()
                    ->whereKey($transaction->mix_id)
                    ->value('mixed_at') ?? now();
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

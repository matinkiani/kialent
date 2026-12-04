<?php

namespace App\Models;

use Database\Factories\MixFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property Carbon $mixed_at
 * @property string|null $operator_name
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read int|null $transactions_count
 * @property-read string|null $transactions_sum_quantity
 */
#[Fillable(['mixed_at', 'operator_name', 'notes'])]
class Mix extends Model
{
    /** @use HasFactory<MixFactory> */
    use HasFactory, LogsActivity;

    protected function casts(): array
    {
        return [
            'mixed_at' => 'date',
        ];
    }

    /**
     * @return HasMany<MaterialTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(MaterialTransaction::class);
    }

    protected static function booted(): void
    {
        static::updated(function (Mix $mix): void {
            if ($mix->wasChanged('mixed_at')) {
                $mix->transactions()->update(['occurred_at' => $mix->mixed_at]);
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

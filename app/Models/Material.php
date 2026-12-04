<?php

namespace App\Models;

use App\Enums\MaterialTransactionType;
use App\Enums\MaterialUnit;
use Database\Factories\MaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property string $name
 * @property MaterialUnit $unit
 * @property bool $is_active
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read int|null $transactions_count
 * @property-read string|null $in_quantity
 * @property-read string|null $out_quantity
 */
#[Fillable(['name', 'unit', 'is_active', 'notes'])]
class Material extends Model
{
    /** @use HasFactory<MaterialFactory> */
    use HasFactory, LogsActivity;

    protected $attributes = [
        'unit' => 'kg',
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'unit' => MaterialUnit::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<MaterialTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(MaterialTransaction::class);
    }

    public function currentStock(): float
    {
        $inQuantity = (float) $this->transactions()
            ->where('type', MaterialTransactionType::In->value)
            ->sum('quantity');

        $outQuantity = (float) $this->transactions()
            ->where('type', MaterialTransactionType::Out->value)
            ->sum('quantity');

        return $inQuantity - $outQuantity;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
}

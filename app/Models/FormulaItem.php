<?php

namespace App\Models;

use Database\Factories\FormulaItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property int $formula_id
 * @property int $material_id
 * @property string $quantity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Formula $formula
 * @property-read Material $material
 */
#[Fillable(['formula_id', 'material_id', 'quantity'])]
class FormulaItem extends Model
{
    /** @use HasFactory<FormulaItemFactory> */
    use HasFactory, LogsActivity;

    protected function casts(): array
    {
        return [
            'formula_id' => 'integer',
            'material_id' => 'integer',
            'quantity' => 'decimal:3',
        ];
    }

    /**
     * @return BelongsTo<Formula, $this>
     */
    public function formula(): BelongsTo
    {
        return $this->belongsTo(Formula::class);
    }

    /**
     * @return BelongsTo<Material, $this>
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
}

<?php

namespace App\Models;

use App\Enums\BackPlatePadType;
use App\Enums\BackPlateProductionMethod;
use App\Enums\BackPlateThickness;
use App\Enums\BackPlateTransactionType;
use Database\Factories\BackPlateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property int $product_id
 * @property BackPlatePadType $pad_type
 * @property bool $has_special_shim_notch
 * @property BackPlateThickness $thickness
 * @property BackPlateProductionMethod $production_method
 * @property bool $is_active
 * @property int $low_stock_threshold
 * @property string|null $unit_weight_grams
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Product $product
 * @property-read int|null $transactions_count
 * @property-read string|null $in_quantity
 * @property-read string|null $out_quantity
 * @property-read string $display_name
 */
#[Fillable(['product_id', 'pad_type', 'has_special_shim_notch', 'thickness', 'production_method', 'is_active', 'low_stock_threshold', 'unit_weight_grams', 'notes'])]
class BackPlate extends Model
{
    /** @use HasFactory<BackPlateFactory> */
    use HasFactory, LogsActivity;

    protected $attributes = [
        'has_special_shim_notch' => false,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'pad_type' => BackPlatePadType::class,
            'has_special_shim_notch' => 'boolean',
            'thickness' => BackPlateThickness::class,
            'production_method' => BackPlateProductionMethod::class,
            'is_active' => 'boolean',
            'low_stock_threshold' => 'integer',
            'unit_weight_grams' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return HasMany<BackPlateTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(BackPlateTransaction::class);
    }

    public function currentStock(): int
    {
        $inQuantity = (int) $this->transactions()
            ->where('type', BackPlateTransactionType::In->value)
            ->sum('quantity');

        $outQuantity = (int) $this->transactions()
            ->where('type', BackPlateTransactionType::Out->value)
            ->sum('quantity');

        return $inQuantity - $outQuantity;
    }

    public function getDisplayNameAttribute(): string
    {
        $product = $this->product;

        $productLabel = trim(($product->technical_code ? $product->technical_code.' ' : '').$product->name);

        return collect([
            $productLabel,
            $this->pad_type->getLabel(),
            $this->has_special_shim_notch ? 'نک شیم' : null,
            $this->thickness->getLabel(),
            $this->production_method->getLabel(),
        ])->filter()->implode(' - ');
    }

    public function isLowStock(): bool
    {
        return $this->low_stock_threshold > 0
            && $this->currentStock() <= $this->low_stock_threshold;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
}

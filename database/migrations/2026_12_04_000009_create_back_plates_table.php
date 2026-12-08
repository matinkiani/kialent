<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('back_plates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->index()->constrained()->restrictOnDelete();
            $table->string('pad_type');
            $table->boolean('has_special_shim_notch')->default(false);
            $table->string('thickness');
            $table->string('production_method');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['product_id', 'pad_type', 'has_special_shim_notch', 'thickness', 'production_method'],
                'back_plates_variant_unique',
            );
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('back_plates');
    }
};

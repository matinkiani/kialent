<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formula_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formula_id')->index()->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->index()->constrained()->restrictOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->timestamps();

            $table->index(['formula_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formula_items');
    }
};

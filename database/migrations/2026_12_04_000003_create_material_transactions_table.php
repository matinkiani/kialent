<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->index()->constrained()->restrictOnDelete();
            $table->string('type');
            $table->decimal('quantity', 12, 3);
            $table->date('occurred_at');
            $table->foreignId('mix_id')->nullable()->index()->constrained()->cascadeOnDelete();
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['material_id', 'occurred_at']);
            $table->index('type');
            $table->index('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_transactions');
    }
};

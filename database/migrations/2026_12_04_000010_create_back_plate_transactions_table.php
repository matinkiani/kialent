<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('back_plate_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('back_plate_id')->index()->constrained()->restrictOnDelete();
            $table->string('type');
            $table->unsignedInteger('quantity');
            $table->date('occurred_at');
            $table->string('reason')->nullable();
            $table->foreignId('order_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->foreignId('press_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['back_plate_id', 'occurred_at']);
            $table->index('type');
            $table->index('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('back_plate_transactions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mixes', function (Blueprint $table) {
            $table->id();
            $table->date('mixed_at');
            $table->string('operator_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('mixed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mixes');
    }
};

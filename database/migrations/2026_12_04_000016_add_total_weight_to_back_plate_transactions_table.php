<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('back_plate_transactions', function (Blueprint $table) {
            $table->decimal('total_weight_kg', 10, 3)
                ->nullable()
                ->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('back_plate_transactions', function (Blueprint $table) {
            $table->dropColumn('total_weight_kg');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('back_plates', function (Blueprint $table) {
            $table->decimal('unit_weight_grams', 8, 2)
                ->nullable()
                ->after('low_stock_threshold');
        });
    }

    public function down(): void
    {
        Schema::table('back_plates', function (Blueprint $table) {
            $table->dropColumn('unit_weight_grams');
        });
    }
};

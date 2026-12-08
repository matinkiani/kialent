<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('back_plate_transactions')
            ->where('reason', 'recycled')
            ->update(['reason' => 'scrap_in']);

        DB::table('back_plate_transactions')
            ->where('type', 'out')
            ->whereNull('reason')
            ->update(['reason' => 'order_out']);
    }

    public function down(): void
    {
        DB::table('back_plate_transactions')
            ->where('reason', 'scrap_in')
            ->update(['reason' => 'recycled']);

        DB::table('back_plate_transactions')
            ->where('reason', 'order_out')
            ->update(['reason' => null]);
    }
};

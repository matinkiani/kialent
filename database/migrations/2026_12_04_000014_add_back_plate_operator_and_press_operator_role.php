<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('back_plate_transactions', function (Blueprint $table) {
            $table->foreignId('operator_id')
                ->nullable()
                ->after('press_id')
                ->index()
                ->constrained('users')
                ->nullOnDelete();
        });

        Role::firstOrCreate([
            'name' => User::PRESS_OPERATOR_ROLE,
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::table('back_plate_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('operator_id');
        });

        Role::where('name', User::PRESS_OPERATOR_ROLE)
            ->where('guard_name', 'web')
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};

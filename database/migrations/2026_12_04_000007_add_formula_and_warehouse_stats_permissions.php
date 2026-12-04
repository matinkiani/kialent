<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private array $formulaAbilities = [
        'ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny',
        'Restore', 'ForceDelete', 'ForceDeleteAny', 'RestoreAny',
        'Replicate', 'Reorder',
    ];

    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->formulaAbilities as $ability) {
            Permission::firstOrCreate([
                'name' => "{$ability}:Formula",
                'guard_name' => 'web',
            ]);
        }

        Permission::firstOrCreate([
            'name' => 'View:WarehouseStats',
            'guard_name' => 'web',
        ]);
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->formulaAbilities as $ability) {
            Permission::where('name', "{$ability}:Formula")
                ->where('guard_name', 'web')
                ->delete();
        }

        Permission::where('name', 'View:WarehouseStats')
            ->where('guard_name', 'web')
            ->delete();
    }
};

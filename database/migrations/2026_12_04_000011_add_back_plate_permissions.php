<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private array $resources = ['BackPlate', 'BackPlateTransaction', 'Press'];

    /**
     * @var array<int, string>
     */
    private array $abilities = [
        'ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny',
        'Restore', 'ForceDelete', 'ForceDeleteAny', 'RestoreAny',
        'Replicate', 'Reorder',
    ];

    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->resources as $resource) {
            foreach ($this->abilities as $ability) {
                Permission::firstOrCreate([
                    'name' => "{$ability}:{$resource}",
                    'guard_name' => 'web',
                ]);
            }
        }
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->resources as $resource) {
            foreach ($this->abilities as $ability) {
                Permission::where('name', "{$ability}:{$resource}")
                    ->where('guard_name', 'web')
                    ->delete();
            }
        }
    }
};

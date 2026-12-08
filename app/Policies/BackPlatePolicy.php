<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BackPlate;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class BackPlatePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:BackPlate');
    }

    public function view(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('View:BackPlate');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:BackPlate');
    }

    public function update(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('Update:BackPlate');
    }

    public function delete(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('Delete:BackPlate');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:BackPlate');
    }

    public function restore(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('Restore:BackPlate');
    }

    public function forceDelete(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('ForceDelete:BackPlate');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:BackPlate');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:BackPlate');
    }

    public function replicate(AuthUser $authUser, BackPlate $backPlate): bool
    {
        return $authUser->can('Replicate:BackPlate');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:BackPlate');
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BackPlateTransaction;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class BackPlateTransactionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:BackPlateTransaction');
    }

    public function view(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('View:BackPlateTransaction');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:BackPlateTransaction');
    }

    public function update(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('Update:BackPlateTransaction');
    }

    public function delete(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('Delete:BackPlateTransaction');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:BackPlateTransaction');
    }

    public function restore(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('Restore:BackPlateTransaction');
    }

    public function forceDelete(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('ForceDelete:BackPlateTransaction');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:BackPlateTransaction');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:BackPlateTransaction');
    }

    public function replicate(AuthUser $authUser, BackPlateTransaction $backPlateTransaction): bool
    {
        return $authUser->can('Replicate:BackPlateTransaction');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:BackPlateTransaction');
    }
}

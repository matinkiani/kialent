<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Press;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PressPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Press');
    }

    public function view(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('View:Press');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Press');
    }

    public function update(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('Update:Press');
    }

    public function delete(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('Delete:Press');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Press');
    }

    public function restore(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('Restore:Press');
    }

    public function forceDelete(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('ForceDelete:Press');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Press');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Press');
    }

    public function replicate(AuthUser $authUser, Press $press): bool
    {
        return $authUser->can('Replicate:Press');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Press');
    }
}

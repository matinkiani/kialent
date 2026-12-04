<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Mix;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class MixPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Mix');
    }

    public function view(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('View:Mix');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Mix');
    }

    public function update(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('Update:Mix');
    }

    public function delete(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('Delete:Mix');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Mix');
    }

    public function restore(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('Restore:Mix');
    }

    public function forceDelete(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('ForceDelete:Mix');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Mix');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Mix');
    }

    public function replicate(AuthUser $authUser, Mix $mix): bool
    {
        return $authUser->can('Replicate:Mix');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Mix');
    }
}

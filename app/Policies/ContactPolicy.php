<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContactPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $authUser): bool
    {
        return $authUser->can('ViewAny:Contact');
    }

    public function view(User $authUser, Contact $contact): bool
    {
        return $authUser->can('View:Contact');
    }

    public function create(User $authUser): bool
    {
        return $authUser->can('Create:Contact');
    }

    public function update(User $authUser, Contact $contact): bool
    {
        return $authUser->can('Update:Contact');
    }

    public function delete(User $authUser, Contact $contact): bool
    {
        return $authUser->can('Delete:Contact');
    }

    public function deleteAny(User $authUser): bool
    {
        return $authUser->can('DeleteAny:Contact');
    }

    public function restore(User $authUser, Contact $contact): bool
    {
        return $authUser->can('Restore:Contact');
    }

    public function forceDelete(User $authUser, Contact $contact): bool
    {
        return $authUser->can('ForceDelete:Contact');
    }

    public function forceDeleteAny(User $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Contact');
    }

    public function restoreAny(User $authUser): bool
    {
        return $authUser->can('RestoreAny:Contact');
    }

    public function replicate(User $authUser, Contact $contact): bool
    {
        return $authUser->can('Replicate:Contact');
    }

    public function reorder(User $authUser): bool
    {
        return $authUser->can('Reorder:Contact');
    }
}

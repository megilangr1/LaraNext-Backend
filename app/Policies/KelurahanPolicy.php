<?php

namespace App\Policies;

use App\Models\Kelurahan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KelurahanPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole(['MeGGi'])) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function view(User $user, Kelurahan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function update(User $user, Kelurahan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function delete(User $user, Kelurahan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function restore(User $user, Kelurahan $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, Kelurahan $model): bool
    {
        return false;
    }
}

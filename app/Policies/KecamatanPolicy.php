<?php

namespace App\Policies;

use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KecamatanPolicy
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

    public function view(User $user, Kecamatan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function update(User $user, Kecamatan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function delete(User $user, Kecamatan $model): bool
    {
        return $user->hasAnyRole(['Administrator']);
    }

    public function restore(User $user, Kecamatan $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, Kecamatan $model): bool
    {
        return false;
    }
}

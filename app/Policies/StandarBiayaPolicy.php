<?php

namespace App\Policies;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Auth\Access\HandlesAuthorization;

class StandarBiayaPolicy
{
    use HandlesAuthorization;

    public function view(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function update(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function delete(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }
}
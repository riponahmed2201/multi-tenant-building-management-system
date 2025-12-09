<?php

namespace App\Policies;

use App\Models\Flat;
use App\Models\User;

class FlatPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return true;
        }
        return null;
    }

    public function view(User $user, Flat $flat): bool
    {
        return $user->id === $flat->building->owner_id || $user->id === $flat->tenant_id;
    }

    public function update(User $user, Flat $flat): bool
    {
        return $user->id === $flat->building->owner_id;
    }

    public function delete(User $user, Flat $flat): bool
    {
        return $user->id === $flat->building->owner_id;
    }
}

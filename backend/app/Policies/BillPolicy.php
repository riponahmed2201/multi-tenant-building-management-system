<?php

namespace App\Policies;

use App\Models\Bill;
use App\Models\User;

class BillPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return true;
        }
        return null;
    }

    public function view(User $user, Bill $bill): bool
    {
        return $user->id === $bill->flat->building->owner_id || ($user->id === $bill->flat->tenant_id);
    }

    public function update(User $user, Bill $bill): bool
    {
        return $user->id === $bill->flat->building->owner_id;
    }

    public function delete(User $user, Bill $bill): bool
    {
        return $user->id === $bill->flat->building->owner_id;
    }
}

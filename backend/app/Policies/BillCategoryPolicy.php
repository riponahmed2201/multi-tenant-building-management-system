<?php

namespace App\Policies;

use App\Models\BillCategory;
use App\Models\User;

class BillCategoryPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return true;
        }
        return null;
    }

    public function view(User $user, BillCategory $billCategory): bool
    {
        return $user->id === $billCategory->owner_id;
    }

    public function update(User $user, BillCategory $billCategory): bool
    {
        return $user->id === $billCategory->owner_id;
    }

    public function delete(User $user, BillCategory $billCategory): bool
    {
        return $user->id === $billCategory->owner_id;
    }
}

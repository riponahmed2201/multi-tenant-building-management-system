<?php

namespace App\Services;

use App\Models\BillCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BillCategoryService
{
    public function getAll(User $user)
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return BillCategory::all();
        }
        return BillCategory::where('owner_id', $user->id)->get();
    }

    public function create(User $user, array $data)
    {
        return $user->billCategories()->create([
             'name' => $data['name'],
             'owner_id' => $user->id
        ]);
    }

    public function update(BillCategory $billCategory, array $data)
    {
        $billCategory->update($data);
        return $billCategory;
    }

    public function delete(BillCategory $billCategory)
    {
        $billCategory->delete();
        return true;
    }
}

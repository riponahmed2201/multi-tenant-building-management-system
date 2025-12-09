<?php

namespace App\Services;

use App\Models\Building;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BuildingService
{
    public function getAll(User $user)
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return Building::all();
        }
        return $user->buildings;
    }

    public function create(User $user, array $data)
    {
        return $user->buildings()->create($data);
    }

    public function update(Building $building, array $data)
    {
        $building->update($data);
        return $building;
    }

    public function delete(Building $building)
    {
        $building->delete();
        return true;
    }
}

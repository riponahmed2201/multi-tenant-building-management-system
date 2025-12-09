<?php

namespace App\Services;

use App\Models\Flat;
use App\Models\Building;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FlatService
{
    public function getAll(User $user)
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return Flat::with('building', 'tenant')->get();
        }
        if ($user->role === \App\Enums\UserRole::Tenant) {
             return Flat::where('tenant_id', $user->id)->with('building')->get();
        }
        return $user->flats()->with('building', 'tenant')->get();
    }

    public function create(User $user, array $data)
    {
        $building = Building::findOrFail($data['building_id']);
        
        if ($user->role !== \App\Enums\UserRole::Admin && $building->owner_id !== $user->id) {
            throw new \Exception('Unauthorized building', 403);
        }

        return Flat::create($data);
    }

    public function update(Flat $flat, array $data)
    {
        $flat->update($data);
        return $flat;
    }

    public function delete(Flat $flat)
    {
        $flat->delete();
        return true;
    }
}

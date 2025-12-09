<?php

namespace App\Services;

use App\Models\User;
use App\Models\Building;
use App\Models\Flat;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminService
{
    public function createOwner(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => \App\Enums\UserRole::Owner,
        ]);
    }

    public function getAllOwners()
    {
        return User::where('role', \App\Enums\UserRole::Owner)->get();
    }

    public function createTenant(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => \App\Enums\UserRole::Tenant,
        ]);
    }

    public function assignTenant(int $buildingId, array $data)
    {
        $tenant = User::where('email', $data['email'])->where('role', \App\Enums\UserRole::Tenant)->first();
        if (!$tenant) {
            throw new \Exception('Tenant not found', 404);
        }

        $flat = Flat::where('id', $data['flat_id'])->where('building_id', $buildingId)->first();
        if (!$flat) {
            throw new \Exception('Flat not found in this building', 404);
        }

        $flat->tenant_id = $tenant->id;
        $flat->save();

        $building = Building::find($buildingId);
        $tenant->owner_id = $building->owner_id;
        $tenant->save();

        return true;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Building;
use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Create a House Owner
    public function storeOwner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $owner = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'owner',
        ]);

        return response()->json($owner, 201);
    }

    // List House Owners
    public function indexOwners()
    {
        return response()->json(User::where('role', 'owner')->get());
    }

    // Create a Tenant (Standalone)
    public function storeTenant(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $tenant = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'tenant',
        ]);

        return response()->json($tenant, 201);
    }

    // Assign Tenant to a Building (Flat)
    // Requirement: "Assign tenants to a House Owner’s building"
    // We assume this means putting a tenant into a specific flat.
    public function assignTenant(Request $request, Building $building)
    {
        $validated = $request->validate([
            'email' => 'required|email', // Identify tenant by email
            'flat_id' => 'required|exists:flats,id',
        ]);

        // Find tenant
        $tenant = User::where('email', $validated['email'])->where('role', 'tenant')->firstOrFail();
        
        // Find flat and ensure it belongs to the building
        $flat = Flat::where('id', $validated['flat_id'])->where('building_id', $building->id)->firstOrFail();

        // Assign
        $flat->tenant_id = $tenant->id;
        $flat->save();

        // Also link tenant to owner?
        // "Each House Owner can access ... tenants"
        $tenant->owner_id = $building->owner_id;
        $tenant->save();

        return response()->json(['message' => 'Tenant assigned successfully']);
    }
}

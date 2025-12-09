<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FlatController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return Flat::with('building', 'tenant')->get();
        }
        if ($user->role === 'tenant') {
             // Tenant sees their own flat(s)
             return Flat::where('tenant_id', $user->id)->with('building')->get();
        }
        // Owner logic: Return flats belonging to owner's buildings
        // We can use HasManyThrough relationship defined in User model
        return $user->flats()->with('building', 'tenant')->get();
    }

    public function store(Request $request)
    {
        // Only owner can create flat? Or admin?
        // If owner creates, must use their own building.
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'number' => 'required|string',
            'tenant_id' => 'nullable|exists:users,id'
        ]);

        $building = Building::findOrFail($validated['building_id']);
        
        // Check if user owns the building (unless admin)
        if (Auth::user()->role !== 'admin' && $building->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized building'], 403);
        }

        $flat = Flat::create($validated);
        return response()->json($flat, 201);
    }

    public function show(Flat $flat)
    {
        $this->authorize('view', $flat);
        return $flat->load('building', 'tenant');
    }

    public function update(Request $request, Flat $flat)
    {
        $this->authorize('update', $flat);

        $validated = $request->validate([
            'number' => 'string',
            'tenant_id' => 'nullable|exists:users,id'
        ]);

        $flat->update($validated);
        return response()->json($flat);
    }

    public function destroy(Flat $flat)
    {
        $this->authorize('delete', $flat);
        $flat->delete();
        return response()->noContent();
    }
}

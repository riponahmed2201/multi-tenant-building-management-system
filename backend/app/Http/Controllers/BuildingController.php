<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BuildingController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return Building::all();
        }
        return $user->buildings;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
        ]);

        $building = Auth::user()->buildings()->create($validated);
        return response()->json($building, 201);
    }

    public function show(Building $building)
    {
        $this->authorize('view', $building);
        return $building;
    }

    public function update(Request $request, Building $building)
    {
        $this->authorize('update', $building);
        
        $validated = $request->validate([
            'name' => 'string',
            'address' => 'string',
        ]);
        
        $building->update($validated);
        return response()->json($building);
    }

    public function destroy(Building $building)
    {
        $this->authorize('delete', $building);
        $building->delete();
        return response()->noContent();
    }
}

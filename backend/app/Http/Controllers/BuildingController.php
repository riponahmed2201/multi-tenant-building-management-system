<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\BuildingService;
use App\Http\Requests\Building\StoreBuildingRequest;
use App\Http\Requests\Building\UpdateBuildingRequest;

class BuildingController extends Controller
{
    use AuthorizesRequests;

    protected $buildingService;

    public function __construct(BuildingService $buildingService)
    {
        $this->buildingService = $buildingService;
    }

    public function index()
    {
        return \App\Http\Resources\BuildingResource::collection($this->buildingService->getAll(Auth::user()));
    }

    public function store(StoreBuildingRequest $request)
    {
        $building = $this->buildingService->create(Auth::user(), $request->validated());
        return new \App\Http\Resources\BuildingResource($building);
    }

    public function show(Building $building)
    {
        $this->authorize('view', $building);
        return new \App\Http\Resources\BuildingResource($building);
    }

    public function update(UpdateBuildingRequest $request, Building $building)
    {
        $this->authorize('update', $building);
        
        $updatedBuilding = $this->buildingService->update($building, $request->validated());
        return new \App\Http\Resources\BuildingResource($updatedBuilding);
    }

    public function destroy(Building $building)
    {
        $this->authorize('delete', $building);
        $this->buildingService->delete($building);
        return response()->noContent();
    }
}

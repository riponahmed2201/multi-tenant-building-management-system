<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\FlatService;
use App\Http\Requests\Flat\StoreFlatRequest;
use App\Http\Requests\Flat\UpdateFlatRequest;

class FlatController extends Controller
{
    use AuthorizesRequests;

    protected $flatService;

    public function __construct(FlatService $flatService)
    {
        $this->flatService = $flatService;
    }

    public function index()
    {
        return \App\Http\Resources\FlatResource::collection($this->flatService->getAll(Auth::user()));
    }

    public function store(StoreFlatRequest $request)
    {
        $flat = $this->flatService->create(Auth::user(), $request->validated());
        return new \App\Http\Resources\FlatResource($flat);
    }

    public function show(Flat $flat)
    {
        $this->authorize('view', $flat);
        return new \App\Http\Resources\FlatResource($flat->load('building', 'tenant'));
    }

    public function update(UpdateFlatRequest $request, Flat $flat)
    {
        $this->authorize('update', $flat);

        $updatedFlat = $this->flatService->update($flat, $request->validated());
        return new \App\Http\Resources\FlatResource($updatedFlat);
    }

    public function destroy(Flat $flat)
    {
        $this->authorize('delete', $flat);
        $this->flatService->delete($flat);
        return response()->noContent();
    }
}

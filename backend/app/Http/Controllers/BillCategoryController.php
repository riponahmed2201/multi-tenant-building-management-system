<?php

namespace App\Http\Controllers;

use App\Models\BillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\BillCategoryService;
use App\Http\Requests\BillCategory\StoreBillCategoryRequest;

class BillCategoryController extends Controller
{
    use AuthorizesRequests;

    protected $billCategoryService;

    public function __construct(BillCategoryService $billCategoryService)
    {
        $this->billCategoryService = $billCategoryService;
    }

    public function index()
    {
        return \App\Http\Resources\BillCategoryResource::collection($this->billCategoryService->getAll(Auth::user()));
    }

    public function store(StoreBillCategoryRequest $request)
    {
        $category = $this->billCategoryService->create(Auth::user(), $request->validated());
        return new \App\Http\Resources\BillCategoryResource($category);
    }

    public function show(BillCategory $billCategory)
    {
        $this->authorize('view', $billCategory);
        return new \App\Http\Resources\BillCategoryResource($billCategory);
    }

    public function update(Request $request, BillCategory $billCategory)
    {
        $this->authorize('update', $billCategory);
        $updatedCategory = $this->billCategoryService->update($billCategory, $request->only('name'));
        return new \App\Http\Resources\BillCategoryResource($updatedCategory);
    }

    public function destroy(BillCategory $billCategory)
    {
        $this->authorize('delete', $billCategory);
        $this->billCategoryService->delete($billCategory);
        return response()->noContent();
    }
}

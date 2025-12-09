<?php

namespace App\Http\Controllers;

use App\Models\BillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BillCategoryController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return BillCategory::all();
        }
        return BillCategory::where('owner_id', $user->id)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
        ]);

        $category = Auth::user()->billCategories()->create([ // Need relationship on User 'billCategories' OR just create manually
             'name' => $validated['name'],
             'owner_id' => Auth::id()
        ]);
        
        return response()->json($category, 201);
    }

    public function show(BillCategory $billCategory)
    {
        $this->authorize('view', $billCategory);
        return $billCategory;
    }

    public function update(Request $request, BillCategory $billCategory)
    {
        $this->authorize('update', $billCategory);
        $billCategory->update($request->only('name'));
        return response()->json($billCategory);
    }

    public function destroy(BillCategory $billCategory)
    {
        $this->authorize('delete', $billCategory);
        $billCategory->delete();
        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Jobs\SendBillCreatedEmail;
use App\Jobs\SendBillPaidEmail;

class BillController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return Bill::all();
        }
        if ($user->role === 'tenant') {
             // Tenant sees bills for their flat(s)
             // Assuming User has 'flat' relationship or we query manually
             $flatId = $user->flat ? $user->flat->id : null;
             if (!$flatId) return [];
             return Bill::where('flat_id', $flatId)->with('category', 'flat')->get();
        }
        // Owner sees all bills for their flats
        // HasManyThrough User->bills (if defined) or via flats
        // We'll use the 'flats' relationship to get IDs
        $flatIds = $user->flats()->pluck('id');
        return Bill::whereIn('flat_id', $flatIds)->with('category', 'flat')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'bill_category_id' => 'required|exists:bill_categories,id',
            'amount' => 'required|numeric',
            'month' => 'required|string',
            'year' => 'required|integer',
            'status' => 'in:pending,paid'
        ]);

        $flat = Flat::findOrFail($validated['flat_id']);
        
        // Authorization: Ensure owner owns the flat
        // (Assuming admin can create any bill, or restrict to owner)
        if (Auth::user()->role !== 'admin' && $flat->building->owner_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized flat'], 403);
        }

        $bill = Bill::create($validated);

        // Send Email
        dispatch(new SendBillCreatedEmail($bill));

        return response()->json($bill, 201);
    }

    public function show(Bill $bill)
    {
        $this->authorize('view', $bill);
        return $bill;
    }

    public function update(Request $request, Bill $bill)
    {
        $this->authorize('update', $bill);

        $validated = $request->validate([
            'amount' => 'numeric',
            'status' => 'in:pending,paid'
        ]);

        $oldStatus = $bill->status;
        $bill->update($validated);
        $newStatus = $bill->status;

        if ($oldStatus !== 'paid' && $newStatus === 'paid') {
            dispatch(new SendBillPaidEmail($bill));
        }

        return response()->json($bill);
    }

    public function destroy(Bill $bill)
    {
        $this->authorize('delete', $bill);
        $bill->delete();
        return response()->noContent();
    }
}

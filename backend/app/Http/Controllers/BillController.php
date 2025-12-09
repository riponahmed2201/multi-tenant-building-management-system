<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\BillService;
use App\Http\Requests\Bill\StoreBillRequest;
use App\Http\Requests\Bill\UpdateBillRequest;

class BillController extends Controller
{
    use AuthorizesRequests;

    protected $billService;

    public function __construct(BillService $billService)
    {
        $this->billService = $billService;
    }

    public function index()
    {
        try {
            return $this->billService->getAll(Auth::user());
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreBillRequest $request)
    {
        $bill = $this->billService->create(Auth::user(), $request->validated());

        return new \App\Http\Resources\BillResource($bill);
    }

    public function show(Bill $bill)
    {
        $this->authorize('view', $bill);
        return new \App\Http\Resources\BillResource($bill);
    }

    public function update(UpdateBillRequest $request, Bill $bill)
    {
        $this->authorize('update', $bill);

        $updatedBill = $this->billService->update($bill, $request->validated());

        return new \App\Http\Resources\BillResource($updatedBill);
    }

    public function destroy(Bill $bill)
    {
        try {
            $this->authorize('delete', $bill);
            $this->billService->delete($bill);
            return response()->noContent();
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }
}

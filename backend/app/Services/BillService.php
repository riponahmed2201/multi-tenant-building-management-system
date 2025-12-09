<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Flat;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendBillCreatedEmail;
use App\Jobs\SendBillPaidEmail;

class BillService
{
    public function getAll(User $user)
    {
        if ($user->role === \App\Enums\UserRole::Admin) {
            return Bill::all();
        }
        if ($user->role === \App\Enums\UserRole::Tenant) {
             $flatId = $user->flat ? $user->flat->id : null;
             if (!$flatId) return [];
             return Bill::where('flat_id', $flatId)->with('category', 'flat')->get();
        }
        $flatIds = $user->flats()->pluck('id');
        return Bill::whereIn('flat_id', $flatIds)->with('category', 'flat')->get();
    }

    public function create(User $user, array $data)
    {
        $flat = Flat::findOrFail($data['flat_id']);
        
        if ($user->role !== \App\Enums\UserRole::Admin && $flat->building->owner_id !== $user->id) {
            throw new \Exception('Unauthorized flat', 403);
        }

        $bill = Bill::create($data);

        dispatch(new SendBillCreatedEmail($bill));

        return $bill;
    }

    public function update(Bill $bill, array $data)
    {
        $oldStatus = $bill->status;
        $bill->update($data);
        $newStatus = $bill->status;

        if ($oldStatus !== \App\Enums\BillStatus::Paid && $newStatus === \App\Enums\BillStatus::Paid) {
            dispatch(new SendBillPaidEmail($bill));
        }

        return $bill;
    }

    public function delete(Bill $bill)
    {
        $bill->delete();
        return true;
    }
}

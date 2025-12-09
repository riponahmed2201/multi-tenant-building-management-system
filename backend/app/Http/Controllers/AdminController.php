<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;
use App\Services\AdminService;
use App\Http\Requests\Admin\StoreOwnerRequest;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Http\Requests\Admin\AssignTenantRequest;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function storeOwner(StoreOwnerRequest $request)
    {
        $owner = $this->adminService->createOwner($request->validated());
        return new \App\Http\Resources\UserResource($owner);
    }

    public function indexOwners()
    {
        return \App\Http\Resources\UserResource::collection($this->adminService->getAllOwners());
    }

    public function storeTenant(StoreTenantRequest $request)
    {
        $tenant = $this->adminService->createTenant($request->validated());
        return new \App\Http\Resources\UserResource($tenant);
    }

    public function assignTenant(AssignTenantRequest $request, Building $building)
    {
        $this->adminService->assignTenant($building->id, $request->validated());

        return response()->json(['message' => 'Tenant assigned successfully']);
    }
}

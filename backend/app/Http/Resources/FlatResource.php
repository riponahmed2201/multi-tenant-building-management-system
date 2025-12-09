<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'building_id' => $this->building_id,
            'tenant_id' => $this->tenant_id,
            'building' => new BuildingResource($this->whenLoaded('building')),
            'tenant' => new UserResource($this->whenLoaded('tenant')),
            'created_at' => $this->created_at,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'month' => $this->month,
            'year' => $this->year,
            'status' => $this->status,
            'flat_id' => $this->flat_id,
            'bill_category_id' => $this->bill_category_id,
            'flat' => new FlatResource($this->whenLoaded('flat')),
            'category' => $this->whenLoaded('category'), // Simple usage or create BillCategoryResource
            'created_at' => $this->created_at,
        ];
    }
}

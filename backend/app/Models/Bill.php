<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = ['flat_id', 'bill_category_id', 'amount', 'month', 'year', 'status'];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\BillStatus::class,
        ];
    }

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }

    public function category()
    {
        return $this->belongsTo(BillCategory::class, 'bill_category_id');
    }
}

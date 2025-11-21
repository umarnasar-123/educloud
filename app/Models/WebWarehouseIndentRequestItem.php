<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebWarehouseIndentRequestItem extends Model
{
    use HasFactory;

    public function product()
    {
        return $this->belongsTo(WarehouseAddProduct::class,'product_id','id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseAddProduct extends Model
{
    use HasFactory;

    protected $guarded =[];

    public function category()
    {
        return $this->belongsTo(WebWarehouseProductCategory::class,'category_id','id');
    }

    public function units()
    {
        return $this->belongsTo(WebWarehouseProductUnits::class,'unit','id');
    }

    public function sub_category()
    {
        return $this->belongsTo(WebWarehouseProductSubCategory::class,'sub_category_id','id');
    }

    public function stock()
    {
        return $this->hasMany(WebWarehouseAddProductStock::class,'product_id','id');
    }
}

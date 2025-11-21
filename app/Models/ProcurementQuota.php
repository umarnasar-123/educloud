<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcurementQuota extends Model
{
    protected  $primaryKey = 'id';
    protected $table = "WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS";
    protected $fillable = ['id','dept_id','product_id', 'allowed_qty', 'status'];
    public $timestamps = false;

}

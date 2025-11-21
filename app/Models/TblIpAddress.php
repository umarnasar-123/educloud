<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblIpAddress extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table="TBL_IP_ADDRESSES";
}

<?php

namespace App\Models\StudentCenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalanceLimitPermission extends Model
{
    use HasFactory;
    protected $table='Student_Transport_Fee';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','offer_type','allow_reason','allow_date','entry_user'];
}

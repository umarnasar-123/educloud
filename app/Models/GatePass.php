<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatePass extends Model
{
    use HasFactory;
    protected $table="GATEPASS";
    public $incrementing = true ;
    protected $fillable=['ID','NAME','CNIC','MOBILE_NO','DEPARTMENT_NAME','VEHICLE_NO','TIME_IN'
        ,'TIME_OUT','PURP_OF_VISIT','ENTRY_DATE','CNIC_IMAGE','VEHICLE_IMAGE'];
//    protected $guarded = [];
    protected $primaryKey = "gatepass_id";
}

<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalPatientTreatment extends Model
{
    use HasFactory;

    public $timestamps = false;
//    protected $primaryKey = 'patient_id';
    public $incrementing = false;
    protected $fillable = ['patient_id', 'patient_visit_id','transaction_id','transaction_date','treatment_id','narration',
'department_id','doctor_id','entry_date','entry_user','rate_type','qty','amount','discount','paid','status',
        'status_change_by','return_amount','cancel_reason','remaining_balance'];
}

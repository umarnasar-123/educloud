<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalPatientVisit extends Model
{
    use HasFactory;
    protected $primaryKey = "patient_visit_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['patient_visit_id','patient_id','visit_date','visit_type','rate_type','diagnosis','department_id',
        'doctor_id','shift','time','patient_health_history','medicine_used','entry_date','entry_user','discharge_advice',
'discharge_date','discharge_by'];
}

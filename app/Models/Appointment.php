<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use DB;
class Appointment extends Model
{
    use HasFactory;

    protected $table='UMS_DENTAL_APPOINTMENTS';
    protected $guarded = ['id'];

    protected $fillable = ['full_name','father_name','phone_no','alt_phone_no','tel_phone_no',
        'patient_id','status','age','gender','department_id','doctor_id','treatment_id','appointment_date','time_from',
        'time_to','created_by','updated_by','created_at','updated_at'];

    public function employees()
    {
        return $this->belongsTo(Employee::class, 'doctor_id', 'emp_id');
    }


}

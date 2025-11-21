<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalPatient extends Model
{
    use HasFactory;
    protected $table='Hospital_patients';
    protected $primaryKey = "patient_id";
    protected $fillable = ['patient_id','old_no','name','fname','gender','nic_no','dob','cell_no','phone_no','email','address',
    'blood_group','entry_date','entry_user','remarks','diagnosis','department_id','doctor_id','shift','time','rate_type'];
    public $timestamps = false;
    public $incrementing = true;
}

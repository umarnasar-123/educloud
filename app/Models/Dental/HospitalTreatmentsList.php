<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalTreatmentsList extends Model
{
    use HasFactory;
    protected $table='hospital_treatments_list';
    protected $primaryKey = 'treatment_id';
public $timestamps = false;
public $incrementing = true;
    protected $fillable = ['treatment_id','treatment_name','fast_track_rate','executive_rate','regular_rate'];
}

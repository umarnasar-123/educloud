<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HopistalTreatmentsList extends Model
{
    use HasFactory;
    protected $table='HospitalTreatmentsList';
    protected $primaryKey = "treatment_id";
    protected $fillable = ['treatment_id','EXECUTIVE_RATE','TREATMENT_NAME','FAST_TRACK_RATE','REGULAR_RATE'];
}

<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionInquiryProgram extends Model
{
    use HasFactory;
    protected $table='admission_inquiry_programs';
    public $incrementing=False;
    public $timestamps=False;
    protected $fillable=['faculty_id','program_id','project_id','offer_type'];
}

<?php

namespace App\Models\Examination;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\False_;

class StudentsExamsWithheld extends Model
{
    use HasFactory;
    protected $table='STUDENTS_EXAMS_WITHHELD';
    public $timestamps=False;
    public $incrementing=False;
    protected $fillable=['student_id','offer_type','entry_date','entry_user','reason','offer_no'];
}

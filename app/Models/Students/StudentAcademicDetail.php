<?php

namespace App\Models\Students;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAcademicDetail extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'student_academic_detail';

    protected $fillable = [
        'student_id',
        'sno',
        'institute',
        'eligibility_id',
        'exam_rollno',
        'passing_year',
        'obtained_marks',
        'total_marks',
        'gpa',
        'specialization',
        'board',
        'entry_user',
        'annual_supply',
        'status'
    ];

}

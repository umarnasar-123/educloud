<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStudentAttendance extends Model
{
    use HasFactory;
    protected $fillable = ['id','std_id','attendance_date','attendance'];
}

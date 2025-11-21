<?php

namespace App\Models\Examination;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamtimetableHeader extends Model
{
    use HasFactory;
    protected  $table='examtimetable_header';
    public  $incrementing= False;
    public  $timestamps = False;
    protected $fillable=['exam_id','exam_type','project_id','faculty_id','offer_ids
','no_of_sessions','total_seats','entry_user','offer_type','status_for_student','include_lab_courses
','entry_date','mid_final'];}

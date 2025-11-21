<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquiryAcademicDetail extends Model
{
    use HasFactory;
    protected $table='inquiry_academic_detail';
    //    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_email','sno','qualification_id','sub_id','obtained_marks','total_marks','cgpa'
,'board_university','passing_year','result_status'];
}

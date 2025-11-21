<?php

namespace App\Models\Examination;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionalExamType extends Model
{
    use HasFactory;
    protected $primaryKey = "sessional_exam_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['sno','sessional_exam_id','exam_title','total_marks'];
}

<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStudentMark extends Model
{
    use HasFactory;
    protected $fillable = ['id','std_id','exam_date','marks','grades'];
}

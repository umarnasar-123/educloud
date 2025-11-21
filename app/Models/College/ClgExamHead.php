<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgExamHead extends Model
{
    use HasFactory;
    protected $fillable = ['id','exam_name','class_id','program_id'];
}

<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgExamMark extends Model
{
    use HasFactory;
    protected $fillable = ['id','marks','sub_id','exam_id'];
}

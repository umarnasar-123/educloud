<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgExamReport extends Model
{
    use HasFactory;
    protected $fillable = ['id','std_id','mark_id','obtained_marks','std_percent','std_grade'];
}

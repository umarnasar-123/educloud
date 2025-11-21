<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgSubjHead extends Model
{
    use HasFactory;
    protected $fillable = ['id','sub_name','class_id','program_id'];
}

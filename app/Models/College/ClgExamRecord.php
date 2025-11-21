<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgExamRecord extends Model
{
    use HasFactory;
    protected $fillable = ['id','std_id','mark_id','obta'];
}

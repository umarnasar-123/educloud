<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStdSibling extends Model
{
    use HasFactory;
    protected $fillable = ['std_id','name','dob','class'];
}

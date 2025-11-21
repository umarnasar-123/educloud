<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaculityAccessibleToUser extends Model
{
    use HasFactory;


    protected $guarded = [];

    protected $table = 'faculty_accessible_to_user';
}

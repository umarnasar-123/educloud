<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SacampusempWise extends Model
{
    use HasFactory;
    protected $table = 'sacampusemp_wise';
    protected $guarded = [];
    protected $casts = [
        'project_ids' => 'array', // ← auto convert JSON to PHP array
        'faculty_ids' => 'array', // ← auto convert JSON to PHP array
        'program_ids' => 'array', // ← auto convert JSON to PHP array

    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeesTiming extends Model
{
    use HasFactory;
    protected $table ="EMPLOYEES_TIMINGS";
    protected $primaryKey = "sno";
    public $timestamps = false;
    protected $guarded = [];

}

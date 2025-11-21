<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $table='Departments';
    protected $primaryKey = "depparment_id";
    protected $fillable = ['depparment_id','department_name','department_short_name','faculty_id','institute_id','sno',
'enable_flag','created_by','created_date','updated_by','updated_date','department_short_code'];
    public $timestamps = false;
    public $incrementing = true;
}

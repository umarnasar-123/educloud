<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;

    protected  $primaryKey = 'department_id';

    public function employess()
    {
        return $this->hasMany(Employee::class, 'dept_id', 'id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculties::class, 'faculty_id', 'faculty_id');
    }

    public function institute()
    {
        return $this->belongsTo(FaculityInstitute::class, 'institute_id', 'institute_id');
    }
}

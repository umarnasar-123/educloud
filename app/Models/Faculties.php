<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculties extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false;

    protected $primaryKey = 'faculty_id';

    public function programs()
    {
        return $this->hasMany(Program::class, 'faculty_id','faculty_id');
    }

    public function department()
    {
        return $this->hasMany(Department::class, 'faculty_id','faculty_id');
    }

    public function institutes()
    {
        return $this->hasMany(FaculityInstitute::class, 'faculty_id','faculty_id');
    }
}

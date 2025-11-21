<?php

namespace App\Models;

use App\Http\Controllers\Academia\Departments\DepartmentsController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;

class   Employee extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasRoles;

    protected $primaryKey = "emp_id";

    public $timestamps = false;

    // Rest omitted for brevity

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    protected $guarded = [];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function web_access()
    {
        return $this->belongsTo(Employee::class, 'web_access', 'web_access');
    }

    public function designation()
    {
        return $this->belongsTo(EmpDesignation::class, 'designation_id', 'designation_id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculties::class, 'faculty_id', 'faculty_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function hod()
    {
        return $this->belongsTo(self::class, 'hod');
    }

    public function getAuthPassword()
    {
        return $this->web_password;
    }

    public function roless()
    {
        return $this->belongsTo(Employee::class, 'model_id', 'emp_id');
    }

    public function emp_permission()
    {
        return $this->hasMany(ModelHasPermission::class, 'emp_id', 'emp_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'projects_accessible_to_user', 'emp_id', 'project_id');
    }

    public function faculities()
    {
        return $this->belongsToMany(Faculties::class, 'faculty_accessible_to_user', 'emp_id', 'faculty_id');
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'dept_accessible_to_user', 'department_id', 'department_id');
    }


    public function single_department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }


    public function single_faculty()
    {
        return $this->belongsTo(Faculties::class, 'faculty_id', 'faculty_id');
    }
}

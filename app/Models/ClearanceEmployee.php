<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClearanceEmployee extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function clearance_questions() {

        return $this->belongsTo(ClearanceQuestion::class,'id','clearance_id');
        
    }

    public function clearance_hierarchy() {

        return $this->hasMany(ClearanceHierarchy::class,'emp_id','emp_id');
        
    }

    public function designation()
    {
        return $this->belongsTo(EmpDesignation::class,'designation_id','designation_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function departments()
    {
        return $this->belongsTo(Department::class,'department_id','department_id');
    }

    public function faculities()
    {
        return $this->belongsTo(Faculties::class,'faculty_id','faculty_id');
    }
}

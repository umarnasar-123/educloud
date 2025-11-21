<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resignation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function employees() {
        
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }
    
    public function head_employees() {
        
        return $this->belongsTo(Employee::class,'level_id','emp_id');
    }

    public function levels_employees() {
        
        return $this->belongsTo(LeaveHierarchy::class,'emp_id','emp_id');
    }
}

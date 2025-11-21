<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClearanceHierarchy extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function employees()  {
        
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function employees_to()  {
        
        return $this->belongsTo(Employee::class,'level_id','emp_id');
    }

    public function emp_clearance()  {
        
        return $this->belongsTo(ClearanceEmployee::class,'emp_id','emp_id');
    }
}

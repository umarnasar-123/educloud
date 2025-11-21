<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebWarehouseIndentRequest extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(WebWarehouseIndentRequestItem::class,'indent_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class,'emp_id','emp_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class,'dept_id','department_id');
    }
}

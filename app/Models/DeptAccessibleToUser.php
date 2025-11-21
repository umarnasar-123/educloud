<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeptAccessibleToUser extends Model
{
    use HasFactory;

    protected $table = 'dept_accessible_to_user';
    protected $guarded = [];

    public function department()
    {
        return $this->belongsTo(Department::class,'department_id','department_id');
    }

}

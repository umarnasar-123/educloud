<?php

namespace App\Models\College;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStudent extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function parent_info()
    {
        return $this->belongsTo(ClgStdParentInfo::class,'std_id','id');
    }

    public function std_types()
    {
        return $this->belongsTo(ClgStdType::class,'std_type','id');
    }
    public function std_class()
    {
        return $this->belongsTo(ClgClass::class,'id','class');
    }
    public function program()
    {
        return $this->belongsTo(ClgProgram::class,'program_id','id');
    }
}

<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStdType extends Model
{
    use HasFactory;
    protected $fillable = ['id','name','percentage'];
    public function student()
    {
        return $this->hasMany(ClgStudent::class,'std_type','id');
    }

}

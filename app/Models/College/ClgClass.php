<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgClass extends Model
{
    use HasFactory;
    protected $fillable = ['id','name'];
    public function student()
    {
        return $this->hasMany(ClgStudent::class,'class','id');
    }
}

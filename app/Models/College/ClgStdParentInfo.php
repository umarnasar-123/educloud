<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStdParentInfo extends Model
{
    use HasFactory;

    protected $fillable = ['std_id','name','occupation','qualification','address','phone','tel_res','tel_office','email','type'];
    public function clg_stdudent()
    {
        return $this->hasMany(ClgStudent::class ,'std_id','id' );
    }
}

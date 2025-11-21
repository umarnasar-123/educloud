<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgProgram extends Model
{
    use HasFactory;
    protected $fillable = ['id','name'];
    public function student()
    {
        return $this->belongsTo(ClgProgram::class,'program_id','id');
    }
}

<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgFeeStructure extends Model
{
    use HasFactory;
    protected $fillable = ['program_id','name','class','amount'];

    public function student_fees()
    {
        return $this->hasMany(ClgStudentFee::class,'id','fee_id');
    }
}

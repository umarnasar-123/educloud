<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStudentFee extends Model
{
    use HasFactory;
    protected $fillable = ['std_id','month','fee_id','amount','total_amount','voucher_no'];

    public function fee_types()
    {
        return $this->belongsTo(ClgFeeStructure::class,'fee_id','id');
    }
}



<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgStudentOutstanding extends Model
{
    use HasFactory;
    protected $fillable = ['std_id','TOTAL_OUTSTANDING','RECEIVE_OUTSTANDING','STATUS','FEE_HEAD_ID','BALANCE_AMOUNT','NARRATION','MONTH','voucher_no'];
}

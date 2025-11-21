<?php

namespace App\Models\StudentCenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentHostelFee extends Model
{
    use HasFactory;
    protected $table='STUDENT_HOSTEL_FEE';
    public $incrementing=false;
    public $timestamps=false;
    protected $fillable=['student_id','semester_id','for_month','installment_no','month','detail_account_id','amount'
        ,'entry_date','entry_user','update_date','update_user','transaction_id','remarks'];
}

<?php

namespace App\Models\StudentCenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSemesterFee extends Model
{
    use HasFactory;
    protected $table='student_semester_fee';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','semester_id','installment_no','month','detail_account_id','amount','transaction_date'
        ,'entry_date','entry_user','update_date','update_user','transaction_id_gl','posted_flag','transaction_id','status'];
}

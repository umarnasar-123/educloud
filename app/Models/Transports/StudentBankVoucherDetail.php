<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentBankVoucherDetail extends Model
{
    use HasFactory;
    protected $table='Student_Bank_Voucher_Detail';
//    protected $primaryKey = "transport_station_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['student_id','project_id','bank_id','entry_date','issue_date','due_date','voucher_no',
'sno','detail_account_id','amount','status','class_code_id','general_remarks','entry_user','ledger_type',
'payment_method','instrument_no','instrument_bank','faculty_id','department_id','student_email'];
}

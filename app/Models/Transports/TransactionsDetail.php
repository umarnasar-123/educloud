<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionsDetail extends Model
{
    use HasFactory;
    protected $table='transactions_detail';
//    protected $primaryKey = "detail_account_id";
    public $incrementing =false;
    public $timestamps = false;
    protected $fillable = ['transaction_id','sno','detail_account_id','detail_narration','cheque_no','faculty_id',
'department_id','student_id','semester_id','emp_id','dr','cr','pay_to','cheque_date','bank_clr_date','tax_status',
'quantity','item_id','period_name','status','entered_dr','entered_cr','accounted_dr','accounted_cr','invoice_date','invoice_no',
'recon_status','recon_date','party_id','creation_date','created_by','last_update_login','last_update_date','last_updated_by',
'pay_type','delivery_date','je_line_num','tax_amount','withholding_tax_id','withholding_psid','withholding_cpr','withholding_bank',
'withholding_cheque_no','withholding_payment_date','withholding_city','export_flag'];
}

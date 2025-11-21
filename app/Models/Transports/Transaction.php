<?php

namespace App\Models\Transports;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    public $incrementing =false;
    protected $primaryKey = "transaction_id";
    public $timestamps = false;
    protected $fillable=['project_id','transaction_id','transaction_date','voucher_type','manual_voucher_no',
'entry_user','entry_date','update_date','update_user','entry_time','transaction_narration','ledger_type',
'voucher_type_sno','emp_id','student_id','sms_sent','email_sent','issued_voucher_no','invoice_no','invoice_date',
'ref_transaction_id','je_code','period_name','currency_code','status','creation_date','created_by','last_update_login',
'last_update_date','last_updated_by','exchange_rate','export_flag'];
}

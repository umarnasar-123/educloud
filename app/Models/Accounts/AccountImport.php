<?php

namespace App\Models\Accounts;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountImport extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'EMP_ID',
        'PROJECT_ID',
        'TRANSACTION_ID',
        'TRANSACTION_DATE',
        'VOUCHER_TYPE',
        'INVOICE_NO',
        'INVOICE_DATE',
        'VOUCHER_TYPE_SNO',
        'ISSUED_VOUCHER_NO',
        'CREATED_BY',
        'CREATION_DATE',
        'EXPORT_FLAG',

    ];



    /*protected $table = 'test_transactions';
    public $timestamps = false;

    protected $fillable = [
        'PROJECT_ID',
        'TRANSACTION_ID',
        'TRANSACTION_DATE',
        'VOUCHER_TYPE',
        'MANUAL_VOUCHER_NO',
        'ENTRY_USER',
        'ENTRY_DATE',
        'UPDATE_DATE',
        'UPDATE_USER',
        'ENTRY_TIME',
        'TRANSACTION_NARRATION',
        'LEDGER_TYPE',
        'VOUCHER_TYPE_SNO',
        'EMP_ID',
        'STUDENT_ID',
        'SMS_SENT',
        'EMAIL_SENT',
        'ISSUED_VOUCHER_NO',
        'INVOICE_NO',
        'INVOICE_DATE',
        'REF_TRANSACTION_ID',
        'JE_CODE',
        'PERIOD_NAME',
        'CURRENCY_CODE',
        'STATUS',
        'CREATION_DATE',
        'CREATED_BY',
        'LAST_UPDATE_LOGIN',
        'LAST_UPDATE_DATE',
        'LAST_UPDATED_BY',
        'EXCHANGE_RATE',
    ];*/
}

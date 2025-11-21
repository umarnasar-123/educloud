<?php

namespace App\Models\Accounts;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionsDetailsImport extends Model
{
    use HasFactory;

    protected $table = 'transactions_detail';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'TRANSACTION_ID',
        'DETAIL_ACCOUNT_ID',
        'DETAIL_NARRATION',
        'FACULTY_ID',
        'DEPARTMENT_ID',
        'DR',
        'CR',
        'PAY_TO',
        'WITHHOLDING_TAX_ID',
        'CREATED_BY',
        'CREATION_DATE',
        'EXPORT_FLAG',
        'SNO'
    ];


    /*protected $fillable = [
        'TRANSACTION_ID',
        'SNO',
        'DETAIL_ACCOUNT_ID',
        'DETAIL_NARRATION',
        'CHEQUE_NO',
        'FACULTY_ID',
        'DEPARTMENT_ID',
        'STUDENT_ID',
        'SEMESTER_ID',
        'EMP_ID',
        'DR',
        'CR',
        'PAY_TO',
        'CHEQUE_DATE',
        'BANK_CLR_DATE',
        'TAX_STATUS',
        'QUANTITY',
        'ITEM_ID',
        'PERIOD_NAME',
        'STATUS',
        'ENTERED_DR',
        'ENTERED_CR',
        'ACCOUNTED_DR',
        'ACCOUNTED_CR',
        'INVOICE_DATE',
        'INVOICE_NO',
        'RECON_STATUS',
        'RECON_DATE',
        'PARTY_ID',
        'CREATION_DATE',
        'CREATED_BY',
        'LAST_UPDATE_LOGIN',
        'LAST_UPDATE_DATE',
        'LAST_UPDATED_BY',
        'PAY_TYPE',
        'DELIVERY_DATE',
        'JE_LINE_NUM',
        'TAX_AMOUNT',
        'WITHHOLDING_TAX_ID',
        'WITHHOLDING_PSID',
        'WITHHOLDING_BANK',
        'WITHHOLDING_CHEQUE_NO',
        'WITHHOLDING_PAYMENT_DATE',
        'WITHHOLDING_CITY',
    ];*/
}

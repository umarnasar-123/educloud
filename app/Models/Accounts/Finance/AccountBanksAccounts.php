<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksAccounts extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_accounts';

    protected $fillable = [
        'bank_id',
        'bank_title',
        'assign_bank_status',
        'assign_company',
        'assign_bank_branch',
        'assign_country',
        'assign_state',
        'assign_city',
        'account_open_date',
        'bank_iban_no',
        'bank_branch_code',
        'bank_account_no',
        'bank_with_branch_code',
        'currency_code',
        'bank_account_nature',
        'assign_sub_gl',
        'account_open_letter',
        'status',
        'created_by',
        'updated_by',
    ];
}

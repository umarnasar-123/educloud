<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksStatement extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_statement';

    protected $fillable = [
        'assign_company',
        'assign_bank_branch',
        'assign_bank_account',
        'transaction_date',
        'value_date',
        'instrument_no',
        'document_no',
        'pv_no',
        'post_instrument_no',
        'dr',
        'cr',
        'descriptions',
        'status',
        'created_by',
        'updated_by',
    ];
}

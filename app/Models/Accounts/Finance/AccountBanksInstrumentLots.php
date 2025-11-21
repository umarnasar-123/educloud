<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInstrumentLots extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_instrument_lots';

    protected $fillable = [
        'assign_instrument_lots_id',
        'assign_company',
        'assign_bank_branch',
        'assign_bank',
        'assign_gl',
        'assign_bank_iban_no',
        'assign_bank_account',
        'assign_instrument_type',
        'assign_bank_range_from',
        'assign_bank_range_to',
        'status',
        'created_by',
        'updated_by',
    ];
}

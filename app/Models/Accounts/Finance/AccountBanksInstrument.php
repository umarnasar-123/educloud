<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInstrument extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_instrument';

    protected $fillable = [
        'bank_instrument_id',
        'assign_company',
        'assign_bank',
        'assign_bank_branch',
        'assign_instrument_type',
        'assign_instrument_cancel_type',
        'assign_instrument_lots',
        'bank_instrument_no',
        'status',
        'created_by',
        'updated_by',
    ];
}

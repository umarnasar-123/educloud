<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInstrumentCancelTypes extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_inst_cancel_types';

    protected $fillable = [
        'assign_company',
        'assign_bank',
        'bank_instrument_cancel_code',
        'bank_instrument_cancel_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

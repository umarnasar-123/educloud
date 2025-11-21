<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInstrumentTypes extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_instrument_types';

    protected $fillable = [
        'assign_company',
        'assign_bank',
        'bank_instrument_code',
        'bank_instrument_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

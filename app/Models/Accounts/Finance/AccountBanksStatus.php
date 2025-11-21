<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksStatus extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_account_status';

    protected $fillable = [
        'assign_company',
        'assign_bank',
        'bank_account_status_code',
        'bank_account_status_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

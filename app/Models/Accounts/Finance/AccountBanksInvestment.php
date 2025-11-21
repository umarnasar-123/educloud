<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInvestment extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_investment';

    protected $fillable = [
        'assign_company',
        'investment_code',
        'investment_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

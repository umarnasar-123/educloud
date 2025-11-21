<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInvestmentGroup extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_investment_group';

    protected $fillable = [
        'assign_company',
        'assign_investment',
        'assign_investment_type',
        'investment_group_code',
        'investment_group_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

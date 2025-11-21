<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInvestmentGroupClass extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_investment_group_class';

    protected $fillable = [
        'assign_company',
        'assign_investment',
        'assign_investment_type',
        'assign_investment_group',
        'investment_group_class_code',
        'investment_group_class_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInvestmentItem extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_investment_item';

    protected $fillable = [
        'assign_company',
        'assign_investment',
        'assign_investment_type',
        'assign_investment_group',
        'assign_investment_group_class',
        'assign_investment_gl',
        'investment_title',
        'investment_detail',
        'status',
        'created_by',
        'updated_by'
    ];
}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksInvestmentType extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_investment_type';

    protected $fillable = [
        'assign_company',
        'assign_investment',
        'investment_type_code',
        'investment_type_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

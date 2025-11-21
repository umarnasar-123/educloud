<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetAccountType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_budget_account_type';

    protected $fillable = [
        'assign_company',
        'head_budget_acc_code',
        'budget_acc_type_code',
        'budget_acc_type',
        'status',
        'created_by',
        'updated_by'
    ];
}

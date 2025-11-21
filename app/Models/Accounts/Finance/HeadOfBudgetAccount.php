<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfBudgetAccount extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_budget_accounts';

    protected $fillable = [
        'assign_company',
        'head_budget_acc_code',
        'head_budget_acc',
        'status',
        'created_by',
        'updated_by'
    ];
}

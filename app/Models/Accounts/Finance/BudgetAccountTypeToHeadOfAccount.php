<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetAccountTypeToHeadOfAccount extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_assign_budget_acc_type_head_acc';

    protected $fillable = [
        'assign_company',
        'head_budget_acc_code',
        'budget_acc_type_code',
        'status',
        'created_by',
        'updated_by'
    ];
}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetGroupAccount extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_budget_group_accounts';

    protected $fillable = [
        'company',
        'report_head_title',
        'report_class',
        'particular_budget_head',
        'budget_head_acc_code',
        'budget_acc_type_code',
        'budget_group_acc_code',
        'budget_group_acc',
        'status',
        'created_by',
        'updated_by'
    ];
}

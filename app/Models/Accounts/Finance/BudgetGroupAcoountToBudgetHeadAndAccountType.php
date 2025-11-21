<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetGroupAcoountToBudgetHeadAndAccountType extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_assign_budget_group_acc_budget_head_acc_type';

    protected $fillable = [
        'company',
        'report_head_title',
        'report_class',
        'particular_budget_head',
        'budget_head_acc_code',
        'budget_acc_type_code',
        'budget_group_acc_code',
        'status',
        'created_by',
        'updated_by'
    ];
}

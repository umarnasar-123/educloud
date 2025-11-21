<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GLAccounts extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_gl_accounts';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'report_head_title',
        'report_class',
        'p_head_acc',
        'assign_head_acc',
        'head_acc_type',
        'group_acc_is_bs',
        'group_acc_cash_flow',
        'group_acc_budgeting',
        'gl_acc',
        'acc_type',
        'status',
        'created_by',
        'updated_by',
        'gl_acc_code',
        'gl_acc_nature_code',
    ];

}

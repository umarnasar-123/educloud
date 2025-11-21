<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubGLAccounts extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_sub_gl_accounts';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'head_acc_type',
        'group_acc_budgeting',
        'gl_acc',
        'sub_gl_acc_code',
        'sub_gl_acc',
        'status',
        'created_by',
        'updated_by',
        'gl_acc_nature_code',
        'old_gl_id1',
    ];

}

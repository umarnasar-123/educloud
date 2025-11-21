<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupAccounts extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_group_accounts';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'assign_head_acc',
        'group_acc_code',
        'group_acc',
        'status',
        'created_by',
        'updated_by',
        'head_acc_type',
    ];

}

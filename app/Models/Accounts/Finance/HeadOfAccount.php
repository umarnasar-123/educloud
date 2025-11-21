<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfAccount extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_accounts';

    protected $fillable = [
        'assign_company',
        'chart_of_acc_id',
        'head_acc_code',
        'head_acc',
        'status',
        'created_by',
        'updated_by'
    ];

}

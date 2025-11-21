<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignChartOfAccountToHead extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_chart_of_account_assign_to_heads';

    protected $fillable = [
        'head_chart_of_acc_id',
        'assign_company',
        'assign_chart_of_acc_id',
        'status',
        'created_by',
        'updated_by'
    ];

}

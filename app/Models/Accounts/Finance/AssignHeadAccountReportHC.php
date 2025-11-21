<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignHeadAccountReportHC extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_head_account_report_head_class';

    protected $fillable = [
        'company',
        'report_head_title',
        'report_class',
        'assign_head_acc',
        'status',
        'created_by',
        'updated_by'
    ];

}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignGLAccToReportChartoaStr extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_glacc_to_report_chartoc_str';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'report_head_title',
        'report_class',
        'p_head_acc',
        'assign_head_acc',
        'head_acc_type',
        'group_acc',
        'gl_acc',
        'status',
        'created_by',
        'updated_by',
    ];

}

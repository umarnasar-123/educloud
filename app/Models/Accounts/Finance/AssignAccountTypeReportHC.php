<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignAccountTypeReportHC extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_acc_type_report_head_class';

    protected $fillable = [
        'company',
        'report_head_title',
        'report_class',
        'assign_head_acc',
        'status',
        'created_by',
        'updated_by',
        'head_acc_type',
    ];

}

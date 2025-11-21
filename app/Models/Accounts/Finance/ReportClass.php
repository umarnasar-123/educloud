<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportClass extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_report_class';

    protected $fillable = [
        'assign_company',
        'assign_head_title',
        'define_class_code',
        'define_class',
        'status',
        'created_by',
        'updated_by',
        'summarized_or_annexure_report',
    ];

}

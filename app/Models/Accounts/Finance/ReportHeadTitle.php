<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportHeadTitle extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_report_head_title';

    protected $fillable = [
        'assign_company',
        'define_head_title_code',
        'define_head_title',
        'status',
        'created_by',
        'updated_by'
    ];

}

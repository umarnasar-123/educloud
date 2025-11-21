<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignParticularsToReportClass extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_particulars_to_report_class';

    protected $fillable = [
        'company',
        'report_class',
        'assign_particulars',
        'status',
        'created_by',
        'updated_by'
    ];

}

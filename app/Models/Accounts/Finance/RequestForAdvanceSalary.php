<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestForAdvanceSalary extends Model
{
    use HasFactory;
    public $timestamps = true;
    //protected $table = 'request_for_advance_salary';
    protected $table = 'UMS_PFADJ';

    protected $fillable = [
        'emp_code',
        'sdate',
        'adjdate',
        'ADJAMT',
        'remarks',
        'desig_id',
        'grade',
        'job_nature_id',
        'company_code',
        'dept_id',
        'GROSS_SALARY',
        'NET_SALARY',
        'created_by',
        'updated_by'
    ];
}

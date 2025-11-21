<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestForLoan extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'request_for_loan';

    protected $fillable = [
        'emp_id',
        'designation_id',
        'grade',
        'job_nature_id',
        'company_code',
        'institute_id',
        'department_id',
        'gross_salary',
        'net_salary',
        'pre_loan_balance',
        'loan_required',
        'no_of_installment',
        'monthly_installment',
        'gua_emp_id_1',
        'job_nature_id_1',
        'gra_balance_1',
        'gua_emp_id_2',
        'job_nature_id_2',
        'gra_balance_2',
        'created_by',
        'updated_by'
    ];
}

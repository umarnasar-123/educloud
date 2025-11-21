<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityFinancialAdvice extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_financial_advices';

    protected $fillable = [
        'ufa_no',
        'billing_month',
        'posting_date',
        'assign_company',
        'assign_project',
        'assign_institute',
        'assign_utility_type',
        'descriptions',
        'upload_bill',
        'status',
        'created_by',
        'updated_by'
    ];
}

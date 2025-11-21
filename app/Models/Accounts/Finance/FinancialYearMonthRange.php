<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialYearMonthRange extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_financialyear_month_range';

    protected $fillable = [
        'company_code',
        'financial_year_code',
        'month_range_from',
        'month_range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}

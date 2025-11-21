<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialYearCloseOpen extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_close_open_financial_year';

    protected $fillable = [
        'company_code',
        'financial_year_code',
        'status',
        'created_by',
        'updated_by'
    ];

}

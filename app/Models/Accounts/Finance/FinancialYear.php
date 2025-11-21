<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialYear extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_financial_year';

    protected $fillable = [
        'company_code',
        'financial_year_code',
        'financial_year',
        'status',
        'created_by',
        'updated_by'
    ];

}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignChartOfAccountToCompany extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_chart_of_account_to_company';

    protected $fillable = [
        'company_code',
        'chart_of_acc_id',
        'status',
        'created_by',
        'updated_by'
    ];

}

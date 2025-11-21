<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilityFinancialAdviceItem extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_financial_advices_item';

    protected $fillable = [
        'ufa_id',
        'department_id',
        'consumer_no',
        'measurement_unit',
        'total_qty',
        'price_per_unit',
        'total_unit_amount',
        'other_charges',
        'adv_income_tax',
        'total_bill_amount',
        'upload_bill',
        'status',
        'created_by',
        'updated_by'
    ];
}

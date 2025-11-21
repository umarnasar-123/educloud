<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignNoRangeVtAutoVoucherId extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_no_range_vt_auto_voucherid';

    protected $fillable = [
        'company_code',
        'voucher_code',
        'range_from',
        'range_to',
        'financial_year_code',
        'status',
        'created_by',
        'updated_by'
    ];

}

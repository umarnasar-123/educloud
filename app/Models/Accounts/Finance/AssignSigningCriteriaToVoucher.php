<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignSigningCriteriaToVoucher extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_assign_signing_criteria_to_voucher';

    protected $fillable = [
        'assign_company',
        'voucher_code',
        'signing_criteria_code',
        'signing_step',
        'status',
        'created_by',
        'updated_by'
    ];
}

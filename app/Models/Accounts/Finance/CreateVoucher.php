<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateVoucher extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_voucher';

    protected $fillable = [
        'assign_company',
        'vt_code',
        'voucher_code',
        'voucher_name',
        'slug',
        'ref_slug',
        'status',
        'columns',
        'created_by',
        'updated_by'
    ];
}

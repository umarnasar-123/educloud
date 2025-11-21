<?php

namespace App\Models\Accounts\PettyCash;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCashVoucher extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'pettycash_voucher';

    protected $fillable = [
        'assign_company',
        'assign_project',
        'assign_institute',
        'descritions',
        'date',
        'department',
        'item_code',
        'title_item',
        'measurement',
        'unit',
        'per_unit',
        'totall_amount',
        'remarks',
        'upload_bills',
        'status',
        'created_by',
        'updated_by'
    ];
}

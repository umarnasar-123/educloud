<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignItemVendorAcc extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_assign_item_and_vendor_acc';

    protected $fillable = [
        'assign_company',
        'assign_head_utility',
        'assign_utility_type',
        'assign_sub_gl_acc',
        'assign_vendor_acc',
        'status',
        'created_by',
        'updated_by'
    ];
}

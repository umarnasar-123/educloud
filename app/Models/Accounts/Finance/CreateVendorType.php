<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateVendorType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_vendor_type';


    protected $fillable = [
        'assign_company',
        'head_of_vendor_code',
        'group_of_vendor_code',
        'vendor_type_code',
        'vendor_type',
        'status',
        'created_by',
        'updated_by'
    ];

}

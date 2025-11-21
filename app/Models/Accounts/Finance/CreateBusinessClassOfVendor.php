<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateBusinessClassOfVendor extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_business_class_of_vendor';


    protected $fillable = [
        'assign_company',
        'head_of_vendor_code',
        'group_of_vendor_code',
        'vendor_type_code',
        'vendor_business_class_code',
        'vendor_business_class',
        'status',
        'created_by',
        'updated_by'
    ];

}

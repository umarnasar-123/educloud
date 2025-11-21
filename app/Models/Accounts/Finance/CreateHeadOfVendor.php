<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateHeadOfVendor extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_vendor';


    protected $fillable = [
        'assign_company',
        'head_of_vendor_code',
        'head_of_vendor',
        'status',
        'created_by',
        'updated_by'
    ];

}

<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveTaxPayerListFBRIncomeTax extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_activetaxpayerlist_offbr_incometax';


    protected $fillable = [
        'sr_no',
        'ntn',
        'name',
        'business_name',
        'created_by'
    ];

}

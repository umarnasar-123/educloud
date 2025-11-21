<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateTaxPayerStatus extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_tax_payer_status';


    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'tax_payer_status_code',
        'tax_payer_status',
        'status',
        'created_by',
        'updated_by'
    ];
}

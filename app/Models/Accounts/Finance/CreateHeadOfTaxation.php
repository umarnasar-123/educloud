<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateHeadOfTaxation extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_head_of_taxation';


    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'head_of_taxation',
        'status',
        'created_by',
        'updated_by'
    ];

}

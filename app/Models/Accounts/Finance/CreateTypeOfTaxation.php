<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateTypeOfTaxation extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_type_of_taxation';


    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'type_of_taxation_code',
        'type_of_taxation',
        'status',
        'created_by',
        'updated_by'
    ];
}

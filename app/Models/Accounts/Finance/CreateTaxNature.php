<?php

namespace App\Models\Accounts\Finance;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateTaxNature extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_tax_nature';

    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'type_of_taxation_code',
        'tax_nature_code',
        'tax_nature',
        'status',
        'created_by',
        'updated_by'
    ];
}

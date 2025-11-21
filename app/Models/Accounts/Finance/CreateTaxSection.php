<?php

namespace App\Models\Accounts\Finance;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateTaxSection extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_tax_section';


    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'type_of_taxation_code',
        'head_of_tax_section_code',
        'tax_section_code',
        'tax_section',
        'status',
        'created_by',
        'updated_by'
    ];
}

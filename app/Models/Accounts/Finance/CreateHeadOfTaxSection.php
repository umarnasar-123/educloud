<?php

namespace App\Models\Accounts\Finance;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateHeadOfTaxSection extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_tax_section';


    protected $fillable = [
        'assign_company',
        'head_of_taxation_code',
        'type_of_taxation_code',
        'head_of_tax_section_code',
        'head_of_tax_section',
        'status',
        'created_by',
        'updated_by'
    ];
}

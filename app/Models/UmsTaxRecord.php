<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmsTaxRecord extends Model
{
    use HasFactory;

    protected $table = 'ums_tax_record';
//    public $timestamps = false;
//    public $incrementing = false;

    protected $fillable = [
        'ID',
        'EMPLOYEE_NAME',
        'EMP_CODE',
        'DESIGNATION',
        'ADDRESS',
        'YEARS',
        'PROJECT',
        'FACULTY',
        'DEPARTMENT',
        'NTN',
        'CNIC',
        'SECTION',
        'TAX_CODE',
        'ON_ACCOUNT',
        'TAX_SALARY',
        'DEPOSIT_DATE',
        'CHEQUE',
        'BANK',
        'CITY',
        'TAX_AMOUNT',
        'CPR',
        'PSID',
        'CREATED_AT'
    ];
}

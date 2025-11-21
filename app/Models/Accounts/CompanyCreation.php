<?php

namespace App\Models\Accounts;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCreation extends Model
{
    use HasFactory;

    protected $table = 'companies';


    protected $fillable = [
        'company_code',
        'company_name',
        'company_reg_status',
        'company_nature',
        'company_type',
        'company_incorporate_certificate',
        'company_ntn',
        'company_ntn_certificate',
        'company_gst',
        'company_sst',
        'company_psw',
        'company_address',
        'company_phone_1',
        'company_phone_2',
        'company_fax',
        'company_email_1',
        'company_email_2',
        'company_website',
        'company_currency',
        'company_country',
        'company_state',
        'company_city',
        'company_project',
        'company_faculty'
    ];

}

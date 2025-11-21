<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateVendorsandProfile extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_vendor_profile';


    protected $fillable = [
        'id',
        'assign_company',
        'head_of_vendor_code',
        'group_of_vendor_code',
        'vendor_type_code',
        'vendor_business_class_code',
        'vendor_company_name',
        'owner_name',
        'owner_cnic_number',
        'passport_number',
        'ntn_number',
        'ftn_number',
        'gst_number',
        'sst_number',
        'weboc_registration_number',
        'office_phone_number',
        'mobile_number',
        'fax_number',
        'email_address',
        'country_name',
        'province_name',
        'city_name',
        'address',
        'other_information',
        'bank_title',
        'bank_code',
        'iban_number',
        'bank_acc_number',
        'sub_gl_acc_code',
        'status',
        'created_by',
        'updated_by',
        'city',
        'bank_code',
        'income_code',
        'srb_code',
        'account_title'
    ];

}

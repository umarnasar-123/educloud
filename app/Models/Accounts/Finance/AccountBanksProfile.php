<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksProfile extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_profile';

    protected $fillable = [
        'assign_bank',
        'bank_title',
        'assign_company',
        'assign_bank_branch',
        'assign_country',
        'assign_state',
        'assign_city',
        'bank_ntn_no',
        'srb_no',
        'gst_no',
        'wboc_no',
        'fax_no',
        'mobile_no',
        'head_office_phone',
        'head_office_email',
        'head_office_address',
        'status',
        'created_by',
        'updated_by',
    ];
}

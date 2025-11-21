<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksHeadOffice extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_head_office';

    protected $fillable = [
        'assign_company',
        'assign_bank',
        'assign_country',
        'assign_state',
        'assign_city',
        'head_office_code',
        'head_office_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

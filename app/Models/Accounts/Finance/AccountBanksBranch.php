<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksBranch extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_branches';

    protected $fillable = [
        'assign_company',
        'assign_head_office',
        'assign_country',
        'assign_state',
        'assign_city',
        'zone_code',
        'zone_title',
        'bank_branch_code',
        'bank_branch_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

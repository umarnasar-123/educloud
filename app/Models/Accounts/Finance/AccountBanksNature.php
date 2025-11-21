<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanksNature extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks_nature';

    protected $fillable = [
        'assign_company',
        'assign_bank_code',
        'bank_nature_code',
        'bank_nature_name',
        'status',
        'created_by',
        'updated_by',
    ];
}

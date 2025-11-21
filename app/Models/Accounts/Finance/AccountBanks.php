<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBanks extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'acc_banks';

    protected $fillable = [
        'assign_company',
        'bank_code',
        'bank_title',
        'status',
        'created_by',
        'updated_by'
    ];
}

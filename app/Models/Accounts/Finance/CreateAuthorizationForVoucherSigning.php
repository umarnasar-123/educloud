<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateAuthorizationForVoucherSigning extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_authorization_vt_signing';

    protected $fillable = [
        'assign_company',
        'authorization_code',
        'authorization',
        'status',
        'created_by',
        'updated_by'
    ];
}

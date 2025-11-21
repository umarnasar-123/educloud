<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlAccountsNature extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_gl_acc_nature';

    protected $fillable = [
        'company',
        'chart_of_acc_id',
        'gl_acc_nature_code',
        'gl_acc_nature',
        'status',
        'created_by',
        'updated_by',
    ];

}

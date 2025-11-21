<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadAccountType extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_head_of_acc_type';

    protected $fillable = [
        'company',
        'head_of_acc',
        'head_of_acc_type_code',
        'head_of_acc_type',
        'status',
        'created_by',
        'updated_by'
    ];

}

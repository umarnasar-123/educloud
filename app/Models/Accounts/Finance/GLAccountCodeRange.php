<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GLAccountCodeRange extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_gl_acc_coding_range';

    protected $fillable = [
        'company',
        'head_acc_type',
        'range_from',
        'range_to',
        'status',
        'created_by',
        'updated_by'
    ];

}
